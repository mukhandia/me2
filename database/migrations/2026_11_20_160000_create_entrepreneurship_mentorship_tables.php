<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entrepreneurship_mentors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->json('expertise')->nullable();
            $table->text('background')->nullable();
            $table->json('guidance_areas')->nullable();
            $table->string('session_format')->default('video');
            $table->unsignedInteger('duration_minutes')->default(60);
            $table->decimal('fee', 10, 2)->default(0);
            $table->string('currency', 3)->default('USD');
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('entrepreneurship_mentor_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('entrepreneurship_mentors')->cascadeOnDelete();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['mentor_id', 'starts_at'], 'ent_mentor_slots_mentor_starts_idx');
        });

        Schema::create('entrepreneurship_mentor_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->foreignId('mentor_id')->constrained('entrepreneurship_mentors')->cascadeOnDelete();
            $table->foreignId('slot_id')->nullable()->constrained('entrepreneurship_mentor_slots')->nullOnDelete();
            $table->foreignId('entrepreneur_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('entrepreneur_name');
            $table->string('entrepreneur_email');
            $table->string('entrepreneur_phone')->nullable();
            $table->string('session_format');
            $table->unsignedInteger('duration_minutes');
            $table->decimal('fee', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->string('booking_status')->default('pending_payment');
            $table->string('payment_status')->default('pending');
            $table->string('payment_provider')->default('fake');
            $table->string('payment_reference')->nullable();
            $table->timestamp('policy_accepted_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['booking_status', 'payment_status'], 'ent_mentor_bookings_status_idx');
            $table->index('entrepreneur_email', 'ent_mentor_bookings_email_idx');
        });

        Schema::create('entrepreneurship_mentorship_settings', function (Blueprint $table) {
            $table->id();
            $table->json('config');
            $table->timestamps();
        });

        $now = now();

        DB::table('entrepreneurship_mentorship_settings')->insert([
            'config' => json_encode([
                'payment_driver' => 'fake',
                'currency' => 'USD',
                'default_fee' => 0,
                'default_duration_minutes' => 60,
                'default_session_format' => 'video',
                'policy_enabled' => false,
                'policy_text' => 'Cancellation, rescheduling, refund, and no-show policy pending ME2 approval. Bookings remain subject to programme confirmation until the approved policy is published.',
                'allow_cancel' => false,
                'allow_reschedule' => false,
            ]),
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if (Schema::hasTable('entrepreneurship_notification_templates')) {
            DB::table('entrepreneurship_notification_templates')->insert([
                [
                    'key' => 'mentor_booking_confirmed',
                    'subject' => 'Mentorship booking confirmed {{reference}}',
                    'body' => "Hello {{full_name}},\n\nYour mentorship booking {{reference}} with {{mentor_name}} on {{starts_at}} is confirmed. Fee: {{fee}}.\n\nPayment has been received.\n\nME2 Entrepreneurship",
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'key' => 'mentor_booking_assigned',
                    'subject' => 'New mentorship booking {{reference}}',
                    'body' => "Hello,\n\nYou have a confirmed mentorship session {{reference}} with {{full_name}} on {{starts_at}}.\n\nME2 Entrepreneurship",
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('entrepreneurship_mentor_bookings');
        Schema::dropIfExists('entrepreneurship_mentor_slots');
        Schema::dropIfExists('entrepreneurship_mentors');
        Schema::dropIfExists('entrepreneurship_mentorship_settings');
    }
};
