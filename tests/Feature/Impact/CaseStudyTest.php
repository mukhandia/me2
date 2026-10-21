<?php

use App\Impact\CaseStudy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

function caseStudyPayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'Hillside finds its voice',
        'church_profile' => 'A 300-member church in Nairobi with two volunteers.',
        'initial_challenge' => 'Announcements lived in one WhatsApp chat.',
        'assessment' => 'Foundation was strong. Systems were informal.',
        'intervention' => 'A content calendar and a named communication lead.',
        'implementation' => 'The team posted once a week for three months.',
        'results' => 'Sunday attendance questions dropped and the newsletter reached 180 homes.',
        'lessons_learned' => 'Consent and a single owner mattered more than new tools.',
        'testimonial' => 'We finally know who speaks for the church.',
        'before_indicators' => 'Newsletter list: 0',
        'after_indicators' => 'Newsletter list: 180',
        'consent_granted' => '1',
        'consent_holder' => 'Mercy Wanjiru',
        'consent_role' => 'Communication lead',
        'consent_notes' => 'Written consent filed with the church.',
        'is_published' => '1',
    ], $overrides);
}

test('case studies stay private until consent is recorded', function () {
    $admin = User::factory()->admin()->create();
    $hidden = CaseStudy::factory()->create(['title' => 'Hidden story', 'results' => 'Should not be public']);
    $public = CaseStudy::factory()->published()->create([
        'title' => 'Public story',
        'results' => 'A visible result',
    ]);

    $this->get(route('comic.case-studies.index'))
        ->assertOk()
        ->assertSee('Public story', false)
        ->assertDontSee('Hidden story', false);

    $this->get(route('comic.case-studies.show', $public))->assertOk()->assertSee('A visible result', false);
    $this->get(route('comic.case-studies.show', $hidden))->assertNotFound();

    $this->actingAs($admin)
        ->post(route('comic.case-studies.store'), caseStudyPayload([
            'consent_granted' => '0',
            'is_published' => '1',
            'title' => 'Published without consent',
        ]))
        ->assertSessionHasErrors('is_published');

    expect(CaseStudy::query()->where('title', 'Published without consent')->exists())->toBeFalse();

    $this->actingAs($admin)
        ->post(route('comic.case-studies.store'), caseStudyPayload())
        ->assertRedirect(route('comic.case-studies.manage'));

    $saved = CaseStudy::query()->where('title', 'Hillside finds its voice')->first();

    expect($saved)->not->toBeNull()
        ->and($saved->isPublic())->toBeTrue()
        ->and($saved->consent_holder)->toBe('Mercy Wanjiru');

    $this->get(route('comic.case-studies.show', $saved))
        ->assertOk()
        ->assertSee('Sunday attendance questions dropped', false)
        ->assertDontSee('Mercy Wanjiru');
});
