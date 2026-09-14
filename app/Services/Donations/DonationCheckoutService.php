<?php

namespace App\Services\Donations;

use App\Enums\DonationStatus;
use App\Enums\UserRole;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Sponsorship;
use App\Models\User;
use App\Payments\PaymentGatewayManager;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DonationCheckoutService
{
    public function __construct(private PaymentGatewayManager $gateways) {}

    /**
     * @param  array{
     *     amount: float|int|string,
     *     fund: string,
     *     frequency?: string,
     *     name?: string|null,
     *     email?: string|null,
     *     phone?: string|null,
     *     notes?: string|null,
     *     sponsorship_id?: int|null,
     * }  $input
     */
    public function initiate(array $input, ?User $actor = null): array
    {
        $user = $actor ?? $this->resolveDonorUser($input);

        $donation = Donation::query()->create([
            'user_id' => $user?->id,
            'amount' => $input['amount'],
            'currency' => config('payments.currency', 'KES'),
            'fund' => $input['fund'],
            'frequency' => $input['frequency'] ?? 'one-time',
            'status' => DonationStatus::Pending->value,
            'guest_name' => $input['name'] ?? $user?->name,
            'guest_email' => isset($input['email']) ? strtolower((string) $input['email']) : $user?->email,
            'payer_phone' => $input['phone'] ?? null,
            'notes' => $input['notes'] ?? null,
            'sponsorship_id' => $input['sponsorship_id'] ?? null,
            'donated_at' => now(),
        ]);

        if (! empty($input['sponsorship_id']) && $user) {
            $owns = Sponsorship::query()
                ->whereKey($input['sponsorship_id'])
                ->where('user_id', $user->id)
                ->exists();

            if (! $owns && ! $user->isAdmin()) {
                $donation->delete();
                abort(403, 'You cannot contribute to that sponsorship.');
            }
        }

        $result = $this->gateways->default()->createCheckout($donation->fresh(), [
            'phone' => $input['phone'] ?? $donation->payer_phone,
        ]);

        return [
            'donation' => $donation->fresh(),
            'checkout' => $result,
        ];
    }

    public function complete(Donation $donation, array $payload = []): Donation
    {
        $driver = $donation->payment_driver ?: config('payments.driver');

        return $this->gateways->driver($driver)->completeCheckout($donation, $payload);
    }

    /**
     * @param  array{name?: string|null, email?: string|null}  $input
     */
    private function resolveDonorUser(array $input): ?User
    {
        $email = isset($input['email']) ? strtolower(trim((string) $input['email'])) : null;
        if (! $email) {
            return null;
        }

        $user = User::query()->where('email', $email)->first();
        if ($user) {
            if ($user->isDonor() || $user->isSponsor() || $user->isAdmin()) {
                if ($user->isDonor()) {
                    Donor::query()->firstOrCreate(['user_id' => $user->id]);
                }

                return $user;
            }

            return null;
        }

        $user = User::query()->create([
            'name' => $input['name'] ?: 'Donor',
            'email' => $email,
            'password' => Hash::make(Str::password(20)),
            'role' => UserRole::Donor,
            'must_set_password' => true,
            'email_verified_at' => now(),
        ]);

        Donor::query()->create(['user_id' => $user->id]);

        return $user;
    }
}
