<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('crisis_emergency_contacts', function (Blueprint $table) {
            $table->text('phone')->change();
        });

        DB::table('crisis_emergency_contacts')->select('id', 'phone')->orderBy('id')->each(function (object $row): void {
            if (! is_string($row->phone) || $row->phone === '' || str_starts_with($row->phone, 'eyJpdiI6')) {
                return;
            }

            DB::table('crisis_emergency_contacts')->where('id', $row->id)->update([
                'phone' => Crypt::encryptString($row->phone),
            ]);
        });
    }

    public function down(): void
    {
        DB::table('crisis_emergency_contacts')->select('id', 'phone')->orderBy('id')->each(function (object $row): void {
            if (! is_string($row->phone) || ! str_starts_with($row->phone, 'eyJpdiI6')) {
                return;
            }

            try {
                $phone = Crypt::decryptString($row->phone);
            } catch (Throwable) {
                return;
            }

            DB::table('crisis_emergency_contacts')->where('id', $row->id)->update([
                'phone' => $phone,
            ]);
        });

        Schema::table('crisis_emergency_contacts', function (Blueprint $table) {
            $table->string('phone')->change();
        });
    }
};
