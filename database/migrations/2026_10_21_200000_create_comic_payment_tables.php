<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('currency', 3)->default('KES');
            $table->timestamps();
        });

        Schema::create('comic_offerings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique('comic_offerings_slug_uq');
            $table->string('kind');
            $table->string('name');
            $table->text('summary')->nullable();
            $table->string('currency', 3)->default('KES');
            $table->unsignedInteger('price_amount')->default(0);
            $table->boolean('price_set')->default(false);
            $table->unsignedInteger('seats')->nullable();
            $table->foreignId('course_id')->nullable()->constrained('learning_courses')->nullOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['kind', 'is_active'], 'comic_offerings_kind_idx');
        });

        Schema::table('learning_courses', function (Blueprint $table) {
            $table->boolean('is_paid')->default(false);
            $table->unsignedInteger('price_amount')->default(0);
            $table->string('price_currency', 3)->default('KES');
        });

        Schema::create('comic_orders', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique('comic_orders_number_uq');
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('region_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('offering_id')->constrained('comic_offerings')->cascadeOnDelete();
            $table->foreignId('voucher_id')->nullable();
            $table->string('currency', 3);
            $table->unsignedInteger('amount');
            $table->string('status')->default('pending');
            $table->string('driver');
            $table->string('payer_phone')->nullable();
            $table->string('provider_reference')->nullable();
            $table->string('checkout_id')->nullable();
            $table->text('details')->nullable();
            $table->string('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'paid_at'], 'comic_orders_paid_idx');
            $table->index('region_id', 'comic_orders_region_idx');
        });

        Schema::create('comic_invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique('comic_invoices_order_uq')->constrained('comic_orders')->cascadeOnDelete();
            $table->string('number')->unique('comic_invoices_number_uq');
            $table->timestamp('issued_at');
            $table->timestamps();
        });

        Schema::create('comic_payment_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_key')->unique('comic_pay_events_key_uq');
            $table->foreignId('order_id')->nullable()->constrained('comic_orders')->nullOnDelete();
            $table->string('driver');
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('comic_vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offering_id')->constrained('comic_offerings')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('comic_orders')->nullOnDelete();
            $table->string('code')->unique('comic_vouchers_code_uq');
            $table->unsignedInteger('seats_total');
            $table->unsignedInteger('seats_used')->default(0);
            $table->string('sponsor_name')->nullable();
            $table->timestamps();
        });

        Schema::table('comic_orders', function (Blueprint $table) {
            $table->foreign('voucher_id', 'comic_orders_voucher_fk')->references('id')->on('comic_vouchers')->nullOnDelete();
        });

        Schema::create('comic_access_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->unique('comic_access_order_uq')->constrained('comic_orders')->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('offering_id')->constrained('comic_offerings')->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained('learning_courses')->nullOnDelete();
            $table->foreignId('enrollment_id')->nullable()->constrained('learning_enrollments')->nullOnDelete();
            $table->foreignId('support_request_id')->nullable()->constrained('support_requests')->nullOnDelete();
            $table->unsignedInteger('seats')->default(1);
            $table->timestamps();
            $table->index(['user_id', 'course_id'], 'comic_access_user_course_idx');
        });

        Schema::create('comic_partnership_grants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offering_id')->nullable()->constrained('comic_offerings')->nullOnDelete();
            $table->string('partner_name');
            $table->string('title');
            $table->text('notes')->nullable();
            $table->unsignedInteger('amount')->default(0);
            $table->string('currency', 3)->default('KES');
            $table->unsignedInteger('churches_covered')->default(0);
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_partnership_grants');
        Schema::dropIfExists('comic_access_grants');
        Schema::table('comic_orders', function (Blueprint $table) {
            $table->dropForeign('comic_orders_voucher_fk');
        });
        Schema::dropIfExists('comic_vouchers');
        Schema::dropIfExists('comic_payment_events');
        Schema::dropIfExists('comic_invoices');
        Schema::dropIfExists('comic_orders');
        Schema::table('learning_courses', function (Blueprint $table) {
            $table->dropColumn(['is_paid', 'price_amount', 'price_currency']);
        });
        Schema::dropIfExists('comic_offerings');
        Schema::dropIfExists('comic_payment_settings');
    }
};
