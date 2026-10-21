<?php

namespace Database\Seeders;

use App\Enums\Learning\CourseStatus;
use App\Enums\Learning\DeliveryMode;
use App\Enums\Learning\LessonType;
use App\Models\ComicCategory;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\CourseTag;
use App\Models\Learning\Lesson;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FoundationLearningSeeder extends Seeder
{
    /**
     * Foundation modules from the CoMiC development framework.
     *
     * @var array<string, list<string>>
     */
    public const MODULES = [
        'Foundation: Theology' => [
            'Biblical communication',
            'Gospel proclamation',
            'Christian witness',
            'Theology of mission',
            'Communication ethics',
            'Christian public witness',
            'Communicating across generations',
            'Communicating truth in contemporary culture',
        ],
        'Foundation: Literacy' => [
            'Media literacy',
            'Digital literacy',
            'Social media literacy',
            'Understanding digital culture',
            'Audience understanding',
            'Public narratives',
            'Information ecosystems',
            'Misinformation and disinformation',
            'Responsible digital engagement',
            'Media ethics',
        ],
    ];

    public function run(): void
    {
        $theologyCategory = ComicCategory::query()->where('slug', 'theology')->value('id');
        $literacyCategory = ComicCategory::query()->where('slug', 'media-literacy')->value('id');

        foreach (self::MODULES as $title => $lessons) {
            $categoryId = str_contains($title, 'Theology') ? $theologyCategory : $literacyCategory;
            $key = str_contains($title, 'Theology') ? 'theology' : 'media-literacy';

            $category = CourseCategory::query()->updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'name' => $title,
                    'assessment_category_key' => $key,
                    'comic_category_id' => $categoryId,
                    'description' => $title.' modules for CoMiC level 1.',
                ],
            );

            $tag = CourseTag::query()->updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'name' => $title,
                    'assessment_category_key' => $key,
                ],
            );

            $course = Course::query()->updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'category_id' => $category->id,
                    'title' => $title,
                    'summary' => $title.' for the CoMiC foundation level.',
                    'description' => 'Lessons for '.$title.'. Each lesson keeps a video placeholder until an administrator adds a real video URL.',
                    'programme_label' => 'CoMiC Learning Centre',
                    'status' => CourseStatus::Published,
                    'delivery_mode' => DeliveryMode::Online,
                    'duration_hours' => count($lessons),
                    'lessons_required_percent' => 100,
                    'require_quiz_pass' => false,
                    'quiz_pass_score' => 70,
                    'require_assignments' => false,
                    'require_attendance' => false,
                    'framework_level' => 'foundation',
                    'published_at' => now(),
                    'archived_at' => null,
                ],
            );

            $course->tags()->sync([$tag->id]);

            foreach ($lessons as $position => $lessonTitle) {
                Lesson::query()->updateOrCreate(
                    ['course_id' => $course->id, 'slug' => Str::slug($lessonTitle)],
                    [
                        'title' => $lessonTitle,
                        'position' => $position + 1,
                        'type' => LessonType::Video,
                        'video_url' => null,
                        'body' => LearningCentreSeeder::VIDEO_PLACEHOLDER."\n\n".$lessonTitle,
                        'duration_minutes' => 20,
                        'is_required' => true,
                    ],
                );
            }
        }
    }
}
