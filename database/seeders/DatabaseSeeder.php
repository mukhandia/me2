<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command?->error('Refusing to seed demo data in production.');

            return;
        }

        $this->call([
            PortalSeeder::class,
            GeographySeeder::class,
            ComicAccessSeeder::class,
            ResourceLibrarySeeder::class,
            ToolkitSeeder::class,
            CommunicationTemplateSeeder::class,
            CommunicationAccessSeeder::class,
            CrisisCommunicationSeeder::class,
            NotificationTemplateSeeder::class,
            LearningCentreSeeder::class,
            FoundationLearningSeeder::class,
            AccelerationSeeder::class,
            InfraGuidanceSeeder::class,
            ComicPaymentSeeder::class,
        ]);
    }
}
