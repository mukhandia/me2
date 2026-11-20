<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guests cannot access entrepreneurship content administration', function () {
    $this->get(route('portal.admin.entrepreneurship.content'))
        ->assertForbidden();
});

test('admins can view and update entrepreneurship content shown publicly', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('portal.admin.entrepreneurship.content'))
        ->assertOk()
        ->assertSee('Website content');

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.content.update'), [
            'blocks' => [
                'sub_copy' => 'Young founders turn local challenges into lasting enterprises.',
            ],
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.content'));

    $this->assertDatabaseHas('entrepreneurship_content_blocks', [
        'block_key' => 'sub_copy',
        'body' => 'Young founders turn local challenges into lasting enterprises.',
    ]);

    $this->get(route('pillars.entrepreneurship'))
        ->assertOk()
        ->assertSee('Young founders turn local challenges into lasting enterprises.');
});

test('admins can publish an entrepreneurship impact indicator value', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.impact.update'), [
            'indicators' => [
                'young_people_participating_in_skills_camps' => [
                    'value' => '128',
                    'is_public' => '1',
                ],
            ],
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.impact'));

    $this->assertDatabaseHas('entrepreneurship_impact_indicators', [
        'indicator_key' => 'young_people_participating_in_skills_camps',
        'value' => '128',
        'is_public' => true,
    ]);

    $this->get(route('pillars.entrepreneurship'))
        ->assertOk()
        ->assertSeeInOrder([
            'Young people participating in Skills Camps',
            '128',
        ]);
});

test('non-public entrepreneurship impact indicators are hidden publicly', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->put(route('portal.admin.entrepreneurship.impact.update'), [
            'indicators' => [
                'jobs_created' => [
                    'value' => '41',
                    'is_public' => '0',
                ],
            ],
        ])
        ->assertRedirect(route('portal.admin.entrepreneurship.impact'));

    $this->assertDatabaseHas('entrepreneurship_impact_indicators', [
        'indicator_key' => 'jobs_created',
        'value' => '41',
        'is_public' => false,
    ]);

    $this->get(route('pillars.entrepreneurship'))
        ->assertOk()
        ->assertDontSee('Jobs created')
        ->assertDontSee('>41<');
});
