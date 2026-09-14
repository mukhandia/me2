<?php

use App\Models\Child;
use App\Models\ChildPhoto;
use App\Models\ChildUpdate;
use App\Models\CounsellingRecord;
use App\Models\HealthSupportRecord;
use App\Models\SchoolEnrollment;
use App\Models\SchoolFeeSupport;
use App\Models\Sponsorship;
use App\Models\User;
use App\Models\WelfareSupportRecord;
use App\Notifications\ChildUpdatePublishedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('private');
});

test('sponsor sees gallery updates and welfare for own child', function () {
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->create([
        'first_name' => 'Amina',
        'last_name' => 'Njeri',
        'status' => 'matched',
        'photo_consent' => true,
    ]);

    Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    $photo = ChildPhoto::factory()->create([
        'child_id' => $child->id,
        'caption' => 'Mentoring day photo',
        'visible_to_sponsors' => true,
    ]);

    ChildUpdate::factory()->create([
        'child_id' => $child->id,
        'title' => 'Classroom highlight',
        'body' => 'Amina enjoyed reading circle this week.',
        'child_photo_id' => $photo->id,
        'published_at' => now()->subDay(),
    ]);

    WelfareSupportRecord::factory()->create([
        'child_id' => $child->id,
        'category' => 'psychosocial',
        'status' => 'stable',
        'notes' => 'INTERNAL CASE DETAIL SHOULD NOT APPEAR',
    ]);

    HealthSupportRecord::factory()->create([
        'child_id' => $child->id,
        'category' => 'checkup',
        'status' => 'good',
        'notes' => 'SECRET HEALTH NOTE',
    ]);

    CounsellingRecord::factory()->create([
        'child_id' => $child->id,
        'counsellor' => 'Grace Wanjiku',
        'status' => 'on_track',
        'notes' => 'PRIVATE COUNSELLING NOTES',
    ]);

    SchoolEnrollment::factory()->create([
        'child_id' => $child->id,
        'school_name' => 'Hope Primary School',
        'status' => 'enrolled',
    ]);

    SchoolFeeSupport::factory()->create([
        'child_id' => $child->id,
        'amount' => 18500,
        'status' => 'paid',
    ]);

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.child'))
        ->assertOk()
        ->assertSee('Mentoring day photo')
        ->assertSee('Classroom highlight')
        ->assertSee('Hope Primary School')
        ->assertSee('psychosocial')
        ->assertSee('Grace Wanjiku')
        ->assertSee('18,500')
        ->assertDontSee('INTERNAL CASE DETAIL SHOULD NOT APPEAR')
        ->assertDontSee('SECRET HEALTH NOTE')
        ->assertDontSee('PRIVATE COUNSELLING NOTES');

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.updates'))
        ->assertOk()
        ->assertSee('Classroom highlight')
        ->assertSee('Amina enjoyed reading circle this week.');

    $this->actingAs($sponsor)
        ->get(route('portal.child-photos.show', $photo))
        ->assertOk();
});

test('other sponsor cannot view gallery photo or updates for unmatched child', function () {
    $owner = User::factory()->sponsor()->create();
    $other = User::factory()->sponsor()->create();
    $child = Child::factory()->create([
        'status' => 'matched',
        'photo_consent' => true,
        'first_name' => 'Private',
        'last_name' => 'Learner',
    ]);

    Sponsorship::factory()->create([
        'user_id' => $owner->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    $photo = ChildPhoto::factory()->create([
        'child_id' => $child->id,
        'caption' => 'Secret gallery photo',
        'visible_to_sponsors' => true,
    ]);

    ChildUpdate::factory()->create([
        'child_id' => $child->id,
        'title' => 'Secret progress update',
        'body' => 'Only the matched sponsor should see this.',
        'published_at' => now()->subHour(),
    ]);

    $this->actingAs($other)
        ->get(route('portal.child-photos.show', $photo))
        ->assertNotFound();

    $this->actingAs($other)
        ->get(route('portal.sponsor.updates'))
        ->assertOk()
        ->assertDontSee('Secret progress update')
        ->assertDontSee('Only the matched sponsor should see this.');

    $this->actingAs($other)
        ->get(route('portal.sponsor.child'))
        ->assertOk()
        ->assertDontSee('Secret gallery photo')
        ->assertDontSee('Private Learner');
});

test('admin can upload progress photo and publish update with notification', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->create([
        'status' => 'matched',
        'photo_consent' => true,
    ]);

    Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    $file = UploadedFile::fake()->image('progress.jpg', 640, 480);

    $this->actingAs($admin)
        ->post(route('portal.admin.education.photos.store'), [
            'child_id' => $child->id,
            'photo' => $file,
            'caption' => 'New classroom photo',
            'taken_on' => now()->toDateString(),
            'visible_to_sponsors' => '1',
        ])
        ->assertRedirect();

    $photo = ChildPhoto::query()->where('child_id', $child->id)->first();
    expect($photo)->not->toBeNull()
        ->and($photo->caption)->toBe('New classroom photo')
        ->and(Storage::disk('private')->exists($photo->path))->toBeTrue();

    $this->actingAs($admin)
        ->post(route('portal.admin.education.updates.store'), [
            'child_id' => $child->id,
            'title' => 'Fresh term update',
            'body' => 'Sharing the latest classroom photo and progress notes.',
            'child_photo_id' => $photo->id,
            'notify_sponsors' => '1',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('child_updates', [
        'child_id' => $child->id,
        'title' => 'Fresh term update',
        'child_photo_id' => $photo->id,
    ]);

    Notification::assertSentTo($sponsor, ChildUpdatePublishedNotification::class);

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.updates'))
        ->assertOk()
        ->assertSee('Fresh term update');
});

test('sponsor does not see gallery photos when photo consent is false', function () {
    $sponsor = User::factory()->sponsor()->create();
    $child = Child::factory()->create([
        'status' => 'matched',
        'photo_consent' => false,
        'first_name' => 'Consent',
        'last_name' => 'Pending',
    ]);

    Sponsorship::factory()->create([
        'user_id' => $sponsor->id,
        'child_id' => $child->id,
        'status' => 'active',
    ]);

    $photo = ChildPhoto::factory()->create([
        'child_id' => $child->id,
        'caption' => 'Hidden until consent',
        'visible_to_sponsors' => true,
    ]);

    $this->actingAs($sponsor)
        ->get(route('portal.sponsor.child'))
        ->assertOk()
        ->assertSee('Photo gallery is unavailable until guardian photo consent')
        ->assertDontSee('Hidden until consent');

    $this->actingAs($sponsor)
        ->get(route('portal.child-photos.show', $photo))
        ->assertNotFound();
});

test('guests and non-sponsors cannot open sponsor updates', function () {
    $this->get(route('portal.sponsor.updates'))->assertNotFound();

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)
        ->get(route('portal.sponsor.updates'))
        ->assertNotFound();
});
