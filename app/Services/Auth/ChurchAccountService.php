<?php

namespace App\Services\Auth;

use App\Enums\UserRole;
use App\Models\Church;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ChurchAccountService
{
    /**
     * @param  array{
     *     name: string,
     *     denomination: string,
     *     country: string,
     *     county: string,
     *     region: string,
     *     town: string,
     *     location: string,
     *     website?: string|null,
     *     email: string,
     *     phone: string,
     *     congregations_count: int,
     *     membership_approx: int,
     *     contact_person: string,
     *     senior_pastor: string,
     *     senior_pastor_contact: string,
     *     communication_lead: string,
     *     communication_lead_contact: string,
     *     communication_team_size: int,
     *     communication_channels: array<string, bool>,
     *     password: string,
     * }  $data
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $email = strtolower($data['email']);

            $user = User::query()->create([
                'name' => $data['contact_person'],
                'email' => $email,
                'password' => Hash::make($data['password']),
                'role' => UserRole::Church,
                'must_set_password' => false,
                'email_verified_at' => now(),
            ]);

            Church::query()->create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'denomination' => $data['denomination'],
                'country' => $data['country'],
                'county' => $data['county'],
                'region' => $data['region'],
                'town' => $data['town'],
                'location' => $data['location'],
                'website' => $data['website'] ?? null,
                'email' => $email,
                'contact_person' => $data['contact_person'],
                'phone' => $data['phone'],
                'congregations_count' => $data['congregations_count'],
                'membership_approx' => $data['membership_approx'],
                'senior_pastor' => $data['senior_pastor'],
                'senior_pastor_contact' => $data['senior_pastor_contact'],
                'communication_lead' => $data['communication_lead'],
                'communication_lead_contact' => $data['communication_lead_contact'],
                'communication_team_size' => $data['communication_team_size'],
                'communication_channels' => $data['communication_channels'],
                'status' => 'active',
                'registered_at' => now(),
            ]);

            return $user;
        });
    }
}
