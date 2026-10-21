<?php

namespace App\Comic\Payments;

use App\Comic\Payments\Models\AccessGrant;
use App\Comic\Payments\Models\Order;
use App\Comic\Payments\Models\Voucher;
use App\Enums\Learning\EnrollmentStatus;
use App\Mentorship\Models\SupportRequest;
use App\Models\Learning\Enrollment;
use App\Notifications\Comic\ComicNotifier;
use Illuminate\Support\Facades\Schema;

class Fulfilment
{
    public function grant(Order $order): AccessGrant
    {
        $order->loadMissing('offering.course', 'user');
        $offering = $order->offering;
        $existing = AccessGrant::query()->where('order_id', $order->id)->first();

        if ($existing) {
            return $existing;
        }

        $enrollmentId = null;
        $supportId = null;
        $courseId = $offering?->course_id;

        if ($offering?->kind === OfferingKind::Sponsored && $order->voucher_id === null) {
            Voucher::query()->create([
                'offering_id' => $offering->id,
                'order_id' => $order->id,
                'code' => Voucher::nextCode(),
                'seats_total' => max(1, (int) $offering->seats),
                'seats_used' => 0,
                'sponsor_name' => $order->user?->name,
            ]);
        }

        if ($this->shouldEnroll($order)) {
            $enrollment = Enrollment::query()->firstOrCreate(
                [
                    'course_id' => $courseId,
                    'user_id' => $order->user_id,
                ],
                [
                    'church_id' => $order->church_id,
                    'status' => EnrollmentStatus::Registered,
                    'progress_percent' => 0,
                    'registered_at' => now(),
                ],
            );
            $enrollmentId = $enrollment->id;

            if ($enrollment->wasRecentlyCreated && $order->user) {
                app(ComicNotifier::class)->trainingRegistration(
                    $order->user,
                    __('Training registration'),
                    __('You are registered for :course.', ['course' => $offering?->course?->title ?? $offering?->name]),
                    route('learning.learn', $enrollment),
                    ['course' => $offering?->course?->title ?? $offering?->name],
                );
            }
        }

        if ($this->shouldOpenSupport($order) && Schema::hasTable('support_requests')) {
            $support = SupportRequest::query()->create([
                'church_id' => $order->church_id,
                'user_id' => $order->user_id,
                'area' => $offering?->kind === OfferingKind::Strategy ? 'communication_strategy' : 'digital_media',
                'region_id' => $order->region_id,
                'details' => $order->details ?: $offering?->name,
                'status' => 'open',
            ]);
            $supportId = $support->id;
        }

        return AccessGrant::query()->create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'church_id' => $order->church_id,
            'offering_id' => $order->offering_id,
            'course_id' => $courseId,
            'enrollment_id' => $enrollmentId,
            'support_request_id' => $supportId,
            'seats' => $offering?->kind === OfferingKind::Institutional ? max(1, (int) $offering->seats) : 1,
        ]);
    }

    private function shouldEnroll(Order $order): bool
    {
        $offering = $order->offering;

        if ($offering?->course_id === null) {
            return false;
        }

        if ($offering->kind === OfferingKind::Sponsored) {
            return $order->voucher_id !== null;
        }

        return in_array($offering->kind, [OfferingKind::AdvancedCourse, OfferingKind::Certification], true);
    }

    private function shouldOpenSupport(Order $order): bool
    {
        $kind = $order->offering?->kind;

        return $order->church_id !== null
            && ($kind === OfferingKind::Consultancy || $kind === OfferingKind::Strategy);
    }
}
