<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Enums\MentorBookingStatus;
use App\Entrepreneurship\Enums\MentorPaymentStatus;
use App\Entrepreneurship\Mentorship\Payments\PaymentGateway;
use App\Entrepreneurship\Models\EntrepreneurshipMentor;
use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;
use App\Entrepreneurship\Models\EntrepreneurshipMentorSlot;
use App\Entrepreneurship\Models\EntrepreneurshipMentorshipSetting;
use App\Entrepreneurship\Notifications\EntrepreneurshipTemplateMailNotification;
use App\Entrepreneurship\Support\AccessAuditor;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EntrepreneurshipMentorController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $expertise = trim((string) $request->query('expertise', ''));

        $mentors = EntrepreneurshipMentor::query()
            ->published()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($inner) use ($q) {
                    $inner->where('name', 'like', "%{$q}%")
                        ->orWhere('background', 'like', "%{$q}%");
                });
            })
            ->when($expertise !== '', function ($query) use ($expertise) {
                $query->where(function ($inner) use ($expertise) {
                    $inner->whereJsonContains('expertise', $expertise)
                        ->orWhereJsonContains('guidance_areas', $expertise);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('entrepreneurship.mentors.index', [
            'mentors' => $mentors,
            'q' => $q,
            'expertise' => $expertise,
        ]);
    }

    public function show(EntrepreneurshipMentor $mentor): View
    {
        abort_unless($mentor->is_published, 404);

        $slots = $mentor->slots()->available()->orderBy('starts_at')->get();
        $settings = EntrepreneurshipMentorshipSetting::current();

        return view('entrepreneurship.mentors.show', [
            'mentor' => $mentor,
            'slots' => $slots,
            'settings' => $settings,
        ]);
    }

    public function bookForm(EntrepreneurshipMentor $mentor, EntrepreneurshipMentorSlot $slot): View
    {
        abort_unless($mentor->is_published, 404);
        abort_unless((int) $slot->mentor_id === (int) $mentor->id, 404);
        abort_unless($slot->is_available && $slot->starts_at->isFuture(), 404);

        return view('entrepreneurship.mentors.book', [
            'mentor' => $mentor,
            'slot' => $slot,
            'settings' => EntrepreneurshipMentorshipSetting::current(),
        ]);
    }

    public function book(Request $request, EntrepreneurshipMentor $mentor, EntrepreneurshipMentorSlot $slot): RedirectResponse
    {
        abort_unless($mentor->is_published, 404);
        abort_unless((int) $slot->mentor_id === (int) $mentor->id, 404);
        abort_unless($slot->is_available && $slot->starts_at->isFuture(), 404);

        $settings = EntrepreneurshipMentorshipSetting::current();

        $data = $request->validate([
            'entrepreneur_name' => ['required', 'string', 'max:255'],
            'entrepreneur_email' => ['required', 'email', 'max:255'],
            'entrepreneur_phone' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'policy_accepted' => ['accepted'],
        ]);

        $booking = DB::transaction(function () use ($mentor, $slot, $data, $settings) {
            $slot->refresh();
            abort_unless($slot->is_available, 422);

            $booking = EntrepreneurshipMentorBooking::query()->create([
                'reference' => $this->uniqueReference(),
                'mentor_id' => $mentor->id,
                'slot_id' => $slot->id,
                'entrepreneur_user_id' => auth()->id(),
                'entrepreneur_name' => $data['entrepreneur_name'],
                'entrepreneur_email' => $data['entrepreneur_email'],
                'entrepreneur_phone' => $data['entrepreneur_phone'] ?? null,
                'session_format' => $mentor->session_format,
                'duration_minutes' => $mentor->duration_minutes,
                'fee' => $mentor->fee,
                'currency' => $mentor->currency ?: ($settings['currency'] ?? 'USD'),
                'starts_at' => $slot->starts_at,
                'ends_at' => $slot->ends_at,
                'booking_status' => MentorBookingStatus::PendingPayment,
                'payment_status' => MentorPaymentStatus::Pending,
                'payment_provider' => $settings['payment_driver'] ?? 'fake',
                'policy_accepted_at' => now(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Reserve the slot while payment is pending; release on failure.
            $slot->is_available = false;
            $slot->save();

            AccessAuditor::log($booking, 'booking_created');

            return $booking;
        });

        $checkoutUrl = PaymentGateway::driver($booking->payment_provider)->checkoutUrl($booking);

        return redirect()->away($checkoutUrl);
    }

    public function showPayment(Request $request, EntrepreneurshipMentorBooking $booking): View
    {
        abort_unless($request->hasValidSignature(), 403);
        abort_unless(
            $booking->booking_status === MentorBookingStatus::PendingPayment
            && $booking->payment_status === MentorPaymentStatus::Pending,
            404,
        );

        return view('entrepreneurship.mentors.payment', [
            'booking' => $booking->load('mentor'),
            'driver' => PaymentGateway::driver($booking->payment_provider),
            'settings' => EntrepreneurshipMentorshipSetting::current(),
        ]);
    }

    public function completePayment(Request $request, EntrepreneurshipMentorBooking $booking): RedirectResponse
    {
        abort_unless($request->hasValidSignature(), 403);
        abort_unless(
            $booking->booking_status === MentorBookingStatus::PendingPayment
            && $booking->payment_status === MentorPaymentStatus::Pending,
            404,
        );

        $data = $request->validate([
            'outcome' => ['nullable', 'in:success,fail'],
            'payment_token' => ['nullable', 'string', 'max:100'],
        ]);

        // Opaque outcome/token only — never accept or forward raw card fields.
        $result = PaymentGateway::driver($booking->payment_provider)->complete($booking, [
            'outcome' => $data['outcome'] ?? null,
            'payment_token' => $data['payment_token'] ?? null,
        ]);

        if (! $result['ok']) {
            DB::transaction(function () use ($booking) {
                $booking->booking_status = MentorBookingStatus::Failed;
                $booking->payment_status = MentorPaymentStatus::Failed;
                $booking->save();

                if ($booking->slot_id) {
                    EntrepreneurshipMentorSlot::query()
                        ->whereKey($booking->slot_id)
                        ->update(['is_available' => true]);
                }

                AccessAuditor::log($booking, 'payment_failed');
            });

            return redirect()
                ->route('entrepreneurship.mentors.booking.show', $booking)
                ->with('status', __('Payment failed. Booking is not confirmed.'));
        }

        DB::transaction(function () use ($booking, $result) {
            $booking->payment_status = MentorPaymentStatus::Paid;
            $booking->booking_status = MentorBookingStatus::Confirmed;
            $booking->payment_reference = $result['reference'];
            $booking->save();

            if ($booking->slot_id) {
                EntrepreneurshipMentorSlot::query()
                    ->whereKey($booking->slot_id)
                    ->update(['is_available' => false]);
            }

            AccessAuditor::log($booking, 'booking_confirmed');
        });

        $this->notifyParties($booking->fresh(['mentor.user']));

        return redirect()
            ->route('entrepreneurship.mentors.booking.show', $booking)
            ->with('status', __('Booking confirmed. Reference :ref.', ['ref' => $booking->reference]));
    }

    public function showBooking(EntrepreneurshipMentorBooking $booking): View
    {
        $booking->loadMissing('mentor');

        // Flash after payment lets the booker see confirmation once without auth.
        abort_unless(session('status') || $this->canAccessBooking($booking), 404);

        AccessAuditor::log($booking, 'booking_viewed');

        return view('entrepreneurship.mentors.booking-show', [
            'booking' => $booking,
            'settings' => EntrepreneurshipMentorshipSetting::current(),
        ]);
    }

    public function myBookings(): View
    {
        $bookings = EntrepreneurshipMentorBooking::query()
            ->where('entrepreneur_user_id', auth()->id())
            ->with('mentor')
            ->latest()
            ->get();

        return view('entrepreneurship.mentors.my-bookings', [
            'bookings' => $bookings,
        ]);
    }

    public function cancel(Request $request, EntrepreneurshipMentorBooking $booking): RedirectResponse
    {
        $booking->loadMissing('mentor', 'slot');
        abort_unless($this->canAccessBooking($booking), 404);

        $settings = EntrepreneurshipMentorshipSetting::current();
        if (! ($settings['policy_enabled'] ?? false)) {
            return back()->withErrors([
                'policy' => __('Cancellation is unavailable until the ME2 mentorship booking policy is approved.'),
            ]);
        }

        if (! ($settings['allow_cancel'] ?? false)) {
            return back()->withErrors([
                'policy' => __('Cancellation is not enabled for mentorship bookings.'),
            ]);
        }

        abort_unless($booking->booking_status === MentorBookingStatus::Confirmed, 422);

        DB::transaction(function () use ($booking) {
            $booking->booking_status = MentorBookingStatus::Cancelled;
            $booking->save();

            if ($booking->slot) {
                $booking->slot->is_available = true;
                $booking->slot->save();
            }

            AccessAuditor::log($booking, 'booking_cancelled');
        });

        return redirect()
            ->route('entrepreneurship.mentors.booking.show', $booking)
            ->with('status', __('Booking cancelled.'));
    }

    public function reschedule(Request $request, EntrepreneurshipMentorBooking $booking): RedirectResponse
    {
        $booking->loadMissing('mentor', 'slot');
        abort_unless($this->canAccessBooking($booking), 404);

        $settings = EntrepreneurshipMentorshipSetting::current();
        if (! ($settings['policy_enabled'] ?? false)) {
            return back()->withErrors([
                'policy' => __('Rescheduling is unavailable until the ME2 mentorship booking policy is approved.'),
            ]);
        }

        if (! ($settings['allow_reschedule'] ?? false)) {
            return back()->withErrors([
                'policy' => __('Rescheduling is not enabled for mentorship bookings.'),
            ]);
        }

        abort_unless($booking->booking_status === MentorBookingStatus::Confirmed, 422);
        abort_unless($booking->payment_status === MentorPaymentStatus::Paid, 422);

        $data = $request->validate([
            'slot_id' => [
                'required',
                'integer',
                Rule::exists('entrepreneurship_mentor_slots', 'id')
                    ->where(fn ($query) => $query
                        ->where('mentor_id', $booking->mentor_id)
                        ->where('is_available', true)
                        ->where('starts_at', '>', now())),
            ],
        ]);

        $newSlot = EntrepreneurshipMentorSlot::query()->findOrFail($data['slot_id']);

        DB::transaction(function () use ($booking, $newSlot) {
            if ($booking->slot) {
                $booking->slot->is_available = true;
                $booking->slot->save();
            }

            $newSlot->is_available = false;
            $newSlot->save();

            $booking->slot_id = $newSlot->id;
            $booking->starts_at = $newSlot->starts_at;
            $booking->ends_at = $newSlot->ends_at;
            $booking->save();

            AccessAuditor::log($booking, 'booking_rescheduled');
        });

        return redirect()
            ->route('entrepreneurship.mentors.booking.show', $booking)
            ->with('status', __('Booking rescheduled.'));
    }

    /**
     * Entrepreneurs: own bookings only. Mentors: mentor.user_id match. Admins: all.
     */
    private function canAccessBooking(EntrepreneurshipMentorBooking $booking): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }

        if ((int) $booking->entrepreneur_user_id === (int) $user->id) {
            return true;
        }

        $booking->loadMissing('mentor');

        return (int) ($booking->mentor?->user_id) === (int) $user->id;
    }

    private function uniqueReference(): string
    {
        do {
            $reference = 'EMB-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (EntrepreneurshipMentorBooking::query()->where('reference', $reference)->exists());

        return $reference;
    }

    private function notifyParties(EntrepreneurshipMentorBooking $booking): void
    {
        $vars = [
            'full_name' => $booking->entrepreneur_name,
            'reference' => $booking->reference,
            'mentor_name' => $booking->mentor->name,
            'starts_at' => $booking->starts_at->toDayDateTimeString(),
            'fee' => $booking->fee.' '.$booking->currency,
        ];

        Notification::route('mail', $booking->entrepreneur_email)
            ->notify(new EntrepreneurshipTemplateMailNotification(
                'mentor_booking_confirmed',
                $vars,
                __('Mentorship booking confirmed'),
                __('Your mentorship booking :ref is confirmed after successful payment.', ['ref' => $booking->reference]),
            ));

        $mentorEmail = $booking->mentor->user?->email;
        if ($mentorEmail) {
            Notification::route('mail', $mentorEmail)
                ->notify(new EntrepreneurshipTemplateMailNotification(
                    'mentor_booking_assigned',
                    $vars,
                    __('New mentorship booking :ref', ['ref' => $booking->reference]),
                    __('You have a confirmed mentorship session (:ref) with :name on :when.', [
                        'ref' => $booking->reference,
                        'name' => $booking->entrepreneur_name,
                        'when' => $booking->starts_at->toDayDateTimeString(),
                    ]),
                ));
        }
    }
}
