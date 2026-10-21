<?php

namespace Database\Seeders;

use App\Comic\ComicEightStepMigration;
use App\Models\ComicInfraArea;
use App\Models\ComicMaturityStage;
use App\Models\ComicMaturityWeight;
use App\Models\ComicProgrammeStage;
use App\Models\ComicSkillArea;
use App\Models\ComicTeamCapacityWeight;
use App\Models\ComicTeamRole;
use App\Models\ComicTechArea;
use App\Models\ComicTechRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Default CoMiC catalogue rows. Each migration calls only its own method.
 * updateOrCreate keeps an administrator's later edits on the same slug or key.
 */
class ComicCapacitySeeder extends Seeder
{
    public function run(): void
    {
        $this->infrastructure();
        $this->team();
        $this->stages();
        $this->technology();
        $this->maturity();
        $this->capacityWeights();
    }

    public function infrastructure(): void
    {
        if (! Schema::hasTable('comic_infra_areas')) {
            return;
        }

        $areas = [
            ['Website systems', 'website-systems'],
            ['Social media platforms', 'social-media-platforms'],
            ['Email communication', 'email-communication'],
            ['WhatsApp communication', 'whatsapp-communication'],
            ['Livestreaming', 'livestreaming'],
            ['Audio/video systems', 'audio-video-systems'],
            ['Content management', 'content-management'],
            ['Digital archives', 'digital-archives'],
            ['Photography systems', 'photography-systems'],
            ['Video production', 'video-production'],
            ['Graphic design', 'graphic-design'],
            ['Communication databases', 'communication-databases'],
            ['Internal communication channels', 'internal-channels'],
            ['Content distribution workflows', 'content-distribution'],
        ];

        foreach ($areas as $index => [$name, $slug]) {
            ComicInfraArea::query()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    public function team(): void
    {
        if (Schema::hasTable('comic_team_roles')) {
            $roles = [
                ['Communication Director/Coordinator', 'communication-director'],
                ['Social Media Manager', 'social-media-manager'],
                ['Content Creator', 'content-creator'],
                ['Graphic Designer', 'graphic-designer'],
                ['Photographer', 'photographer'],
                ['Videographer', 'videographer'],
                ['Web Administrator', 'web-administrator'],
                ['Copywriter', 'copywriter'],
                ['Public Relations Officer', 'public-relations-officer'],
                ['Livestream/Technical Officer', 'livestream-officer'],
                ['Communications Assistant', 'communications-assistant'],
            ];

            foreach ($roles as $index => [$name, $slug]) {
                ComicTeamRole::query()->updateOrCreate(['slug' => $slug], [
                    'name' => $name,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
        }

        if (! Schema::hasTable('comic_skill_areas')) {
            return;
        }

        $skills = [
            ['Communication strategy', 'communication-strategy'],
            ['Writing and editing', 'writing-and-editing'],
            ['Social media', 'social-media'],
            ['Graphic design', 'graphic-design'],
            ['Photography', 'photography'],
            ['Video production', 'video-production'],
            ['Public relations', 'public-relations'],
            ['Digital tools', 'digital-tools'],
            ['AI tools', 'ai-tools'],
        ];

        foreach ($skills as $index => [$name, $slug]) {
            ComicSkillArea::query()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    public function stages(): void
    {
        if (! Schema::hasTable('comic_programme_stages')) {
            return;
        }

        foreach (ComicEightStepMigration::definitions() as $stage) {
            ComicProgrammeStage::query()->updateOrCreate(['key' => $stage['key']], [
                'phase_number' => $stage['number'],
                'name' => $stage['name'],
                'description' => $stage['description'],
                'threshold' => $stage['threshold'],
                'sort_order' => $stage['number'],
                'is_active' => true,
            ]);
        }
    }

    public function capacityWeights(): void
    {
        if (! Schema::hasTable('comic_team_capacity_weights')) {
            return;
        }

        $weights = [
            ['skills', 'Skills'],
            ['training', 'Training'],
            ['role_clarity', 'Role clarity'],
            ['systems', 'Systems'],
            ['implementation', 'Implementation'],
            ['outcomes', 'Communication outcomes'],
        ];

        foreach ($weights as $index => [$dimension, $label]) {
            ComicTeamCapacityWeight::query()->updateOrCreate(['dimension' => $dimension], [
                'label' => $label,
                'weight' => 1,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    public function technology(): void
    {
        if (! Schema::hasTable('comic_tech_areas')) {
            return;
        }

        $areas = [
            ['Internet connectivity', 'internet-connectivity'],
            ['Devices', 'devices'],
            ['Website', 'website'],
            ['Social media', 'social-media'],
            ['Content production equipment', 'content-production-equipment'],
            ['Software', 'software'],
            ['Staff skills', 'staff-skills'],
            ['AI readiness', 'ai-readiness'],
            ['Data management', 'data-management'],
            ['Cybersecurity awareness', 'cybersecurity-awareness'],
            ['Budget and resources', 'budget-resources'],
        ];

        foreach ($areas as $index => [$name, $slug]) {
            $area = ComicTechArea::query()->updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => 'Rate how ready the church is for '.$name.'.',
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);

            if (! Schema::hasTable('comic_tech_rules')) {
                continue;
            }

            ComicTechRule::query()->updateOrCreate(['code' => $slug.'-strengthen'], [
                'comic_tech_area_id' => $area->id,
                'min_score' => 1,
                'max_score' => 2,
                'title' => 'Strengthen {area}',
                'body' => 'CoMiC can help the church raise {area} from {score}. The church takes part by naming an owner and a next step.',
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }

    public function maturity(): void
    {
        if (Schema::hasTable('comic_maturity_weights')) {
            $weights = [
                ['foundation', 'Foundation'],
                ['systems', 'Systems'],
                ['capacity', 'Capacity'],
                ['infrastructure', 'Infrastructure'],
                ['technology', 'Technology'],
                ['implementation', 'Implementation'],
            ];

            foreach ($weights as $index => [$dimension, $label]) {
                ComicMaturityWeight::query()->updateOrCreate(['dimension' => $dimension], [
                    'label' => $label,
                    'weight' => 1,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
        }

        if (! Schema::hasTable('comic_maturity_stages')) {
            return;
        }

        $stages = [
            ['emerging', 'Emerging', 'Communication is largely informal and fragmented.', 0, 1],
            ['developing', 'Developing', 'Basic communication structures exist but require strengthening.', 1.5, 2],
            ['functional', 'Functional', 'The church has established communication systems and roles.', 2.5, 3],
            ['strategic', 'Strategic', 'Communication is intentional, coordinated and data-informed.', 3.5, 4],
            ['multiplying', 'Multiplying', 'The church demonstrates mature communication practice and can support other churches.', 4.5, 5],
        ];

        foreach ($stages as [$key, $name, $description, $min, $order]) {
            ComicMaturityStage::query()->updateOrCreate(['key' => $key], [
                'name' => $name,
                'description' => $description,
                'min_score' => $min,
                'sort_order' => $order,
            ]);
        }
    }
}
