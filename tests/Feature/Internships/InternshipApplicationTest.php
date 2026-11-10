<?php

use App\Internships\EducationStatus;
use App\Internships\InternshipApplication;
use App\Internships\InternshipAvailability;
use App\Internships\InternshipTrack;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test('the comic home links to internships and guests can apply', function () {
    $this->get(route('comic.home'))
        ->assertOk()
        ->assertSee('Internship Opportunities', false)
        ->assertSee('Apply for Internship', false)
        ->assertSee(route('comic.internships.create', absolute: false), false);

    $this->get(route('comic.internships.create'))
        ->assertOk()
        ->assertSee('Internship Opportunities', false)
        ->assertSee('Internship Application Details', false)
        ->assertSee('Area of Interest', false)
        ->assertSee('Preferred Duration', false)
        ->assertSee('Availability', false)
        ->assertSee('Apply for Internship', false)
        ->assertSee('Why do you want a CoMiC internship?', false)
        ->assertSee('What skills or experience would you bring?', false)
        ->assertSee('What do you hope to learn spiritually and professionally?', false);

    foreach (InternshipTrack::cases() as $track) {
        $this->get(route('comic.internships.create'))->assertSee($track->label(), false);
    }

    $this->post(route('comic.internships.store'), [
        'full_name' => 'Amina Otieno',
        'email' => 'Amina.Intern@Example.com',
        'phone' => '+254711000000',
        'city' => 'Nairobi',
        'country' => 'Kenya',
        'education_status' => EducationStatus::Undergraduate->value,
        'institution' => 'University of Nairobi',
        'field_of_study' => 'Media Studies',
        'area_of_interest' => InternshipTrack::ChurchCommunications->value,
        'availability' => InternshipAvailability::PartTime->value,
        'preferred_start' => 'June 2026',
        'hours_per_week' => 20,
        'church_affiliation' => 'Grace Chapel Nairobi',
        'motivation' => 'I want to help churches communicate the Gospel with clarity.',
        'skills_experience' => 'I produce church livestreams and write social media posts.',
        'learning_goals' => 'I hope to grow in strategy, theology of communication, and teamwork.',
        'reference_name' => 'Pastor Jane',
        'reference_email' => 'pastor.jane@example.com',
        'reference_relationship' => 'Church pastor',
        'consent' => '1',
    ])->assertRedirect(route('comic.internships.create'));

    $application = InternshipApplication::query()->where('email', 'amina.intern@example.com')->first();

    expect($application)->not->toBeNull()
        ->and($application->full_name)->toBe('Amina Otieno')
        ->and($application->area_of_interest)->toBe(InternshipTrack::ChurchCommunications)
        ->and($application->availability)->toBe(InternshipAvailability::PartTime)
        ->and($application->education_status)->toBe(EducationStatus::Undergraduate)
        ->and($application->consent)->toBeTrue()
        ->and($application->status)->toBe('pending');
});

test('internship applications require core answers and consent', function () {
    $this->from(route('comic.internships.create'))
        ->post(route('comic.internships.store'), [])
        ->assertRedirect(route('comic.internships.create'))
        ->assertSessionHasErrors([
            'full_name',
            'email',
            'education_status',
            'area_of_interest',
            'availability',
            'motivation',
            'skills_experience',
            'learning_goals',
            'consent',
        ]);
});
