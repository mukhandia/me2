<?php

use App\Communication\Permissions;
use App\Geography\Models\Hub;
use App\Models\Communication\CommunicationProject;
use App\Models\Communication\CommunicationProjectTemplate;
use App\Models\User;
use Database\Seeders\CommunicationTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\CommunicationWorld;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function communicationProjectPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'Easter Campaign',
        'campaign_objective' => 'Invite the community to Easter.',
        'target_audience' => 'Congregation and neighbours',
        'key_message' => 'Christ is risen.',
        'communication_channels' => ['WhatsApp', 'Sunday service'],
        'content_plan' => 'Tease, invite, and thank people who came.',
        'responsible_team' => 'Communication team',
        'timeline_start' => '2026-03-01',
        'timeline_end' => '2026-04-12',
        'timeline_notes' => 'Close the week after Easter.',
        'budget_amount' => '1500',
        'budget_currency' => 'kes',
        'budget_notes' => 'Printing and airtime.',
        'performance_indicators_text' => "Attendance\nNew visitors",
        'results' => 'Twelve new visitors.',
        'status' => 'planning',
        'hub_id' => null,
    ], $overrides);
}

test('a church administrator can create, view, update, and delete a communication project', function () {
    [, $church] = CommunicationWorld::church();
    $manager = User::factory()->church()->create();
    CommunicationWorld::grant($manager, $church, Permissions::churchAdministrator());
    $hub = Hub::factory()->create();

    $this->actingAs($manager)
        ->post(route('communication.projects.store'), communicationProjectPayload([
            'hub_id' => $hub->id,
        ]))
        ->assertRedirect();

    $project = CommunicationProject::query()->where('name', 'Easter Campaign')->first();

    expect($project)->not->toBeNull()
        ->and($project->church_id)->toBe($church->id)
        ->and($project->hub_id)->toBe($hub->id)
        ->and($hub->linkedCommunicationProjects()->contains(fn ($linked): bool => $linked->is($project)))->toBeTrue()
        ->and($project->key_message)->toBe('Christ is risen.')
        ->and($project->communication_channels)->toBe(['WhatsApp', 'Sunday service'])
        ->and($project->performance_indicators)->toBe(['Attendance', 'New visitors'])
        ->and($project->budget_currency)->toBe('KES')
        ->and((float) $project->budget_amount)->toBe(1500.0);

    $this->actingAs($manager)
        ->get(route('communication.projects.show', $project))
        ->assertSee('Christ is risen.')
        ->assertSee('Communication team')
        ->assertSee('Twelve new visitors.');

    $this->actingAs($manager)
        ->put(route('communication.projects.update', $project), communicationProjectPayload([
            'key_message' => 'He is risen indeed.',
            'status' => 'active',
        ]))
        ->assertRedirect(route('communication.projects.show', $project));

    expect($project->fresh()->key_message)->toBe('He is risen indeed.')
        ->and($project->fresh()->status->value)->toBe('active');

    $this->actingAs($manager)
        ->delete(route('communication.projects.destroy', $project))
        ->assertRedirect(route('communication.projects.index'));

    $this->assertModelMissing($project);
});

test('project templates can start a church project', function () {
    [, $church] = CommunicationWorld::church();
    $manager = User::factory()->church()->create();
    CommunicationWorld::grant($manager, $church, Permissions::churchAdministrator());
    $this->seed(CommunicationTemplateSeeder::class);

    $template = CommunicationProjectTemplate::query()->where('slug', 'youth-week')->firstOrFail();

    $this->actingAs($manager)
        ->post(route('communication.projects.store-from-template', $template))
        ->assertRedirect();

    $project = CommunicationProject::query()->where('template_id', $template->id)->first();

    expect($project)->not->toBeNull()
        ->and($project->church_id)->toBe($church->id)
        ->and($project->name)->toBe('Youth Week')
        ->and($project->key_message)->toBe($template->key_message)
        ->and($project->campaign_objective)->toBe($template->campaign_objective);

    expect(CommunicationProjectTemplate::query()->count())->toBe(6);
});

test('creating a project requires the campaign fields', function () {
    [, $church] = CommunicationWorld::church();
    $manager = User::factory()->church()->create();
    CommunicationWorld::grant($manager, $church, Permissions::churchAdministrator());

    $this->actingAs($manager)
        ->from(route('communication.projects.create'))
        ->post(route('communication.projects.store'), [])
        ->assertRedirect(route('communication.projects.create'))
        ->assertSessionHasErrors([
            'name' => 'The name field is required.',
            'campaign_objective' => 'The campaign objective field is required.',
            'target_audience' => 'The target audience field is required.',
            'key_message' => 'The key message field is required.',
            'communication_channels' => 'The communication channels field is required.',
            'content_plan' => 'The content plan field is required.',
            'responsible_team' => 'The responsible team field is required.',
            'performance_indicators' => 'The performance indicators field is required.',
            'status' => 'The status field is required.',
        ]);

    $this->assertDatabaseCount('communication_projects', 0);
});

test('guests and donors cannot open communication projects', function () {
    [, $church] = CommunicationWorld::church();
    $manager = User::factory()->church()->create();
    CommunicationWorld::grant($manager, $church, Permissions::churchAdministrator());
    $project = CommunicationProject::factory()->create([
        'church_id' => $church->id,
        'created_by' => $manager->id,
    ]);

    $this->get(route('communication.projects.index'))->assertNotFound();

    $donor = User::factory()->donor()->create();

    $this->actingAs($donor)
        ->get(route('communication.projects.index'))
        ->assertForbidden();

    $this->actingAs($donor)
        ->get(route('communication.projects.show', $project))
        ->assertForbidden();
});

test('a church cannot view another church project', function () {
    [, $church] = CommunicationWorld::church('Grace Chapel');
    [, $otherChurch] = CommunicationWorld::church('Hope Chapel');
    $manager = User::factory()->church()->create();
    $other = User::factory()->church()->create();
    CommunicationWorld::grant($manager, $church, Permissions::churchAdministrator());
    CommunicationWorld::grant($other, $otherChurch, Permissions::churchAdministrator());

    $project = CommunicationProject::factory()->create([
        'church_id' => $church->id,
        'name' => 'Private Easter Plan',
        'created_by' => $manager->id,
    ]);

    $this->actingAs($other)
        ->get(route('communication.projects.show', $project))
        ->assertNotFound();

    $this->actingAs($other)
        ->put(route('communication.projects.update', $project), communicationProjectPayload())
        ->assertNotFound();

    $this->actingAs($manager)
        ->get(route('communication.projects.index'))
        ->assertSee('Private Easter Plan');
});

test('project titles are escaped', function () {
    [, $church] = CommunicationWorld::church();
    $manager = User::factory()->church()->create();
    CommunicationWorld::grant($manager, $church, Permissions::churchAdministrator());

    $project = CommunicationProject::factory()->create([
        'church_id' => $church->id,
        'created_by' => $manager->id,
        'name' => '<script>alert(1)</script>',
    ]);

    $this->actingAs($manager)
        ->get(route('communication.projects.show', $project))
        ->assertSee('<script>alert(1)</script>')
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('a platform administrator can manage a platform project that a church cannot see', function () {
    [, $church] = CommunicationWorld::church();
    $churchUser = User::factory()->church()->create();
    CommunicationWorld::grant($churchUser, $church, Permissions::churchAdministrator());
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('communication.projects.store'), communicationProjectPayload([
            'name' => 'Platform Christmas Note',
            'church_id' => null,
            'hub_id' => null,
        ]))
        ->assertRedirect();

    $project = CommunicationProject::query()->where('name', 'Platform Christmas Note')->firstOrFail();

    expect($project->church_id)->toBeNull();

    $this->actingAs($admin)
        ->get(route('communication.projects.show', $project))
        ->assertSee('Platform Christmas Note');

    $this->actingAs($churchUser)
        ->get(route('communication.projects.show', $project))
        ->assertNotFound();
});
