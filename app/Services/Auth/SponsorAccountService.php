<?php

namespace App\Services\Auth;

use App\Enums\UserRole;
use App\Models\Sponsor;
use App\Models\User;
use App\Notifications\SetPasswordNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class SponsorAccountService
{
    /**
     * @param  array{
     *     name: string,
     *     email: string,
     *     password?: string|null,
     *     organization?: string|null,
     *     phone?: string|null,
     *     country?: string|null,
     *     send_invite?: bool,
     * }  $data
     */
    public function register(array $data): User
    {
        $email = strtolower($data['email']);
        $hasPassword = filled($data['password'] ?? null);

        $user = User::query()->create([
            'name' => $data['name'],
            'email' => $email,
            'password' => Hash::make($hasPassword ? $data['password'] : Str::password(20)),
            'role' => UserRole::Sponsor,
            'must_set_password' => ! $hasPassword,
            'email_verified_at' => $hasPassword ? now() : null,
        ]);

        Sponsor::query()->create([
            'user_id' => $user->id,
            'organization' => $data['organization'] ?? null,
            'phone' => $data['phone'] ?? null,
            'country' => $data['country'] ?? null,
            'preferred_contact' => 'email',
            'max_active_sponsorships' => 1,
        ]);

        if (! $hasPassword || ($data['send_invite'] ?? false)) {
            $this->sendSetPasswordInvite($user);
        }

        return $user;
    }

    /**
     * Ensure a sponsor profile exists for guest applications and invite password setup when needed.
     *
     * @param  array{
     *     name: string,
     *     email: string,
     *     organization?: string|null,
     *     phone?: string|null,
     *     country?: string|null,
     * }  $data
     */
    public function resolveFromApplication(array $data, ?User $auth = null): User
    {
        if ($auth?->isSponsor()) {
            Sponsor::query()->firstOrCreate(
                ['user_id' => $auth->id],
                ['max_active_sponsorships' => 1],
            );

            return $auth;
        }

        $email = strtolower($data['email']);
        $user = User::query()->where('email', $email)->first();

        if ($user && ! $user->isSponsor()) {
            abort(422, 'That email belongs to a non-sponsor account. Please sign in with a sponsor account.');
        }

        $created = false;
        if (! $user) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $email,
                'password' => Hash::make(Str::password(20)),
                'role' => UserRole::Sponsor,
                'must_set_password' => true,
                'email_verified_at' => now(),
            ]);
            $created = true;
        }

        Sponsor::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'organization' => $data['organization'] ?? null,
                'phone' => $data['phone'] ?? null,
                'country' => $data['country'] ?? null,
                'preferred_contact' => 'email',
                'max_active_sponsorships' => max(1, (int) ($user->sponsorProfile?->max_active_sponsorships ?? 1)),
            ],
        );

        if ($created || $user->must_set_password) {
            $this->sendSetPasswordInvite($user);
        }

        return $user;
    }

    public function sendSetPasswordInvite(User $user): void
    {
        $token = Password::broker()->createToken($user);
        $user->notify(new SetPasswordNotification($token));
    }

    public function setPassword(User $user, string $password): void
    {
        $user->forceFill([
            'password' => Hash::make($password),
            'must_set_password' => false,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();
    }
}
