<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('status')->default('completed')->after('notes')->index();
            $table->string('frequency')->default('one-time')->after('status');
            $table->string('payment_driver')->nullable()->after('frequency');
            $table->string('payment_reference')->nullable()->unique()->after('payment_driver');
            $table->string('checkout_session_id')->nullable()->index()->after('payment_reference');
            $table->string('receipt_number')->nullable()->unique()->after('checkout_session_id');
            $table->string('guest_name')->nullable()->after('receipt_number');
            $table->string('guest_email')->nullable()->index()->after('guest_name');
            $table->string('payer_phone')->nullable()->after('guest_email');
            $table->string('merchant_request_id')->nullable()->index()->after('payer_phone');
            $table->foreignId('sponsorship_id')->nullable()->after('merchant_request_id')->constrained()->nullOnDelete();
            $table->timestamp('paid_at')->nullable()->after('sponsorship_id');
        });

        DB::table('donations')->whereNull('paid_at')->whereNotNull('donated_at')->update([
            'paid_at' => DB::raw('donated_at'),
        ]);
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sponsorship_id');
            $table->dropColumn([
                'status',
                'frequency',
                'payment_driver',
                'payment_reference',
                'checkout_session_id',
                'receipt_number',
                'guest_name',
                'guest_email',
                'payer_phone',
                'merchant_request_id',
                'paid_at',
            ]);
        });
    }
};
