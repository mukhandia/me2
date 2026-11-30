<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Models\EntrepreneurshipMentor;
use App\Entrepreneurship\Models\EntrepreneurshipMentorBooking;
use App\Entrepreneurship\Models\EntrepreneurshipMentorSlot;
use App\Entrepreneurship\Models\EntrepreneurshipMentorshipSetting;
use App\Entrepreneurship\Support\EntrepreneurshipAdminNavigation;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EntrepreneurshipAdminMentorController extends Controller
{
    public function index(): View
    {
        return view('entrepreneurship.admin.mentors.index', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('mentors'),
            'mentors' => EntrepreneurshipMentor::query()->orderBy('sort_order')->orderBy('name')->get(),
            'bookings' => EntrepreneurshipMentorBooking::query()->with('mentor')->latest()->limit(25)->get(),
        ]);
    }

    public function create(): View
    {
        $settings = EntrepreneurshipMentorshipSetting::current();

        return view('entrepreneurship.admin.mentors.form', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('mentors'),
            'mentor' => new EntrepreneurshipMentor([
                'session_format' => $settings['default_session_format'] ?? 'video',
                'duration_minutes' => (int) ($settings['default_duration_minutes'] ?? 60),
                'fee' => $settings['default_fee'] ?? 0,
                'currency' => $settings['currency'] ?? 'USD',
                'is_published' => false,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        EntrepreneurshipMentor::query()->create($data);

        return redirect()
            ->route('portal.admin.entrepreneurship.mentors.index')
            ->with('status', __('Mentor created.'));
    }

    public function edit(EntrepreneurshipMentor $mentor): View
    {
        return view('entrepreneurship.admin.mentors.form', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('mentors'),
            'mentor' => $mentor->load('slots'),
        ]);
    }

    public function update(Request $request, EntrepreneurshipMentor $mentor): RedirectResponse
    {
        $data = $this->validated($request);
        if ($mentor->name !== $data['name'] && blank($request->input('slug'))) {
            $data['slug'] = $this->uniqueSlug($data['name'], $mentor->id);
        }
        $mentor->update($data);

        return redirect()
            ->route('portal.admin.entrepreneurship.mentors.edit', $mentor)
            ->with('status', __('Mentor saved.'));
    }

    public function storeSlot(Request $request, EntrepreneurshipMentor $mentor): RedirectResponse
    {
        $data = $request->validate([
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ]);

        $mentor->slots()->create([
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'is_available' => true,
        ]);

        return back()->with('status', __('Slot added.'));
    }

    public function settings(): View
    {
        return view('entrepreneurship.admin.mentors.settings', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('mentors'),
            'settings' => EntrepreneurshipMentorshipSetting::current(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'payment_driver' => ['required', 'in:fake,manual'],
            'currency' => ['required', 'string', 'size:3'],
            'default_fee' => ['required', 'numeric', 'min:0'],
            'default_duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'default_session_format' => ['required', 'string', 'max:50'],
            'policy_text' => ['required', 'string', 'max:5000'],
            'policy_enabled' => ['nullable', 'boolean'],
            'allow_cancel' => ['nullable', 'boolean'],
            'allow_reschedule' => ['nullable', 'boolean'],
        ]);

        $config = array_merge(EntrepreneurshipMentorshipSetting::defaults(), EntrepreneurshipMentorshipSetting::current(), [
            'payment_driver' => $data['payment_driver'],
            'currency' => strtoupper($data['currency']),
            'default_fee' => $data['default_fee'],
            'default_duration_minutes' => (int) $data['default_duration_minutes'],
            'default_session_format' => $data['default_session_format'],
            'policy_text' => $data['policy_text'],
            'policy_enabled' => $request->boolean('policy_enabled'),
            'allow_cancel' => $request->boolean('allow_cancel'),
            'allow_reschedule' => $request->boolean('allow_reschedule'),
        ]);

        $row = EntrepreneurshipMentorshipSetting::query()->latest('id')->first();
        if ($row) {
            $row->update(['config' => $config]);
        } else {
            EntrepreneurshipMentorshipSetting::query()->create(['config' => $config]);
        }

        return back()->with('status', __('Mentorship settings saved.'));
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'expertise' => ['nullable', 'string', 'max:2000'],
            'background' => ['nullable', 'string', 'max:5000'],
            'guidance_areas' => ['nullable', 'string', 'max:2000'],
            'session_format' => ['required', 'string', 'max:50'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:480'],
            'fee' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'is_published' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['expertise'] = $this->csvToArray($data['expertise'] ?? null);
        $data['guidance_areas'] = $this->csvToArray($data['guidance_areas'] ?? null);
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['currency'] = strtoupper($data['currency']);

        return $data;
    }

    /**
     * @return list<string>
     */
    private function csvToArray(?string $value): array
    {
        if ($value === null || trim($value) === '') {
            return [];
        }

        return collect(explode(',', $value))
            ->map(fn (string $item) => trim($item))
            ->filter()
            ->values()
            ->all();
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'mentor';
        $slug = $base;
        $i = 2;

        while (
            EntrepreneurshipMentor::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
