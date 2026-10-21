<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('case_studies');

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users', 'id', 'case_study_author_fk')
                ->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('church_profile');
            $table->text('initial_challenge');
            $table->text('assessment');
            $table->text('intervention');
            $table->text('implementation');
            $table->text('results');
            $table->text('lessons_learned');
            $table->text('testimonial')->nullable();
            $table->text('before_indicators')->nullable();
            $table->text('after_indicators')->nullable();
            $table->boolean('consent_granted')->default(false)->index('case_study_consent_idx');
            $table->string('consent_holder')->nullable();
            $table->string('consent_role')->nullable();
            $table->timestamp('consented_at')->nullable();
            $table->text('consent_notes')->nullable();
            $table->boolean('is_published')->default(false)->index('case_study_published_idx');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
