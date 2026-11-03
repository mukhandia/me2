<?php

use App\Acceleration\AccelerationTechnology;
use App\Enums\Events\ProgrammeEventStatus;
use App\Enums\Events\ProgrammeEventType;
use App\Enums\Learning\CourseStatus;
use App\Geography\Models\Hub;
use App\Geography\Models\HubEvent;
use App\Impact\CaseStudy;
use App\Mentorship\Models\ExpertExpertise;
use App\Mentorship\Models\ExpertProfile;
use App\Models\Church;
use App\Models\Learning\Course;
use App\Models\Learning\Trainer;
use App\Models\NewsPost;
use App\Models\ProgrammeEvent;
use App\Models\User;
use App\Resources\Models\LibraryResource;
use App\Toolkit\Models\ToolkitItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('global search respects what a guest is allowed to see', function () {
    $open = LibraryResource::factory()->create([
        'title' => 'Open sermon guide',
        'summary' => 'A public guide',
        'is_published' => true,
        'access_mode' => 'open',
    ]);
    LibraryResource::factory()->create([
        'title' => 'Restricted crisis notes',
        'summary' => 'Private notes',
        'is_published' => true,
        'access_mode' => 'restricted',
    ]);

    Course::factory()->published()->create(['title' => 'Public literacy course', 'summary' => 'Open course']);
    Course::factory()->create(['title' => 'Draft facilitation course', 'status' => CourseStatus::Draft]);

    $churchOwner = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $churchOwner->id,
        'name' => 'Hidden Chapel Search',
        'email' => 'hidden.chapel@example.com',
        'phone' => '+254700111222',
        'town' => 'Kisumu',
        'region' => 'Nyanza',
        'status' => 'active',
    ]);

    $trainer = Trainer::factory()->create([
        'name' => 'Trainer Achieng',
        'email' => 'trainer.secret@example.com',
        'specialty' => 'Media literacy',
        'is_active' => true,
    ]);
    Trainer::factory()->create(['name' => 'Inactive Trainer', 'is_active' => false]);

    $mentorUser = User::factory()->create(['name' => 'Mentor Otieno', 'email' => 'mentor.secret@example.com']);
    $mentor = ExpertProfile::factory()->create([
        'user_id' => $mentorUser->id,
        'is_approved' => true,
        'bio' => 'Helps churches plan campaigns',
    ]);
    ExpertExpertise::query()->create([
        'expert_profile_id' => $mentor->id,
        'area' => 'communication_strategy',
        'is_primary' => true,
        'position' => 0,
    ]);
    $hiddenMentorUser = User::factory()->create(['name' => 'Unapproved Mentor']);
    ExpertProfile::factory()->create([
        'user_id' => $hiddenMentorUser->id,
        'is_approved' => false,
        'bio' => 'Not yet active',
    ]);

    $hub = Hub::factory()->create(['name' => 'Search Hub']);
    HubEvent::query()->create([
        'hub_id' => $hub->id,
        'title' => 'Regional workshop day',
        'starts_at' => now()->addWeek(),
        'location' => 'Nairobi',
    ]);

    ToolkitItem::factory()->create([
        'name' => 'Campaign checklist tool',
        'description' => 'A public toolkit checklist',
        'is_active' => true,
    ]);
    ToolkitItem::factory()->create([
        'name' => 'Retired toolkit tool',
        'is_active' => false,
    ]);

    NewsPost::factory()->create([
        'title' => 'Published church article',
        'body' => 'A published story',
        'status' => 'published',
        'published_at' => now(),
    ]);
    NewsPost::factory()->create([
        'title' => 'Draft news article',
        'status' => 'draft',
    ]);

    CaseStudy::factory()->published()->create([
        'title' => 'Consented impact story',
        'results' => 'The church kept a content calendar.',
    ]);
    CaseStudy::factory()->create([
        'title' => 'Unconsented impact story',
        'is_published' => true,
        'consent_granted' => false,
    ]);

    AccelerationTechnology::factory()->create([
        'name' => 'WhatsApp guidance note',
        'summary' => 'How to run announcement groups',
        'is_published' => true,
    ]);

    $this->get(route('search', ['q' => 'guide']))
        ->assertOk()
        ->assertSee('Open sermon guide', false)
        ->assertDontSee('Restricted crisis notes');

    $this->get(route('search', ['q' => 'course']))
        ->assertOk()
        ->assertSee('Public literacy course', false)
        ->assertDontSee('Draft facilitation course');

    $this->get(route('search', ['q' => 'Hidden Chapel']))
        ->assertOk()
        ->assertDontSee('Hidden Chapel Search')
        ->assertDontSee('hidden.chapel@example.com')
        ->assertDontSee('+254700111222');

    $this->get(route('search', ['q' => 'Achieng']))
        ->assertOk()
        ->assertSee('Trainer Achieng', false)
        ->assertSee('Media literacy', false)
        ->assertDontSee('trainer.secret@example.com')
        ->assertDontSee('Inactive Trainer');

    $this->get(route('search', ['q' => 'Otieno']))
        ->assertOk()
        ->assertSee('Mentor Otieno', false)
        ->assertDontSee('mentor.secret@example.com')
        ->assertDontSee('Unapproved Mentor');

    ProgrammeEvent::query()->create([
        'type' => ProgrammeEventType::Workshop,
        'title' => 'Published calendar workshop',
        'slug' => 'published-calendar-workshop',
        'starts_at' => now()->addDays(3),
        'status' => ProgrammeEventStatus::Published,
        'location' => 'Mombasa',
    ]);
    ProgrammeEvent::query()->create([
        'type' => ProgrammeEventType::Webinar,
        'title' => 'Draft calendar webinar',
        'slug' => 'draft-calendar-webinar',
        'starts_at' => now()->addDays(4),
        'status' => ProgrammeEventStatus::Draft,
    ]);

    $this->get(route('search', ['q' => 'workshop']))
        ->assertOk()
        ->assertSee('Regional workshop day', false)
        ->assertSee('Published calendar workshop', false)
        ->assertDontSee('Draft calendar webinar');

    $this->get(route('search', ['q' => 'checklist']))
        ->assertOk()
        ->assertSee('Campaign checklist tool', false)
        ->assertDontSee('Retired toolkit tool');

    $this->get(route('search', ['q' => 'article']))
        ->assertOk()
        ->assertSee('Published church article', false)
        ->assertDontSee('Draft news article');

    $this->get(route('search', ['q' => 'impact']))
        ->assertOk()
        ->assertSee('Consented impact story', false)
        ->assertDontSee('Unconsented impact story');

    $this->get(route('search', ['q' => 'WhatsApp', 'type' => 'all']))
        ->assertOk()
        ->assertDontSee('WhatsApp guidance note');

    $this->get(route('home'))->assertOk()->assertSee(route('search', absolute: false), false);

    expect($open->title)->toBe('Open sermon guide')
        ->and($trainer->email)->toBe('trainer.secret@example.com');
});

test('signed-in church viewers can search churches in scope without contact details', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->church()->create();
    Church::query()->create([
        'user_id' => $owner->id,
        'name' => 'Visible Chapel Search',
        'email' => 'visible.chapel@example.com',
        'phone' => '+254700333444',
        'town' => 'Nakuru',
        'region' => 'Rift Valley',
        'status' => 'active',
    ]);

    $this->actingAs($admin)
        ->get(route('search', ['q' => 'Visible Chapel', 'type' => 'churches']))
        ->assertOk()
        ->assertSee('Visible Chapel Search', false)
        ->assertSee('Nakuru', false)
        ->assertDontSee('visible.chapel@example.com')
        ->assertDontSee('+254700333444');
});
