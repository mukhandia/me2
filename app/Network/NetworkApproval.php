<?php

namespace App\Network;

use App\Comic\Access\ComicApplication;
use App\Enums\UserRole;
use App\Mentorship\Models\ExpertExpertise;
use App\Mentorship\Models\ExpertProfile;
use App\Models\User;
use App\Notifications\Comic\ComicNotifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NetworkApproval
{
    public function approve(ComicApplication $application, User $reviewer): ExpertProfile
    {
        return DB::transaction(function () use ($application, $reviewer): ExpertProfile {
            $user = User::query()->where('email', $application->email)->first();

            if (! $user) {
                $user = User::query()->create([
                    'name' => $application->name,
                    'email' => $application->email,
                    'password' => Hash::make(Str::random(40)),
                    'role' => UserRole::PartnerOrganization,
                    'must_set_password' => true,
                ]);
            }

            $profile = ExpertProfile::query()->firstOrNew(['user_id' => $user->id]);
            $profession = $application->profession;
            $profile->fill([
                'region_id' => $application->region_id ?: $profile->region_id,
                'support_capacity' => $profession?->supportCapacity() ?? $profile->support_capacity ?? 'mentor_consultant',
                'availability' => $application->availability ?: $profile->availability ?: 'available',
                'is_approved' => true,
                'bio' => $application->experience ?: $profile->bio,
            ]);
            $profile->save();

            $areas = array_values(array_filter(
                (array) $application->support_areas,
                fn (mixed $area) => is_string($area) && $area !== '',
            ));

            if ($areas !== []) {
                $profile->expertises()->delete();

                foreach ($areas as $position => $area) {
                    ExpertExpertise::query()->create([
                        'expert_profile_id' => $profile->id,
                        'area' => $area,
                        'is_primary' => $position === 0,
                        'position' => $position,
                    ]);
                }
            }

            $application->forceFill([
                'status' => 'approved',
                'user_id' => $user->id,
                'expert_profile_id' => $profile->id,
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
            ])->save();

            app(ComicNotifier::class)->announce(
                $user,
                __('CoMiC Network application approved'),
                __('Your application was approved and your mentorship profile is active.'),
                route('comic.join'),
            );

            return $profile;
        });
    }

    public function reject(ComicApplication $application, User $reviewer): void
    {
        $application->forceFill([
            'status' => 'rejected',
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ])->save();

        $user = User::query()->where('email', $application->email)->first();

        if ($user instanceof User) {
            app(ComicNotifier::class)->announce(
                $user,
                __('CoMiC Network application update'),
                __('Your application to join the CoMiC Network was not approved.'),
                route('comic.join'),
            );
        }
    }
}
