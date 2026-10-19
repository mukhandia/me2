<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\AcademicMonitoringEntry;
use App\Models\AcademicScore;
use App\Models\AuditLog;
use App\Models\Child;
use App\Models\ChildPhoto;
use App\Models\ChildUpdate;
use App\Models\Church;
use App\Models\Communication;
use App\Models\CounsellingRecord;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\EducationSupport;
use App\Models\EntrepreneurshipParticipant;
use App\Models\HealthSupportRecord;
use App\Models\MeIndicator;
use App\Models\NewsPost;
use App\Models\PartnerOrganization;
use App\Models\Programme;
use App\Models\SchoolEnrollment;
use App\Models\SchoolFeeSupport;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\WelfareSupportRecord;
use App\Services\Education\TermlyEvaluationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@me2foundation.org'],
            [
                'name' => 'ME2 Admin',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'email_verified_at' => now(),
            ],
        );

        $caseWorker = User::query()->updateOrCreate(
            ['email' => 'caseworker@me2foundation.org'],
            [
                'name' => 'Nora Case Worker',
                'password' => Hash::make('password'),
                'role' => UserRole::CaseWorker,
                'email_verified_at' => now(),
            ],
        );

        $sponsor = User::query()->updateOrCreate(
            ['email' => 'grace@me2foundation.org'],
            [
                'name' => 'Grace Mwangi',
                'password' => Hash::make('password'),
                'role' => UserRole::Sponsor,
                'email_verified_at' => now(),
            ],
        );

        $secondSponsor = User::query()->updateOrCreate(
            ['email' => 'james@me2foundation.org'],
            [
                'name' => 'James Otieno',
                'password' => Hash::make('password'),
                'role' => UserRole::Sponsor,
                'email_verified_at' => now(),
            ],
        );

        $donor = User::query()->updateOrCreate(
            ['email' => 'donor@me2foundation.org'],
            [
                'name' => 'Aisha Hassan',
                'password' => Hash::make('password'),
                'role' => UserRole::Donor,
                'email_verified_at' => now(),
            ],
        );

        $beneficiaryUser = User::query()->updateOrCreate(
            ['email' => 'beneficiary@me2foundation.org'],
            [
                'name' => 'Amina Njeri',
                'password' => Hash::make('password'),
                'role' => UserRole::Beneficiary,
                'email_verified_at' => now(),
            ],
        );

        $applicantUser = User::query()->updateOrCreate(
            ['email' => 'applicant@me2foundation.org'],
            [
                'name' => 'Faith Wanjiku',
                'password' => Hash::make('password'),
                'role' => UserRole::Beneficiary,
                'email_verified_at' => now(),
            ],
        );

        $youthUser = User::query()->updateOrCreate(
            ['email' => 'youth@me2foundation.org'],
            [
                'name' => 'Daniel Kiprop',
                'password' => Hash::make('password'),
                'role' => UserRole::YouthParticipant,
                'email_verified_at' => now(),
            ],
        );

        $churchUser = User::query()->updateOrCreate(
            ['email' => 'church@me2foundation.org'],
            [
                'name' => 'Grace Chapel Contact',
                'password' => Hash::make('password'),
                'role' => UserRole::Church,
                'email_verified_at' => now(),
            ],
        );

        $partnerUser = User::query()->updateOrCreate(
            ['email' => 'partner@me2foundation.org'],
            [
                'name' => 'Horizon Partners Contact',
                'password' => Hash::make('password'),
                'role' => UserRole::PartnerOrganization,
                'email_verified_at' => now(),
            ],
        );

        Sponsor::query()->updateOrCreate(
            ['user_id' => $sponsor->id],
            [
                'organization' => null,
                'phone' => '+254711000001',
                'country' => 'Kenya',
                'preferred_contact' => 'email',
                'max_active_sponsorships' => 1,
                'preferred_location' => 'Nairobi',
                'preferred_programme' => 'Education',
            ],
        );

        Sponsor::query()->updateOrCreate(
            ['user_id' => $secondSponsor->id],
            [
                'organization' => 'Otieno Family Trust',
                'phone' => '+254711000002',
                'country' => 'Kenya',
                'preferred_contact' => 'phone',
                'max_active_sponsorships' => 2,
                'preferred_location' => 'Nakuru',
                'preferred_programme' => 'Education',
            ],
        );

        Donor::query()->updateOrCreate(
            ['user_id' => $donor->id],
            [
                'organization' => 'Hassan Giving Circle',
                'phone' => '+254711000010',
                'country' => 'Kenya',
                'giving_focus' => 'Education fund',
            ],
        );

        Church::query()->updateOrCreate(
            ['user_id' => $churchUser->id],
            [
                'name' => 'Grace Chapel Nairobi',
                'denomination' => 'Interdenominational',
                'country' => 'Kenya',
                'county' => 'Nairobi',
                'region' => 'Nairobi Metro',
                'town' => 'Nairobi',
                'location' => 'Kilimani, Nairobi',
                'website' => 'https://example.com/grace-chapel',
                'email' => 'church@me2foundation.org',
                'contact_person' => 'Grace Chapel Contact',
                'phone' => '+254711000020',
                'congregations_count' => 1,
                'membership_approx' => 450,
                'senior_pastor' => 'Rev. Jane Mwangi',
                'senior_pastor_contact' => '+254711000021',
                'communication_lead' => 'Peter Otieno',
                'communication_lead_contact' => '+254711000022',
                'communication_team_size' => 4,
                'communication_channels' => [
                    'website' => true,
                    'facebook' => true,
                    'instagram' => true,
                    'youtube' => false,
                    'tiktok' => false,
                    'whatsapp' => true,
                    'livestream' => true,
                    'podcast' => false,
                    'newsletter' => false,
                    'communication_policy' => false,
                    'communication_strategy' => false,
                    'communication_team' => true,
                    'content_calendar' => false,
                ],
                'status' => 'active',
                'registered_at' => now(),
            ],
        );

        PartnerOrganization::query()->updateOrCreate(
            ['user_id' => $partnerUser->id],
            [
                'name' => 'Horizon Community Partners',
                'sector' => 'Education',
                'country' => 'Kenya',
                'contact_person' => 'Horizon Partners Contact',
                'status' => 'active',
            ],
        );

        EntrepreneurshipParticipant::query()->updateOrCreate(
            ['user_id' => $youthUser->id],
            [
                'business_name' => 'Kiprop Agro Tools',
                'sector' => 'Agriculture',
                'cohort' => '2026-A',
                'stage' => 'training',
                'location' => 'Nakuru',
                'progress_percent' => 42,
            ],
        );

        foreach ([
            ['Education', 72],
            ['Entrepreneurship', 54],
            ['Church Communication', 61],
            ['Community Initiatives', 38],
        ] as [$name, $progress]) {
            Programme::query()->updateOrCreate(
                ['name' => $name],
                ['progress_percent' => $progress],
            );
        }

        $matchedChild = Child::query()->updateOrCreate(
            ['first_name' => 'Amina', 'last_name' => 'Njeri'],
            [
                'user_id' => $beneficiaryUser->id,
                'programme' => 'Education',
                'school' => 'Hope Primary School',
                'grade' => 'Grade 6',
                'attendance_percent' => 94,
                'health_percent' => 80,
                'mentorship_percent' => 65,
                'photo_path' => 'images/sponsorship.jpg',
                'bio' => 'Amina loves reading and dreams of becoming a teacher. She thrives with mentorship and steady school support.',
                'public_story' => 'Amina loves reading and dreams of becoming a teacher. She thrives with mentorship and steady school support.',
                'guardian_name' => 'Mary Njeri',
                'location' => 'Nairobi',
                'community_name' => 'Eastlands',
                'status' => 'matched',
                'public_slug' => 'amina-njeri',
                'photo_consent' => true,
                'is_featured' => true,
                'approved_at' => now()->subMonths(14),
                'scouted_at' => now()->subMonths(16),
                'assessed_at' => now()->subMonths(15),
                'profiled_at' => now()->subMonths(15),
                'reviewed_at' => now()->subMonths(14),
            ],
        );

        Child::query()->updateOrCreate(
            ['first_name' => 'Brian', 'last_name' => 'Kamau'],
            [
                'programme' => 'Education',
                'school' => 'Bright Future Academy',
                'grade' => 'Grade 4',
                'attendance_percent' => 88,
                'health_percent' => 70,
                'mentorship_percent' => 40,
                'photo_path' => 'images/sponsorship.jpg',
                'bio' => 'Brian enjoys football and science clubs. He is awaiting a sponsor match.',
                'public_story' => 'Brian loves science club and dreams of becoming an engineer. He is ready for a caring sponsor.',
                'guardian_name' => 'Jane Kamau',
                'location' => 'Nakuru',
                'community_name' => 'Kaptembwa',
                'status' => 'approved',
                'public_slug' => 'brian-kamau',
                'is_featured' => true,
                'photo_consent' => false,
                'approved_at' => now()->subDays(3),
                'scouted_at' => now()->subWeeks(5),
                'assessed_at' => now()->subWeeks(4),
                'profiled_at' => now()->subWeeks(3),
                'reviewed_at' => now()->subWeeks(2),
            ],
        );

        Child::query()->updateOrCreate(
            ['first_name' => 'Faith', 'last_name' => 'Wanjiku'],
            [
                'programme' => 'Education',
                'school' => 'Community Learning Hub',
                'grade' => 'Grade 5',
                'attendance_percent' => 91,
                'health_percent' => 75,
                'mentorship_percent' => 55,
                'photo_path' => 'images/sponsorship.jpg',
                'bio' => 'Faith is in intake review for education support.',
                'guardian_name' => 'Anne Wanjiku',
                'location' => 'Nairobi',
                'community_name' => 'Kibera',
                'status' => 'in_review',
                'scouted_at' => now()->subWeeks(3),
                'assessed_at' => now()->subWeeks(2),
                'profiled_at' => now()->subWeek(),
                'reviewed_at' => now()->subDays(2),
                'photo_consent' => false,
                'is_featured' => false,
            ],
        );

        Child::query()->updateOrCreate(
            ['first_name' => 'Leah', 'last_name' => 'Otieno'],
            [
                'programme' => 'Education',
                'school' => 'Lakeview Primary',
                'grade' => 'Grade 3',
                'attendance_percent' => 85,
                'health_percent' => 78,
                'mentorship_percent' => 35,
                'photo_path' => 'images/sponsorship.jpg',
                'bio' => 'Leah was recently scouted through community outreach.',
                'community_name' => 'Kisumu Central',
                'location' => 'Kisumu',
                'status' => 'scouted',
                'scout_notes' => 'Identified during school outreach with local church partners.',
                'scouted_at' => now()->subDays(4),
                'photo_consent' => false,
                'is_featured' => false,
            ],
        );

        Sponsorship::query()->updateOrCreate(
            ['user_id' => $sponsor->id, 'child_id' => $matchedChild->id],
            [
                'started_at' => now()->subMonths(14)->toDateString(),
                'status' => 'active',
                'activated_at' => now()->subMonths(14),
                'agreement_version' => 'seed-demo',
                'agreement_accepted_at' => now()->subMonths(14),
            ],
        );

        foreach ([
            ['T1', 62],
            ['T2', 68],
            ['T3', 74],
            ['T4', 71],
            ['T5', 80],
            ['T6', 86],
        ] as [$term, $score]) {
            AcademicScore::query()->updateOrCreate(
                ['child_id' => $matchedChild->id, 'term_label' => $term],
                ['score' => $score],
            );
        }

        Communication::query()->where('user_id', $sponsor->id)->delete();
        Communication::query()->insert([
            [
                'child_id' => $matchedChild->id,
                'user_id' => $sponsor->id,
                'type' => 'letter',
                'summary' => 'Thank-you letter from Amina about school books',
                'status' => 'delivered',
                'is_read' => true,
                'occurred_at' => now()->subDays(18),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'child_id' => $matchedChild->id,
                'user_id' => $sponsor->id,
                'type' => 'report',
                'summary' => 'Term 6 academic report uploaded by programme officer',
                'status' => 'archived',
                'is_read' => true,
                'occurred_at' => now()->subDays(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'child_id' => $matchedChild->id,
                'user_id' => $sponsor->id,
                'type' => 'photo',
                'summary' => 'New classroom photo from mentoring day',
                'status' => 'new',
                'is_read' => false,
                'occurred_at' => now()->subDays(2),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        foreach ([
            ['Monthly sponsorship', 5500, 1],
            ['Education fund', 12000, 2],
            ['General Foundation Fund', 3000, 3],
            ['Monthly sponsorship', 5500, 4],
            ['Monthly sponsorship', 5500, 5],
            ['Education fund', 8000, 6],
            ['Monthly sponsorship', 5500, 7],
            ['General Foundation Fund', 4500, 8],
        ] as [$fund, $amount, $month]) {
            Donation::query()->updateOrCreate(
                ['receipt_number' => 'ME2-SEED-'.$month.strtoupper(substr(md5((string) $month), 0, 4))],
                [
                    'user_id' => $sponsor->id,
                    'amount' => $amount,
                    'currency' => 'KES',
                    'fund' => $fund,
                    'donated_at' => now()->startOfYear()->addMonths($month - 1)->addDays(5),
                    'notes' => 'Seeded demo gift',
                    'status' => 'completed',
                    'frequency' => 'one-time',
                    'payment_driver' => 'fake',
                    'paid_at' => now()->startOfYear()->addMonths($month - 1)->addDays(5),
                ],
            );
        }

        Donation::query()->updateOrCreate(
            ['receipt_number' => 'ME2-SEED-SEC1'],
            [
                'user_id' => $secondSponsor->id,
                'amount' => 7000,
                'currency' => 'KES',
                'fund' => 'General Foundation Fund',
                'donated_at' => now()->subDays(12),
                'notes' => 'One-time gift',
                'status' => 'completed',
                'frequency' => 'one-time',
                'payment_driver' => 'fake',
                'paid_at' => now()->subDays(12),
            ],
        );

        EducationSupport::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1'],
            [
                'recorded_by' => $admin->id,
                'school_name' => 'Hope Primary School',
                'grade_level' => 'Grade 6',
                'enrollment_status' => 'enrolled',
                'enrollment_date' => now()->subMonths(8)->toDateString(),
                'placement_notes' => 'Continued placement under Education Pillar.',
                'school_fees_amount' => 18500,
                'school_fees_status' => 'paid',
                'welfare_status' => 'stable',
                'health_status' => 'good',
                'counselling_status' => 'on_track',
                'academic_monitoring_percent' => 88,
                'support_notes' => 'Seeded education support for Amina.',
            ],
        );

        $support = EducationSupport::query()
            ->where('child_id', $matchedChild->id)
            ->where('term_label', '2026-T1')
            ->first();

        SchoolEnrollment::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1'],
            [
                'recorded_by' => $admin->id,
                'school_name' => 'Hope Primary School',
                'grade_level' => 'Grade 6',
                'status' => 'enrolled',
                'enrollment_date' => now()->subMonths(8)->toDateString(),
                'placement_notes' => 'Continued placement under Education Pillar.',
            ],
        );

        SchoolFeeSupport::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1'],
            [
                'recorded_by' => $admin->id,
                'amount' => 18500,
                'currency' => 'KES',
                'status' => 'paid',
                'paid_at' => now()->subMonths(1),
                'notes' => 'Term 1 school fees covered.',
            ],
        );

        WelfareSupportRecord::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1', 'category' => 'psychosocial'],
            [
                'recorded_by' => $admin->id,
                'recorded_on' => now()->subWeeks(3)->toDateString(),
                'status' => 'stable',
                'notes' => 'Home visit confirmed stable welfare conditions.',
            ],
        );

        HealthSupportRecord::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1', 'category' => 'checkup'],
            [
                'recorded_by' => $admin->id,
                'recorded_on' => now()->subWeeks(4)->toDateString(),
                'status' => 'good',
                'notes' => 'Routine health checkup completed.',
            ],
        );

        CounsellingRecord::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1', 'session_date' => now()->subWeeks(2)->toDateString()],
            [
                'recorded_by' => $admin->id,
                'counsellor' => 'Grace Wanjiku',
                'status' => 'on_track',
                'notes' => 'Confidence and classroom engagement improving.',
                'follow_up' => 'Check-in mid next term.',
                'follow_up_date' => now()->addMonths(2)->toDateString(),
            ],
        );

        AcademicMonitoringEntry::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'term_label' => '2026-T1', 'subject' => 'Overall'],
            [
                'recorded_by' => $admin->id,
                'attendance_percent' => 92,
                'score' => 86,
                'monitoring_percent' => 88,
                'notes' => 'Strong term performance across core subjects.',
                'recorded_on' => now()->subWeek()->toDateString(),
            ],
        );

        app(TermlyEvaluationService::class)->createOrUpdate(
            $matchedChild,
            [
                'term_label' => '2026-T1',
                'education_support_id' => $support?->id,
                'academic_score' => 86,
                'attendance_percent' => 92,
                'welfare_summary' => 'psychosocial: stable: Home visit confirmed stable welfare conditions.',
                'health_summary' => 'checkup: good: Routine health checkup completed.',
                'counselling_summary' => 'Grace Wanjiku: on_track: Confidence and classroom engagement improving.',
                'summary' => 'Amina continues strong academic progress with stable welfare and paid school fees.',
                'recommendations' => 'Maintain fee support and mid-term counselling check-in.',
            ],
            $admin,
        );

        $seedPhotoPath = 'child-photos/'.$matchedChild->id.'/seed-classroom.jpg';
        $placeholder = public_path('images/sponsorship.jpg');
        if (is_file($placeholder)) {
            Storage::disk('private')->put($seedPhotoPath, file_get_contents($placeholder));
        } else {
            Storage::disk('private')->put($seedPhotoPath, 'seed-placeholder');
        }

        $seedPhoto = ChildPhoto::query()->firstOrCreate(
            ['child_id' => $matchedChild->id, 'path' => $seedPhotoPath],
            [
                'uploaded_by' => $admin->id,
                'disk' => 'private',
                'original_name' => 'classroom-day.jpg',
                'mime_type' => 'image/jpeg',
                'size' => Storage::disk('private')->size($seedPhotoPath),
                'caption' => 'Mentoring day in class',
                'taken_on' => now()->subDays(12)->toDateString(),
                'visible_to_sponsors' => true,
            ],
        );

        ChildUpdate::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'title' => 'Term 1 classroom highlight'],
            [
                'author_id' => $admin->id,
                'child_photo_id' => $seedPhoto->id,
                'body' => "Amina participated eagerly in reading circle this month. Attendance remains strong and she is settling well with her mentor.",
                'published_at' => now()->subDays(5),
            ],
        );

        ChildUpdate::query()->updateOrCreate(
            ['child_id' => $matchedChild->id, 'title' => 'Welfare check-in shared'],
            [
                'author_id' => $admin->id,
                'child_photo_id' => null,
                'body' => 'A home visit confirmed stable welfare support. School fees for the term are paid and counselling remains on track.',
                'published_at' => now()->subDays(2),
            ],
        );

        Volunteer::query()->updateOrCreate(
            ['email' => 'volunteer1@me2foundation.org'],
            [
                'name' => 'Mercy Achieng',
                'phone' => '+254700000001',
                'area_of_interest' => 'Mentorship',
                'status' => 'engaged',
                'applied_at' => now()->subDays(40),
            ],
        );

        Volunteer::query()->updateOrCreate(
            ['email' => 'volunteer2@me2foundation.org'],
            [
                'name' => 'Peter Njoroge',
                'phone' => '+254700000002',
                'area_of_interest' => 'Church Communication',
                'status' => 'pending',
                'applied_at' => now()->subDays(7),
            ],
        );

        NewsPost::query()->updateOrCreate(
            ['title' => 'New mentorship cohort begins'],
            [
                'body' => 'ME2 Foundation welcomed a new cohort of mentors supporting learners across Nairobi this term.',
                'status' => 'published',
                'author_id' => $admin->id,
                'published_at' => now()->subDays(5),
            ],
        );

        foreach ([
            ['EDU-ATT', 'Learner attendance rate', 'Education', '%', 70, 95, 88],
            ['ENT-GRAD', 'Entrepreneurship cohort completion', 'Entrepreneurship', '%', 40, 80, 54],
            ['CHU-ENG', 'Church communication engagements', 'Church Communication', 'count', 10, 40, 27],
        ] as [$code, $name, $pillar, $unit, $baseline, $target, $current]) {
            MeIndicator::query()->updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'pillar' => $pillar,
                    'unit' => $unit,
                    'baseline_value' => $baseline,
                    'target_value' => $target,
                    'current_value' => $current,
                    'frequency' => 'quarterly',
                    'status' => 'active',
                    'description' => "Seeded M&E indicator for {$pillar}.",
                ],
            );
        }

        AuditLog::query()->firstOrCreate(
            [
                'user_id' => $admin->id,
                'action' => 'Seeded portal demo data',
                'result' => 'success',
            ],
            [
                'actor_name' => $admin->name,
            ],
        );
    }
}
