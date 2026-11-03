<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->addColumn('profession', function (Blueprint $table): void {
            $table->string('profession')->nullable()->index('comic_app_profession_idx');
        });
        $this->addColumn('expertise', function (Blueprint $table): void {
            $table->text('expertise')->nullable();
        });
        $this->addColumn('experience', function (Blueprint $table): void {
            $table->text('experience')->nullable();
        });
        $this->addColumn('country', function (Blueprint $table): void {
            $table->string('country')->nullable();
        });
        $this->addColumn('county', function (Blueprint $table): void {
            $table->string('county')->nullable();
        });
        $this->addColumn('region', function (Blueprint $table): void {
            $table->string('region')->nullable();
        });
        $this->addColumn('region_id', function (Blueprint $table): void {
            $table->unsignedBigInteger('region_id')->nullable()->index('comic_app_region_idx');
        });
        $this->addColumn('availability', function (Blueprint $table): void {
            $table->string('availability')->nullable()->index('comic_app_availability_idx');
        });
        $this->addColumn('support_areas', function (Blueprint $table): void {
            $table->json('support_areas')->nullable();
        });
        $this->addColumn('user_id', function (Blueprint $table): void {
            $table->foreignId('user_id')->nullable()->constrained(indexName: 'comic_app_user_fk')->nullOnDelete();
        });
        $this->addColumn('expert_profile_id', function (Blueprint $table): void {
            $table->foreignId('expert_profile_id')
                ->nullable()
                ->constrained('expert_profiles', 'id', 'comic_app_expert_fk')
                ->nullOnDelete();
        });
        $this->addColumn('reviewed_by', function (Blueprint $table): void {
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users', 'id', 'comic_app_reviewer_fk')
                ->nullOnDelete();
        });
        $this->addColumn('reviewed_at', function (Blueprint $table): void {
            $table->timestamp('reviewed_at')->nullable();
        });

        $churchName = collect(Schema::getColumns('comic_applications'))->firstWhere('name', 'church_name');

        if (is_array($churchName) && ($churchName['nullable'] ?? false) !== true) {
            Schema::table('comic_applications', function (Blueprint $table): void {
                $table->string('church_name')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('comic_applications', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('reviewed_by');
            $table->dropConstrainedForeignId('expert_profile_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn([
                'profession',
                'expertise',
                'experience',
                'country',
                'county',
                'region',
                'region_id',
                'availability',
                'support_areas',
                'reviewed_at',
            ]);
            $table->string('church_name')->nullable(false)->change();
        });
    }

    private function addColumn(string $column, callable $callback): void
    {
        if (Schema::hasColumn('comic_applications', $column)) {
            return;
        }

        Schema::table('comic_applications', $callback);
    }
};
