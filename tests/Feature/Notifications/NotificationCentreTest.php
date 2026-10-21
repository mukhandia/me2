<?php

use App\Comic\Access\ComicRole;
use App\Comic\Access\ComicRoleAssignment;
use App\Models\Learning\Assignment;
use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Models\NotificationPreference;
use App\Models\NotificationTemplate;
use App\Models\User;
use App\Notifications\Channels\SmsChannel;
use App\Notifications\Comic\AssessmentReminderNotification;
use App\Notifications\Comic\ComicNoticeType;
use App\Notifications\Comic\ComicNotifier;
use App\Notifications\Comic\SystemAnnouncementNotification;
use Database\Seeders\NotificationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\Feature\Learning\LearningHttp;

uses(RefreshDatabase::class);

test('notices use email and the inbox unless the person turns a channel off', function () {
    $user = User::factory()->create();
    Notification::fake();

    app(ComicNotifier::class)->assessmentReminder($user, 'Finish the assessment', 'It is still open.');

    Notification::assertSentTo($user, AssessmentReminderNotification::class, function ($notification, array $channels) {
        return $channels === ['mail', 'database']
            && $notification->type === ComicNoticeType::AssessmentReminder;
    });

    NotificationPreference::query()->create([
        'user_id' => $user->id,
        'type' => ComicNoticeType::AssessmentReminder,
        'mail_enabled' => false,
        'database_enabled' => true,
        'sms_enabled' => true,
        'whatsapp_enabled' => true,
    ]);

    app(ComicNotifier::class)->assessmentReminder($user, 'Finish the assessment', 'It is still open.');

    Notification::assertSentTo($user, AssessmentReminderNotification::class, function ($notification, array $channels) {
        return $channels === ['database'] && ! in_array(SmsChannel::class, $channels, true);
    });
});

test('the inbox lists a notice and the settings page can silence email', function () {
    $user = User::factory()->create();

    app(ComicNotifier::class)->assessmentReminder($user, 'Finish the assessment', 'It is still open.');

    $this->actingAs($user)
        ->get(route('comic.notifications.index'))
        ->assertOk()
        ->assertSee('Finish the assessment')
        ->assertSee('It is still open.');

    $id = $user->notifications()->first()->id;

    $this->actingAs($user)
        ->post(route('comic.notifications.read', $id))
        ->assertRedirect();

    expect($user->fresh()->unreadNotifications)->toHaveCount(0);

    $payload = [];
    foreach (ComicNoticeType::cases() as $type) {
        $payload['types'][$type->value] = [
            'mail' => '0',
            'database' => '1',
        ];
    }

    $this->actingAs($user)
        ->put(route('comic.notifications.settings.update'), $payload)
        ->assertRedirect(route('comic.notifications.settings'));

    expect(NotificationPreference::resolveFor($user, ComicNoticeType::Event)->mail_enabled)->toBeFalse()
        ->and(NotificationPreference::resolveFor($user, ComicNoticeType::Event)->database_enabled)->toBeTrue()
        ->and(NotificationPreference::resolveFor($user, ComicNoticeType::Event)->sms_enabled)->toBeFalse();

    auth()->logout();

    $this->get(route('comic.notifications.index'))->assertNotFound();
});

test('guests and people without platform access cannot manage templates', function () {
    $this->get(route('comic.notifications.templates'))->assertNotFound();

    $sponsor = User::factory()->sponsor()->create();

    $this->actingAs($sponsor)
        ->get(route('comic.notifications.templates'))
        ->assertNotFound();
});

test('an administrator can edit a template and broadcast to comic members', function () {
    $this->seed(NotificationTemplateSeeder::class);

    $admin = User::factory()->admin()->create();
    $member = User::factory()->church()->create();
    ComicRoleAssignment::factory()->role(ComicRole::Participant)->create(['user_id' => $member->id]);
    $sponsor = User::factory()->sponsor()->create();

    $template = NotificationTemplate::query()->where('key', ComicNoticeType::SystemAnnouncement->value)->first();

    $this->actingAs($admin)
        ->put(route('comic.notifications.templates.update', $template), [
            'subject' => 'Hello {{name}}',
            'body' => '{{body}}',
        ])
        ->assertRedirect();

    $this->actingAs($admin)
        ->post(route('comic.notifications.announce'), [
            'title' => 'Programme note',
            'body' => 'Workshops open next week.',
            'audience' => 'comic',
        ])
        ->assertRedirect();

    expect($member->fresh()->notifications)->toHaveCount(1)
        ->and($member->notifications->first()->data['title'])->toBe('Hello '.$member->name)
        ->and($sponsor->fresh()->notifications)->toHaveCount(0);

    Notification::fake();
    app(ComicNotifier::class)->announce($member, 'Direct', 'Body');
    Notification::assertSentTo($member, SystemAnnouncementNotification::class);
});

test('course registration and a deadline each notify the participant once', function () {
    $course = Course::factory()->published()->create(['title' => 'Media Literacy']);
    $participant = LearningHttp::participant();

    $this->actingAs($participant)
        ->post(route('learning.courses.register', $course))
        ->assertRedirect();

    expect($participant->fresh()->notifications)->toHaveCount(1)
        ->and($participant->notifications->first()->data['type'])->toBe(ComicNoticeType::TrainingRegistration->value);

    $assignment = Assignment::factory()->create([
        'course_id' => $course->id,
        'title' => 'Reflection',
        'due_at' => now()->addDay(),
    ]);
    $enrollment = Enrollment::query()->where('user_id', $participant->id)->first();
    expect($enrollment)->not->toBeNull();

    $this->artisan('notifications:course-deadlines')->assertSuccessful();
    $this->artisan('notifications:course-deadlines')->assertSuccessful();

    $deadlines = $participant->fresh()->notifications->where('data.type', ComicNoticeType::CourseDeadline->value);

    expect($deadlines)->toHaveCount(1)
        ->and($assignment->title)->toBe('Reflection');
});
