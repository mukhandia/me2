<?php

namespace App\Security;

use App\Comic\Access\ComicApplication;
use App\Models\DataConsent;
use App\Models\DataSubjectRequest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class DataSubjectExporter
{
    /**
     * @return array<string, mixed>
     */
    public function payload(User $user): array
    {
        $user->loadMissing([
            'sponsorProfile',
            'donorProfile',
            'churchProfile',
            'partnerOrganization',
            'comicRoleAssignments',
        ]);

        return [
            'exported_at' => now()->toIso8601String(),
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role?->value,
                'locale' => $user->locale,
                'low_data_mode' => (bool) $user->low_data_mode,
                'created_at' => $user->created_at?->toIso8601String(),
            ],
            'sponsor' => $user->sponsorProfile?->only(['organization', 'phone', 'country', 'preferred_contact']),
            'donor' => $user->donorProfile?->only(['phone', 'organization']),
            'church' => $user->churchProfile?->makeHidden([])->attributesToArray(),
            'partner' => $user->partnerOrganization?->only(['name', 'phone', 'contact_person', 'country']),
            'comic_roles' => $user->comicRoleAssignments->map(fn ($assignment) => [
                'role' => $assignment->role?->value ?? $assignment->role,
                'church_id' => $assignment->church_id,
                'region_id' => $assignment->region_id,
                'hub_id' => $assignment->hub_id,
                'denomination_id' => $assignment->denomination_id,
            ])->all(),
            'consents' => DataConsent::query()
                ->where(function ($query) use ($user): void {
                    $query->whereMorphedTo('consentable', $user)
                        ->orWhere('accepted_by', $user->id);
                })
                ->get(['purpose', 'version', 'accepted_at', 'consentable_type', 'consentable_id'])
                ->toArray(),
            'applications' => ComicApplication::query()
                ->where('email', $user->email)
                ->get(['name', 'email', 'church_name', 'message', 'status', 'created_at'])
                ->toArray(),
            'requests' => $user->dataSubjectRequests()
                ->get(['type', 'status', 'note', 'created_at', 'processed_at'])
                ->toArray(),
        ];
    }

    public function store(DataSubjectRequest $request): string
    {
        $request->loadMissing('user');
        $path = 'data-exports/request-'.$request->id.'.json';
        Storage::disk('private')->put($path, json_encode(
            $this->payload($request->user),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        ));

        return $path;
    }
}
