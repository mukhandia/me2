<?php

namespace Database\Seeders;

use App\Communication\Permissions;
use App\Enums\UserRole;
use App\Models\Communication\CommunicationAccessGrant;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommunicationAccessSeeder extends Seeder
{
    public function run(): void
    {
        $churchUser = User::query()->where('email', 'church@me2foundation.org')->first();
        $church = $churchUser?->churchProfile;

        if ($churchUser !== null && $church !== null) {
            CommunicationAccessGrant::storeFor(
                $churchUser,
                'church',
                $church->id,
                null,
                Permissions::churchAdministrator(),
            );

            $this->grantTeamMember($church->id);
            $this->grantReviewer($church->id);
            $this->grantCrisisTeam($church->id);
        }

        $admin = User::query()->where('email', 'admin@me2foundation.org')->first();

        if ($admin !== null) {
            CommunicationAccessGrant::storeFor(
                $admin,
                'global',
                null,
                null,
                Permissions::crisis(),
            );
        }
    }

    private function grantTeamMember(int $churchId): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'comms.member@me2foundation.org'],
            [
                'name' => 'Communications Member',
                'password' => 'password',
                'role' => UserRole::Church,
                'email_verified_at' => now(),
            ],
        );

        CommunicationAccessGrant::storeFor($user, 'church', $churchId, null, Permissions::teamMember());
    }

    private function grantReviewer(int $churchId): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'comms.reviewer@me2foundation.org'],
            [
                'name' => 'Communications Reviewer',
                'password' => 'password',
                'role' => UserRole::Church,
                'email_verified_at' => now(),
            ],
        );

        CommunicationAccessGrant::storeFor($user, 'church', $churchId, null, Permissions::reviewer());
    }

    private function grantCrisisTeam(int $churchId): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'crisis.team@me2foundation.org'],
            [
                'name' => 'Crisis Team Lead',
                'password' => 'password',
                'role' => UserRole::Church,
                'email_verified_at' => now(),
            ],
        );

        CommunicationAccessGrant::storeFor($user, 'church', $churchId, null, Permissions::crisisTeam());
    }
}
