<?php

use App\Models\Learning\Course;
use App\Models\Learning\Enrollment;
use App\Models\Learning\Lesson;
use App\Models\User;
use App\Services\Learning\CertificateIssuer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\Feature\Learning\LearningHttp;

uses(RefreshDatabase::class);

test('completion generates a certificate that anyone can verify', function () {
    Storage::fake('local');

    $course = Course::factory()->published()->create([
        'title' => 'Communication Ethics',
        'lessons_required_percent' => 100,
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => false,
        'programme_label' => 'CoMiC Learning Centre',
    ]);
    $lesson = Lesson::factory()->create(['course_id' => $course->id, 'is_required' => true]);
    $participant = LearningHttp::participant();

    $this->actingAs($participant)->post(route('learning.courses.register', $course));
    $enrollment = Enrollment::query()->first();

    $this->actingAs($participant)
        ->post(route('learning.lessons.complete', [$enrollment, $lesson]))
        ->assertRedirect();

    $certificate = $enrollment->fresh()->certificate;

    expect($certificate)->not->toBeNull()
        ->and($certificate->verification_code)->toHaveLength(10)
        ->and($certificate->participant_name)->toBe($participant->name)
        ->and($certificate->programme_name)->toBe('CoMiC Learning Centre')
        ->and(Storage::disk('local')->exists($certificate->pdf_path))->toBeTrue();

    $this->actingAs($participant)
        ->get(route('learning.certificates.show', $certificate))
        ->assertOk()
        ->assertSee($participant->name)
        ->assertSee($course->title)
        ->assertSee($certificate->certificate_number)
        ->assertSee($certificate->verification_code)
        ->assertSee('CoMiC / ME2 Foundation')
        ->assertSee('data:image/png;base64', false);

    $pdf = $this->actingAs($participant)
        ->get(route('learning.certificates.pdf', $certificate));

    $pdf->assertOk();
    $pdf->assertHeader('content-type', 'application/pdf');
    expect($pdf->getContent())->toStartWith('%PDF');

    $this->get(route('learning.verify'))
        ->assertOk()
        ->assertSee('Verify certificate');

    $this->post(route('learning.verify.store'), [
        'code' => $certificate->verification_code,
    ])->assertRedirect(route('learning.verify.show', ['code' => $certificate->verification_code]));

    $this->get(route('learning.verify.show', ['code' => $certificate->verification_code]))
        ->assertOk()
        ->assertSee('This certificate is valid.')
        ->assertSee($participant->name)
        ->assertSee($certificate->certificate_number)
        ->assertSee('Communication Ethics');

    $this->get(route('learning.verify.show', ['code' => $certificate->certificate_number]))
        ->assertOk()
        ->assertSee('This certificate is valid.');

    $this->get(route('learning.verify.show', ['code' => 'NOTACODE12']))
        ->assertOk()
        ->assertSee('That certificate could not be verified.');

    $stranger = User::factory()->sponsor()->create();

    $this->actingAs($stranger)
        ->get(route('learning.certificates.pdf', $certificate))
        ->assertForbidden();
});

test('certificate numbers stay unique for the same completion', function () {
    $course = Course::factory()->published()->create([
        'lessons_required_percent' => 0,
        'require_quiz_pass' => false,
        'require_assignments' => false,
        'require_attendance' => false,
    ]);
    $enrollment = Enrollment::factory()->create([
        'course_id' => $course->id,
        'user_id' => User::factory(),
    ]);

    $issuer = app(CertificateIssuer::class);
    $first = $issuer->issue($enrollment);
    $second = $issuer->issue($enrollment->fresh());

    expect($first->is($second))->toBeTrue()
        ->and($first->certificate_number)->toMatch('/^COMIC-LC-\d{4}-\d{6}$/');
});
