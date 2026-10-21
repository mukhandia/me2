<?php

namespace App\Security;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DataSubjectEraser
{
    /**
     * Anonymise the account without writing phone numbers into the model audit trail.
     * Consent rows and audit logs are kept as evidence of the request.
     */
    public function erase(User $user): void
    {
        DB::transaction(function () use ($user): void {
            DB::table('sponsors')->where('user_id', $user->id)->update([
                'phone' => null,
                'organization' => null,
            ]);

            DB::table('donors')->where('user_id', $user->id)->update([
                'phone' => null,
                'organization' => null,
            ]);

            if (DB::getSchemaBuilder()->hasTable('partner_organizations')) {
                DB::table('partner_organizations')->where('user_id', $user->id)->update([
                    'phone' => null,
                    'contact_person' => null,
                ]);
            }

            DB::table('churches')->where('user_id', $user->id)->update([
                'email' => null,
                'phone' => null,
                'contact_person' => 'Removed',
                'senior_pastor_contact' => null,
                'communication_lead_contact' => null,
            ]);

            $user->forceFill([
                'name' => 'Deleted user',
                'email' => 'deleted-'.$user->id.'@anonymized.invalid',
                'password' => Hash::make(Str::password(40)),
                'two_factor_secret' => null,
                'two_factor_recovery_codes' => null,
                'two_factor_confirmed_at' => null,
                'remember_token' => null,
                'locale' => null,
            ])->save();
        });
    }
}
