<?php

namespace Database\Seeders;

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Comic\Access\ComicScopeLink;
use App\Enums\UserRole;
use App\Geography\Models\Denomination;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ComicAccessSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Refusing to seed CoMiC access in production.');

            return;
        }

        $password = Hash::make('password');

        $churchUser = User::query()->updateOrCreate(
            ['email' => 'church.admin@comic.me2.test'],
            [
                'name' => 'CoMiC Church Administrator',
                'password' => $password,
                'role' => UserRole::Church,
                'email_verified_at' => now(),
            ],
        );

        $church = Church::query()->updateOrCreate(
            ['user_id' => $churchUser->id],
            [
                'name' => 'CoMiC Demo Church',
                'denomination' => 'Demonstration',
                'location' => 'Nairobi',
                'contact_person' => 'Church Administrator',
                'phone' => '+254700000101',
                'status' => 'active',
            ],
        );

        $otherUser = User::query()->updateOrCreate(
            ['email' => 'other.church@comic.me2.test'],
            [
                'name' => 'Other Region Church',
                'password' => $password,
                'role' => UserRole::Church,
                'email_verified_at' => now(),
            ],
        );

        $otherChurch = Church::query()->updateOrCreate(
            ['user_id' => $otherUser->id],
            [
                'name' => 'Coast Fellowship',
                'denomination' => 'Demonstration',
                'location' => 'Mombasa',
                'contact_person' => 'Coast Contact',
                'status' => 'active',
            ],
        );

        $nairobi = Region::query()->where('name', 'Nairobi')->first();
        $coast = Region::query()->where('name', 'Coast')->first();
        $nairobiHub = Hub::query()->where('slug', 'nairobi-communication-learning-hub')->first();
        $denomination = Denomination::query()->where('name', 'Independent')->first();

        ComicScopeLink::query()->updateOrCreate(
            ['church_id' => $church->id],
            [
                'region_id' => $nairobi?->id,
                'hub_id' => $nairobiHub?->id,
                'denomination_id' => $denomination?->id,
            ],
        );

        ComicScopeLink::query()->updateOrCreate(
            ['church_id' => $otherChurch->id],
            [
                'region_id' => $coast?->id,
                'hub_id' => null,
                'denomination_id' => $denomination?->id,
            ],
        );

        $accounts = [
            ['super@comic.me2.test', 'CoMiC Super Administrator', UserRole::Admin, ComicRole::SuperAdministrator, []],
            ['admin@comic.me2.test', 'CoMiC Administrator', UserRole::PartnerOrganization, ComicRole::ComicAdministrator, []],
            ['region@comic.me2.test', 'Regional Coordinator', UserRole::PartnerOrganization, ComicRole::RegionalCoordinator, ['region_id' => $nairobi?->id, 'hub_id' => $nairobiHub?->id]],
            ['church.admin@comic.me2.test', 'CoMiC Church Administrator', UserRole::Church, ComicRole::ChurchAdministrator, ['church_id' => $church->id]],
            ['team@comic.me2.test', 'Communication Team Member', UserRole::Church, ComicRole::CommunicationTeamMember, ['church_id' => $church->id]],
            ['trainer@comic.me2.test', 'CoMiC Trainer', UserRole::PartnerOrganization, ComicRole::Trainer, []],
            ['mentor@comic.me2.test', 'CoMiC Mentor', UserRole::PartnerOrganization, ComicRole::MentorConsultant, ['church_id' => $church->id]],
            ['participant@comic.me2.test', 'CoMiC Participant', UserRole::PartnerOrganization, ComicRole::Participant, []],
            ['visitor@comic.me2.test', 'Public Visitor', UserRole::PartnerOrganization, ComicRole::PublicVisitor, []],
        ];

        foreach ($accounts as [$email, $name, $baseRole, $comicRole, $scope]) {
            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => $password,
                    'role' => $baseRole,
                    'email_verified_at' => now(),
                ],
            );

            ComicRoleAssignment::query()->updateOrCreate(
                ['user_id' => $user->id, 'role' => $comicRole->value],
                [
                    'church_id' => $scope['church_id'] ?? null,
                    'region_id' => $scope['region_id'] ?? null,
                    'hub_id' => $scope['hub_id'] ?? null,
                    'denomination_id' => $scope['denomination_id'] ?? null,
                ],
            );
        }
    }
}
