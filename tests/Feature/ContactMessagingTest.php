<?php

use App\Models\ContactMessage;
use App\Models\User;
use App\Notifications\ContactMessageReceivedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('guests can submit the contact form and store a message', function () {
    Notification::fake();

    $admin = User::factory()->admin()->create();

    $this->post(route('contact.store'), [
        'name' => 'Jane Wanjiku',
        'email' => 'jane@example.com',
        'interest' => 'Sponsor a Child',
        'message' => 'I would like to learn more about sponsorship.',
    ])
        ->assertRedirect(route('contact'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('contact_messages', [
        'name' => 'Jane Wanjiku',
        'email' => 'jane@example.com',
        'interest' => 'Sponsor a Child',
        'status' => ContactMessage::STATUS_NEW,
    ]);

    Notification::assertSentTo($admin, ContactMessageReceivedNotification::class);
});

test('admins can view contact messages in the messages table api', function () {
    $admin = User::factory()->admin()->create();
    $message = ContactMessage::factory()->create([
        'name' => 'Peter Otieno',
        'interest' => 'Volunteer',
    ]);

    $this->actingAs($admin)
        ->getJson(route('portal.admin.api.resources.index', 'messages'))
        ->assertOk()
        ->assertJsonPath('meta.total', 1)
        ->assertJsonFragment(['name' => 'Peter Otieno']);

    $this->actingAs($admin)
        ->get(route('portal.admin.tables.show', 'messages'))
        ->assertOk()
        ->assertSee('Messages');

    $this->actingAs($admin)
        ->putJson(route('portal.admin.api.resources.update', ['resource' => 'messages', 'id' => $message->id]), [
            'name' => $message->name,
            'email' => $message->email,
            'interest' => $message->interest,
            'message' => $message->message,
            'status' => ContactMessage::STATUS_READ,
            'replied_at' => now()->format('Y-m-d\TH:i'),
        ])
        ->assertOk();

    expect($message->fresh()->status)->toBe(ContactMessage::STATUS_READ);
    expect($message->fresh()->isReplied())->toBeTrue();
});

test('guests cannot open the admin messages inbox', function () {
    $this->get(route('portal.admin.tables.show', 'messages'))
        ->assertNotFound();
});

test('contact form validates required fields', function () {
    $this->from(route('contact'))
        ->post(route('contact.store'), [])
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors(['name', 'email', 'interest', 'message']);
});

test('newsletter subscription creates a contact message', function () {
    Notification::fake();

    $this->from(route('home'))
        ->post(route('newsletter.store'), [
            'email' => 'subscriber@example.com',
        ])
        ->assertRedirect(route('home'))
        ->assertSessionHas('status');

    $this->assertDatabaseHas('contact_messages', [
        'email' => 'subscriber@example.com',
        'interest' => 'Newsletter',
        'status' => ContactMessage::STATUS_NEW,
    ]);
});

test('contact submissions are rate limited', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('contact.store'), [
            'name' => "Guest {$i}",
            'email' => "guest{$i}@example.com",
            'interest' => 'General Enquiry',
            'message' => 'Hello from a rate-limit check.',
        ])->assertRedirect(route('contact'));
    }

    $this->post(route('contact.store'), [
        'name' => 'Too Many',
        'email' => 'toomany@example.com',
        'interest' => 'General Enquiry',
        'message' => 'This should be throttled.',
    ])->assertStatus(429);
});
