<?php

use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicScopeLink;
use App\Comic\Reporting\ComicReport;
use App\Comic\Reporting\ReportLevel;
use App\Geography\Models\Hub;
use App\Geography\Models\Region;
use App\Models\Church;
use App\Models\Learning\Course;
use App\Models\User;
use Database\Seeders\ComicAccessSeeder;
use Database\Seeders\GeographySeeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ZipArchive;

uses(RefreshDatabase::class);

test('comic access seeder stores the seeded nairobi and coast geography', function () {
    $this->seed(GeographySeeder::class);
    $this->seed(ComicAccessSeeder::class);

    $nairobi = Region::query()->where('name', 'Nairobi')->firstOrFail();
    $coast = Region::query()->where('name', 'Coast')->firstOrFail();
    $hub = Hub::query()->where('slug', 'nairobi-communication-learning-hub')->firstOrFail();
    $demo = Church::query()->where('name', 'CoMiC Demo Church')->firstOrFail();
    $other = Church::query()->where('name', 'Coast Fellowship')->firstOrFail();

    $demoLink = ComicScopeLink::query()->where('church_id', $demo->id)->firstOrFail();
    $otherLink = ComicScopeLink::query()->where('church_id', $other->id)->firstOrFail();

    expect($demoLink->region_id)->toBe($nairobi->id)
        ->and($demoLink->hub_id)->toBe($hub->id)
        ->and($otherLink->region_id)->toBe($coast->id)
        ->and($otherLink->hub_id)->toBeNull();
});

test('an administrator can edit role permissions content and report settings', function () {
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $participant = comicRoleUser(ComicRole::Participant);

    $this->actingAs($administrator)
        ->get(route('comic.settings'))
        ->assertOk()
        ->assertSee('CoMiC Settings')
        ->assertSee('Programme stages')
        ->assertSee('Notification templates')
        ->assertSee('Not available yet');

    $this->actingAs($participant)->get(route('comic.settings'))->assertNotFound();

    $this->actingAs($administrator)
        ->put(route('comic.settings.roles.update'), [
            'roles' => [
                ComicRole::Participant->value => [
                    'present' => '1',
                    'permissions' => [ComicPermission::RESOURCES_VIEW],
                ],
            ],
        ])
        ->assertRedirect(route('comic.settings.roles'));

    $participant->refresh();
    expect($participant->allows(ComicPermission::RESOURCES_VIEW))->toBeTrue()
        ->and($participant->allows(ComicPermission::COURSES_VIEW))->toBeFalse();

    $this->actingAs($administrator)
        ->post(route('comic.settings.roles.store'), [
            'label' => 'Story Editor',
            'summary' => 'Edits church stories.',
            'permissions' => [ComicPermission::CONTENT_DRAFT],
        ])
        ->assertRedirect(route('comic.settings.roles'));

    $editor = User::factory()->role(\App\Enums\UserRole::PartnerOrganization)->create();
    $this->actingAs($administrator)
        ->post(route('comic.roles.store'), [
            'user_id' => $editor->id,
            'role' => 'story_editor',
        ])
        ->assertRedirect(route('comic.roles.index'));

    expect($editor->fresh()->allows(ComicPermission::CONTENT_DRAFT))->toBeTrue()
        ->and($editor->fresh()->allows(ComicPermission::CONTENT_MANAGE))->toBeFalse();

    $this->actingAs($administrator)
        ->put(route('comic.settings.content.update'), [
            'blocks' => [
                'hero_identity' => 'A clearer public witness for every church.',
            ],
        ])
        ->assertRedirect(route('comic.settings.content'));

    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('A clearer public witness for every church.');

    $reports = [];
    foreach (ReportLevel::cases() as $level) {
        $reports[$level->value] = [
            'title' => $level === ReportLevel::National ? 'Kenya overview' : '',
            'enabled' => $level === ReportLevel::Programme ? null : '1',
        ];
    }

    $this->actingAs($administrator)
        ->put(route('comic.settings.reports.update'), ['reports' => $reports])
        ->assertRedirect(route('comic.settings.reports'));

    $this->actingAs($administrator)
        ->get(route('comic.reports.show', 'programme'))
        ->assertNotFound();

    $this->actingAs($administrator)
        ->get(route('comic.reports.show', 'national'))
        ->assertOk()
        ->assertSee('Kenya overview');
});

test('programme reports group learning programmes separately and excel is a real workbook', function () {
    $alpha = comicChurch('Alpha Chapel');
    $beta = comicChurch('Beta Chapel');
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);
    $learner = User::factory()->create();
    $second = User::factory()->create();

    $story = Course::factory()->create([
        'title' => 'Storytelling studio',
        'programme_label' => 'Storytelling studio',
    ]);
    $media = Course::factory()->create([
        'title' => 'Media literacy lab',
        'programme_label' => 'Media literacy lab',
    ]);

    DB::table('learning_enrollments')->insert([
        [
            'course_id' => $story->id,
            'user_id' => $learner->id,
            'church_id' => $alpha->id,
            'status' => 'registered',
            'progress_percent' => 80,
            'registered_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'course_id' => $media->id,
            'user_id' => $second->id,
            'church_id' => $beta->id,
            'status' => 'registered',
            'progress_percent' => 20,
            'registered_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $report = app(ComicReport::class)->build($administrator, ReportLevel::Programme);
    $encoded = json_encode($report);

    expect($encoded)->toContain('Storytelling studio')
        ->and($encoded)->toContain('Media literacy lab')
        ->and($encoded)->not->toContain('Alpha Chapel')
        ->and($encoded)->not->toContain('Beta Chapel');

    $rows = collect($report['rows'])->keyBy('Programme');
    expect($rows['Storytelling studio']['Enrollments'])->toBe('1')
        ->and($rows['Storytelling studio']['Average progress'])->toBe('80%')
        ->and($rows['Media literacy lab']['Average progress'])->toBe('20%')
        ->and($rows['Storytelling studio']['Enrollments'])->not->toBe($rows['Media literacy lab']['Average progress']);

    $response = $this->actingAs($administrator)->get(route('comic.reports.xlsx', 'programme'));
    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('spreadsheetml.sheet');

    $path = tempnam(sys_get_temp_dir(), 'comic-xlsx-test-');
    file_put_contents($path, $response->getContent());
    $zip = new ZipArchive;
    expect($zip->open($path))->toBeTrue();
    $sheet = $zip->getFromName('xl/worksheets/sheet1.xml');
    $zip->close();
    unlink($path);

    expect($sheet)->toContain('Storytelling studio')
        ->and($sheet)->toContain('Media literacy lab')
        ->and($sheet)->not->toContain('Alpha Chapel');
});

test('the administrator dashboard aggregates a maturity index when that table exists', function () {
    $church = comicChurch('Mature Chapel');
    $administrator = comicRoleUser(ComicRole::ComicAdministrator);

    Schema::create('comic_maturity_indices', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('church_id');
        $table->string('stage');
    });

    DB::table('comic_maturity_indices')->insert([
        'church_id' => $church->id,
        'stage' => 'Strategic',
    ]);

    $this->actingAs($administrator)
        ->get(route('comic.admin.dashboard'))
        ->assertOk()
        ->assertSee('Maturity distribution')
        ->assertSee('Strategic')
        ->assertDontSee($administrator->email);
});
