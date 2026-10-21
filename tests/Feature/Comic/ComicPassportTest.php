<?php

use App\Models\ComicAssessment;
use App\Models\ComicAssessmentScore;
use App\Models\ComicPassportShare;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the communication passport compares assessments and is shared only with the granted leader', function () {
    $church = comicChurch('Passport Chapel');
    $owner = $church->user;
    $other = comicChurch('Other Passport');
    $leader = User::factory()->caseWorker()->create(['email' => 'passport-leader@example.com']);
    $sponsor = User::factory()->sponsor()->create(['email' => 'passport-sponsor@example.com']);

    $earlier = ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $owner->id,
        'status' => 'completed',
        'overall_score' => 2,
        'completed_at' => now()->subYear(),
        'report' => [
            'strengths' => [['category' => 'Theology', 'score' => 4]],
            'gaps' => [['category' => 'Media literacy', 'score' => 2]],
            'priorities' => [['category' => 'Media literacy', 'score' => 2]],
            'next_steps' => [['title' => 'Train the welcome team']],
        ],
    ]);
    ComicAssessmentScore::query()->create([
        'comic_assessment_id' => $earlier->id,
        'subject_type' => 'level',
        'slug' => 'foundation',
        'name' => 'Foundation',
        'score' => 2,
    ]);

    ComicAssessment::query()->create([
        'church_id' => $church->id,
        'user_id' => $owner->id,
        'status' => 'completed',
        'overall_score' => 4,
        'completed_at' => now(),
        'report' => [
            'strengths' => [['category' => 'Theology', 'score' => 4.5]],
            'gaps' => [],
            'priorities' => [],
            'next_steps' => [['title' => 'Train the welcome team']],
        ],
    ]);

    $this->actingAs($owner)
        ->get(route('portal.church.passport', ['church' => $church->id]))
        ->assertOk()
        ->assertSee('Passport Chapel')
        ->assertSee('Train the welcome team')
        ->assertSee('Theology')
        ->assertSee('CoMiC Church Communication Passport')
        ->assertDontSee('Hidden Person');

    $this->actingAs($owner)
        ->get(route('portal.church.passport', ['church' => $church->id, 'months' => 12]))
        ->assertOk()
        ->assertSee('Change')
        ->assertSee('2.0');

    $this->actingAs($owner)
        ->get(route('portal.church.passport', ['church' => $church->id, 'from' => $earlier->id, 'to' => 999999]))
        ->assertOk()
        ->assertDontSee('Other Passport');

    $pdf = $this->actingAs($owner)->get(route('portal.church.passport.pdf', ['church' => $church->id, 'months' => 12]));
    $pdf->assertOk();
    expect($pdf->headers->get('content-type'))->toContain('pdf')
        ->and(substr($pdf->getContent(), 0, 4))->toBe('%PDF');

    $this->actingAs($owner)
        ->get(route('portal.church.passport.print', ['church' => $church->id]))
        ->assertOk()
        ->assertSee('Passport Chapel');

    $this->actingAs($other->user)
        ->get(route('portal.church.passport', ['church' => $church->id]))
        ->assertNotFound();

    $this->actingAs($owner)
        ->post(route('portal.church.passport.shares.store'), ['email' => 'missing@example.com'])
        ->assertSessionHasErrors('email');

    $this->actingAs($owner)
        ->post(route('portal.church.passport.shares.store'), ['email' => $leader->email])
        ->assertRedirect();

    $token = ComicPassportShare::query()->where('church_id', $church->id)->first()->token;
    $shareUrl = route('portal.comic.passport.share.show', $token);

    auth()->logout();
    $this->get($shareUrl)->assertNotFound();
    $this->actingAs($leader)->get($shareUrl)->assertOk()->assertSee('Passport Chapel');
    $this->actingAs($other->user)->get($shareUrl)->assertForbidden();
    $this->actingAs($sponsor)->get($shareUrl)->assertForbidden();

    $share = ComicPassportShare::query()->where('church_id', $church->id)->first();
    $share->update(['expires_at' => now()->subMinute()]);
    $this->actingAs($leader)->get($shareUrl)->assertNotFound();
});
