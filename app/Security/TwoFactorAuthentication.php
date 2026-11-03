<?php

namespace App\Security;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TwoFactorAuthentication
{
    public function __construct(private Totp $totp) {}

    public function isRequiredFor(User $user): bool
    {
        $portalRoles = config('comic-security.two_factor.required_portal_roles', []);

        if ($user->role !== null && in_array($user->role->value, $portalRoles, true)) {
            return true;
        }

        $comicRoles = config('comic-security.two_factor.required_comic_roles', []);

        if ($comicRoles === []) {
            return false;
        }

        return $user->comicRoleAssignments()
            ->whereIn('role', $comicRoles)
            ->exists();
    }

    public function begin(User $user): string
    {
        $secret = $this->totp->generateSecret();

        $user->forceFill([
            'two_factor_secret' => $secret,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();

        return $secret;
    }

    public function confirm(User $user, string $code): ?array
    {
        $secret = $user->two_factor_secret;

        if (! is_string($secret) || $secret === '') {
            return null;
        }

        if (! $this->totp->verify(
            $secret,
            $code,
            window: (int) config('comic-security.two_factor.window', 1),
            period: (int) config('comic-security.two_factor.period', 30),
        )) {
            return null;
        }

        $plain = [];
        $hashed = [];

        for ($index = 0; $index < 8; $index++) {
            $recovery = Str::lower(Str::random(4).'-'.Str::random(4));
            $plain[] = $recovery;
            $hashed[] = Hash::make($recovery);
        }

        $user->forceFill([
            'two_factor_recovery_codes' => $hashed,
            'two_factor_confirmed_at' => now(),
        ])->save();

        return $plain;
    }

    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ])->save();
    }

    public function challenge(User $user, string $code): bool
    {
        $code = trim($code);

        if ($this->totp->verify(
            (string) $user->two_factor_secret,
            $code,
            window: (int) config('comic-security.two_factor.window', 1),
            period: (int) config('comic-security.two_factor.period', 30),
        )) {
            return true;
        }

        return $this->consumeRecoveryCode($user, $code);
    }

    public function provisioningUri(User $user): ?string
    {
        $secret = $user->two_factor_secret;

        if (! is_string($secret) || $secret === '' || $user->hasConfirmedTwoFactor()) {
            return null;
        }

        return $this->totp->provisioningUri(
            $user->email,
            $secret,
            (string) config('comic-security.two_factor.issuer', 'CoMiC'),
        );
    }

    /**
     * @return list<string>
     */
    public function requiredRoleNames(): array
    {
        return array_values(array_unique(array_merge(
            config('comic-security.two_factor.required_comic_roles', []),
            config('comic-security.two_factor.required_portal_roles', []),
        )));
    }

    private function consumeRecoveryCode(User $user, string $code): bool
    {
        $normalized = Str::lower(preg_replace('/\s+/', '', $code) ?? '');
        $hashes = $user->two_factor_recovery_codes;

        if (! is_array($hashes) || $normalized === '') {
            return false;
        }

        foreach ($hashes as $index => $hash) {
            if (! is_string($hash) || ! Hash::check($normalized, $hash)) {
                continue;
            }

            unset($hashes[$index]);
            $user->forceFill([
                'two_factor_recovery_codes' => array_values($hashes),
            ])->save();

            return true;
        }

        return false;
    }
}
