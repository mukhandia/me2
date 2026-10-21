<?php

namespace App\Mentorship\Http\Controllers;

use App\Comic\Access\ComicPermission;
use App\Geography\Models\ChurchPlacement;
use App\Geography\Models\Region;
use App\Geography\Support\StructureNav;
use App\Http\Controllers\Controller;
use App\Mentorship\Matching\ExpertMatcher;
use App\Mentorship\Models\ExpertExpertise;
use App\Mentorship\Models\ExpertProfile;
use App\Mentorship\Models\MentorshipSession;
use App\Mentorship\Models\SupportRequest;
use App\Mentorship\Support\SupportRoles;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MentorshipController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();
        $churchId = $user->churchProfile?->id;

        $requests = SupportRequest::query()
            ->with(['church', 'region', 'assignee.user'])
            ->latest();

        if (! $this->canAssign($user)) {
            $requests->where('church_id', $churchId ?? 0);
        }

        return view('mentorship.index', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'mentorship'),
            'requests' => $requests->get(),
            'experts' => $this->canManageExperts($user)
                ? ExpertProfile::query()->with(['user', 'region', 'expertises'])->orderBy('id')->get()
                : collect(),
            'regions' => Region::query()->with('country')->orderBy('name')->get(),
            'areas' => config('mentorship.areas'),
            'capacities' => config('mentorship.capacities'),
            'availability' => config('mentorship.availability'),
            'accounts' => $this->canManageExperts($user) ? User::query()->orderBy('name')->get(['id', 'name', 'email', 'role']) : collect(),
            'canRequest' => $this->canRequest($user),
            'canAssign' => $this->canAssign($user),
            'canManageExperts' => $this->canManageExperts($user),
        ]);
    }

    public function storeRequest(Request $request, ExpertMatcher $matcher): RedirectResponse
    {
        $user = $this->authenticatedUser();

        if (! $this->canRequest($user)) {
            abort(404);
        }

        $church = $user->churchProfile;

        if ($church === null) {
            abort(404);
        }

        $data = $request->validate([
            'area' => ['required', Rule::in(array_keys(config('mentorship.areas')))],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'details' => ['nullable', 'string'],
        ]);

        $regionId = $data['region_id'] ?? ChurchPlacement::query()->where('church_id', $church->id)->value('region_id');

        $supportRequest = SupportRequest::query()->create([
            'church_id' => $church->id,
            'user_id' => $user->id,
            'area' => $data['area'],
            'region_id' => $regionId,
            'location' => $data['location'] ?? null,
            'details' => $data['details'] ?? null,
            'status' => 'open',
        ]);

        $matcher->record($supportRequest);

        return redirect()
            ->route('mentorship.requests.show', $supportRequest)
            ->with('status', 'Support request saved.');
    }

    public function show(SupportRequest $supportRequest): View
    {
        $user = $this->authenticatedUser();

        if (! $this->canView($user, $supportRequest)) {
            abort(404);
        }

        $supportRequest->load([
            'church',
            'region.country',
            'requester',
            'assignee.user',
            'suggestions.profile.user',
            'suggestions.profile.region',
        ]);

        return view('mentorship.show', [
            'user' => $user,
            'groups' => StructureNav::groups($user, 'mentorship'),
            'supportRequest' => $supportRequest,
            'canAssign' => $this->canAssign($user),
            'canSchedule' => $this->canSchedule($user, $supportRequest),
            'sessions' => $supportRequest->sessions()->get(),
        ]);
    }

    public function storeSession(Request $request, SupportRequest $supportRequest): RedirectResponse
    {
        $user = $this->authenticatedUser();

        if (! $this->canSchedule($user, $supportRequest)) {
            abort(404);
        }

        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:180'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'location' => ['nullable', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        MentorshipSession::query()->create([
            'support_request_id' => $supportRequest->id,
            'title' => $data['title'] ?? null,
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'] ?? null,
            'location' => $data['location'] ?? $supportRequest->location,
            'notes' => $data['notes'] ?? null,
            'created_by' => $user->id,
        ]);

        return back()->with('status', __('Mentorship session saved.'));
    }

    public function assign(Request $request, SupportRequest $supportRequest, ExpertMatcher $matcher): RedirectResponse
    {
        $user = $this->authenticatedUser();

        if (! $this->canAssign($user)) {
            abort(404);
        }

        $data = $request->validate([
            'expert_profile_id' => [
                'required',
                'integer',
                Rule::exists('support_match_suggestions', 'expert_profile_id')
                    ->where(fn ($query) => $query->where('support_request_id', $supportRequest->id)),
            ],
        ]);

        $supportRequest->update([
            'assigned_expert_profile_id' => $data['expert_profile_id'],
            'assigned_by' => $user->id,
            'status' => 'assigned',
        ]);

        $matcher->record($supportRequest);

        return back()->with('status', 'Expert assigned.');
    }

    public function storeExpert(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();

        if (! $this->canManageExperts($user)) {
            abort(404);
        }

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id', 'unique:expert_profiles,user_id'],
            'region_id' => ['nullable', 'integer', 'exists:regions,id'],
            'support_capacity' => ['required', Rule::in(array_keys(config('mentorship.capacities')))],
            'availability' => ['required', Rule::in(array_keys(config('mentorship.availability')))],
            'is_approved' => ['sometimes', 'boolean'],
            'bio' => ['nullable', 'string'],
            'areas' => ['required', 'array', 'min:1'],
            'areas.*' => [Rule::in(array_keys(config('mentorship.areas')))],
            'primary_area' => ['required', Rule::in(array_keys(config('mentorship.areas')))],
        ]);

        if (! in_array($data['primary_area'], $data['areas'], true)) {
            throw ValidationException::withMessages([
                'primary_area' => 'Choose a primary expertise from the selected areas.',
            ]);
        }

        $account = User::query()->findOrFail($data['user_id']);
        $account->loadMissing('comicRoleAssignments');

        if (in_array($data['support_capacity'], SupportRoles::available(), true)
            && $account->comicRoleAssignments->isNotEmpty()
            && ! $account->comicRoleAssignments->contains(fn ($assignment) => $assignment->role->value === $data['support_capacity'])) {
            throw ValidationException::withMessages([
                'support_capacity' => 'Choose a capacity that matches this account\'s CoMiC role.',
            ]);
        }

        DB::transaction(function () use ($data): void {
            $profile = ExpertProfile::query()->create([
                'user_id' => $data['user_id'],
                'region_id' => $data['region_id'] ?? null,
                'support_capacity' => $data['support_capacity'],
                'availability' => $data['availability'],
                'is_approved' => $data['is_approved'] ?? true,
                'bio' => $data['bio'] ?? null,
            ]);

            $position = 1;

            foreach ($data['areas'] as $area) {
                $primary = $area === $data['primary_area'];

                ExpertExpertise::query()->create([
                    'expert_profile_id' => $profile->id,
                    'area' => $area,
                    'is_primary' => $primary,
                    'position' => $primary ? 0 : $position++,
                ]);
            }
        });

        return back()->with('status', 'Expert profile saved.');
    }

    private function canRequest(User $user): bool
    {
        return $user->churchProfile !== null && ($user->isChurch() || $user->can(ComicPermission::MENTORSHIP_VIEW));
    }

    private function canAssign(User $user): bool
    {
        return $user->can(ComicPermission::ENGAGEMENTS_MANAGE)
            || $user->can(ComicPermission::MENTORSHIP_MANAGE);
    }

    private function canManageExperts(User $user): bool
    {
        return $user->can(ComicPermission::MENTORSHIP_MANAGE);
    }

    private function canView(User $user, SupportRequest $supportRequest): bool
    {
        return $this->canAssign($user) || $supportRequest->church_id === $user->churchProfile?->id;
    }

    private function canSchedule(User $user, SupportRequest $supportRequest): bool
    {
        if ($this->canView($user, $supportRequest)) {
            return true;
        }

        $supportRequest->loadMissing('assignee');

        return (int) $supportRequest->user_id === (int) $user->id
            || (int) ($supportRequest->assignee?->user_id ?? 0) === (int) $user->id;
    }
}
