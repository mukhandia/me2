<?php

namespace Database\Seeders;

use App\Enums\Learning\CourseStatus;
use App\Enums\Learning\DeliveryMode;
use App\Enums\Learning\LessonType;
use App\Enums\Learning\ResourceKind;
use App\Models\ComicCategory;
use App\Models\Learning\Course;
use App\Models\Learning\CourseCategory;
use App\Models\Learning\CourseTag;
use App\Models\Learning\LearningResource;
use App\Models\Learning\Lesson;
use App\Models\Learning\Quiz;
use App\Models\Learning\QuizQuestion;
use App\Models\Learning\Trainer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LearningCentreSeeder extends Seeder
{
    public const VIDEO_PLACEHOLDER = 'Video placeholder: add the lesson video URL in course administration. No video link is stored until an administrator adds one.';

    /**
     * @var array<string, string>
     */
    private const LEVELS = [
        'theology' => 'foundation',
        'communication-strategy' => 'systems',
        'media-literacy' => 'foundation',
        'digital-literacy' => 'foundation',
        'social-media' => 'systems',
        'content-production' => 'systems',
        'crisis-communication' => 'systems',
        'audience-understanding' => 'foundation',
        'communication-ethics' => 'foundation',
        'ai-adoption' => 'acceleration',
        'analytics' => 'acceleration',
        'roles' => 'systems',
    ];

    /**
     * Titles are the catalogue contract. assessment_category_key is how an
     * assessment report links suggested training to a course.
     *
     * @var list<array{title: string, key: string, summary: string, hours: int, mode: DeliveryMode}>
     */
    public const COURSES = [
        ['title' => 'Theology of Christian Communication', 'key' => 'theology', 'summary' => 'Biblical foundations for truthful, gracious communication in the church.', 'hours' => 10, 'mode' => DeliveryMode::Blended],
        ['title' => 'Church Communication Strategy', 'key' => 'communication-strategy', 'summary' => 'Plan a communication strategy that serves mission, discipleship, and the community.', 'hours' => 8, 'mode' => DeliveryMode::Blended],
        ['title' => 'Media Literacy', 'key' => 'media-literacy', 'summary' => 'Read, question, and use media wisely in congregational life.', 'hours' => 6, 'mode' => DeliveryMode::Online],
        ['title' => 'Digital Literacy', 'key' => 'digital-literacy', 'summary' => 'Core digital skills for church teams who create and share messages.', 'hours' => 6, 'mode' => DeliveryMode::Online],
        ['title' => 'Social Media Management', 'key' => 'social-media', 'summary' => 'Run a church social presence with consistency, care, and a clear voice.', 'hours' => 8, 'mode' => DeliveryMode::Online],
        ['title' => 'Content Creation', 'key' => 'content-production', 'summary' => 'Shape sermons, stories, and announcements into useful content.', 'hours' => 8, 'mode' => DeliveryMode::Online],
        ['title' => 'Photography', 'key' => 'content-production', 'summary' => 'Photograph church life with dignity, consent, and a clear purpose.', 'hours' => 8, 'mode' => DeliveryMode::InPerson],
        ['title' => 'Video Production', 'key' => 'content-production', 'summary' => 'Plan, shoot, and edit short films for worship and outreach.', 'hours' => 12, 'mode' => DeliveryMode::Blended],
        ['title' => 'Crisis Communication', 'key' => 'crisis-communication', 'summary' => 'Speak clearly and pastorally when a church faces a public crisis.', 'hours' => 6, 'mode' => DeliveryMode::Blended],
        ['title' => 'Public Relations', 'key' => 'audience-understanding', 'summary' => 'Build trusted relationships with communities, media, and partners.', 'hours' => 6, 'mode' => DeliveryMode::Online],
        ['title' => 'Communication Ethics', 'key' => 'communication-ethics', 'summary' => 'Consent, truthfulness, safeguarding, and the ethics of church media.', 'hours' => 6, 'mode' => DeliveryMode::Online],
        ['title' => 'AI for Church Communication', 'key' => 'ai-adoption', 'summary' => 'Use AI tools responsibly in writing, design, and congregational care.', 'hours' => 6, 'mode' => DeliveryMode::Online],
        ['title' => 'Digital Analytics', 'key' => 'analytics', 'summary' => 'Read reach, engagement, and response so communication can improve.', 'hours' => 6, 'mode' => DeliveryMode::Online],
        ['title' => 'Communication Leadership', 'key' => 'roles', 'summary' => 'Lead a church communication team with clarity, formation, and care.', 'hours' => 10, 'mode' => DeliveryMode::Blended],
    ];

    public function run(): void
    {
        $trainer = Trainer::query()->updateOrCreate(
            ['email' => 'faculty@comic.me2foundation.org'],
            [
                'name' => 'CoMiC Faculty',
                'bio' => 'Trainers for the CoMiC Learning Centre.',
                'specialty' => 'Church communication',
                'is_active' => true,
            ],
        );

        foreach (self::COURSES as $index => $definition) {
            $category = CourseCategory::query()->updateOrCreate(
                ['slug' => Str::slug($definition['title'])],
                [
                    'name' => $definition['title'],
                    'assessment_category_key' => $definition['key'],
                    'comic_category_id' => ComicCategory::query()->where('slug', $definition['key'])->value('id'),
                    'description' => $definition['summary'],
                ],
            );

            $tag = CourseTag::query()->updateOrCreate(
                ['slug' => Str::slug($definition['title'])],
                [
                    'name' => $definition['title'],
                    'assessment_category_key' => $definition['key'],
                ],
            );

            $course = Course::query()->updateOrCreate(
                ['slug' => Str::slug($definition['title'])],
                [
                    'category_id' => $category->id,
                    'title' => $definition['title'],
                    'summary' => $definition['summary'],
                    'description' => $definition['summary'].' Participants work through a video lesson, a PDF reader, and a short quiz. Completion requires every required lesson and a passing quiz score.',
                    'programme_label' => 'CoMiC Learning Centre',
                    'status' => CourseStatus::Published,
                    'delivery_mode' => $definition['mode'],
                    'duration_hours' => $definition['hours'],
                    'lessons_required_percent' => 100,
                    'require_quiz_pass' => true,
                    'quiz_pass_score' => 70,
                    'require_assignments' => false,
                    'require_attendance' => $definition['mode'] !== DeliveryMode::Online,
                    'attendance_required_percent' => $definition['mode'] !== DeliveryMode::Online ? 75 : null,
                    'framework_level' => self::LEVELS[$definition['key']] ?? null,
                    'published_at' => now(),
                    'archived_at' => null,
                ],
            );

            $course->tags()->sync([$tag->id]);
            $course->trainers()->syncWithoutDetaching([$trainer->id => ['role' => 'lead']]);

            $lesson = Lesson::query()->updateOrCreate(
                ['course_id' => $course->id, 'slug' => 'introduction'],
                [
                    'title' => 'Introduction',
                    'position' => 1,
                    'type' => LessonType::Video,
                    'video_url' => null,
                    'body' => self::VIDEO_PLACEHOLDER."\n\n".'Welcome to '.$definition['title'].'. Work through the notes, then complete the knowledge check.',
                    'duration_minutes' => 20,
                    'is_required' => true,
                ],
            );

            $path = 'learning/resources/'.$course->slug.'.pdf';
            Storage::disk('local')->put($path, Pdf::loadHTML(
                '<h1>'.e($definition['title']).'</h1><p>'.e($definition['summary']).'</p><p>CoMiC Learning Centre · ME2 Foundation</p>'
            )->output());

            LearningResource::query()->updateOrCreate(
                ['course_id' => $course->id, 'title' => 'Course notes'],
                [
                    'lesson_id' => $lesson->id,
                    'kind' => ResourceKind::Pdf,
                    'disk' => 'local',
                    'path' => $path,
                    'mime_type' => 'application/pdf',
                    'position' => $index + 1,
                ],
            );

            $quiz = Quiz::query()->updateOrCreate(
                ['course_id' => $course->id, 'title' => 'Knowledge check'],
                ['pass_score' => 70, 'is_required' => true, 'lesson_id' => $lesson->id],
            );

            QuizQuestion::query()->updateOrCreate(
                ['quiz_id' => $quiz->id, 'position' => 1],
                [
                    'prompt' => 'This course belongs to which programme?',
                    'options' => ['CoMiC Learning Centre', 'A different programme'],
                    'correct_index' => 0,
                ],
            );
        }
    }
}
