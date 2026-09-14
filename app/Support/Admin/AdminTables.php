<?php

namespace App\Support\Admin;

use App\Enums\ChildStatus;
use App\Enums\UserRole;
use App\Models\AcademicScore;
use App\Models\AuditLog;
use App\Models\Child;
use App\Models\Church;
use App\Models\Communication;
use App\Models\ContactMessage;
use App\Models\Document;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\EntrepreneurshipParticipant;
use App\Models\MeIndicator;
use App\Models\NewsPost;
use App\Models\PartnerOrganization;
use App\Models\Programme;
use App\Models\SafeguardingRecord;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Models\User;
use App\Models\Volunteer;
use App\Rules\EligibleProfileUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use InvalidArgumentException;

final class AdminTables
{
    /**
     * @return array<string, AdminTableDefinition>
     */
    public static function all(): array
    {
        static $tables = null;

        return $tables ??= [
            'users' => self::users(),
            'children' => self::children(),
            'sponsors' => self::sponsors(),
            'donors' => self::donors(),
            'churches' => self::churches(),
            'partners' => self::partners(),
            'youth' => self::youth(),
            'sponsorships' => self::sponsorships(),
            'donations' => self::donations(),
            'volunteers' => self::volunteers(),
            'programmes' => self::programmes(),
            'news' => self::news(),
            'messages' => self::messages(),
            'communications' => self::communications(),
            'academic-scores' => self::academicScores(),
            'me-indicators' => self::meIndicators(),
            'safeguarding' => self::safeguarding(),
            'documents' => self::documents(),
            'audit-logs' => self::auditLogs(),
        ];
    }

    public static function get(string $key): AdminTableDefinition
    {
        $tables = self::all();

        if (! isset($tables[$key])) {
            throw new InvalidArgumentException("Unknown admin table [{$key}].");
        }

        return $tables[$key];
    }

    public static function has(string $key): bool
    {
        return isset(self::all()[$key]);
    }

    /**
     * @return list<array{label: string, items: list<array{label: string, icon: string, href: string, active?: bool}>}>
     */
    public static function navGroups(string $active): array
    {
        $groups = [];

        foreach (self::all() as $table) {
            $groups[$table->navGroup][] = [
                'label' => $table->label,
                'icon' => $table->icon,
                'href' => route('portal.admin.tables.show', $table->key),
                'active' => $active === $table->key,
            ];
        }

        $nav = [
            [
                'label' => 'Overview',
                'items' => [
                    [
                        'label' => 'Dashboard',
                        'icon' => 'home',
                        'href' => route('portal.admin'),
                        'active' => $active === 'dashboard',
                    ],
                    [
                        'label' => 'Intake',
                        'icon' => 'clipboard-list',
                        'href' => route('portal.admin.intake'),
                        'active' => $active === 'intake',
                    ],
                    [
                        'label' => 'Matching',
                        'icon' => 'users',
                        'href' => route('portal.admin.matching'),
                        'active' => $active === 'matching',
                    ],
                    [
                        'label' => 'Education support',
                        'icon' => 'graduation-cap',
                        'href' => route('portal.admin.education'),
                        'active' => $active === 'education',
                    ],
                    [
                        'label' => 'Reports',
                        'icon' => 'file-text',
                        'href' => route('portal.admin.reports'),
                        'active' => $active === 'reports',
                    ],
                ],
            ],
        ];

        foreach ($groups as $label => $items) {
            $nav[] = ['label' => $label, 'items' => $items];
        }

        return $nav;
    }

    private static function users(): AdminTableDefinition
    {
        $roles = collect(UserRole::ordered())
            ->map(fn (UserRole $role) => ['value' => $role->value, 'label' => $role->label()])
            ->all();

        return new AdminTableDefinition(
            key: 'users',
            label: 'Users',
            model: User::class,
            navGroup: 'People',
            icon: 'users',
            searchable: ['name', 'email', 'role'],
            sortable: ['id', 'name', 'email', 'role', 'created_at'],
            defaultSort: 'name',
            defaultDirection: 'asc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'email', 'label' => 'Email', 'sortable' => true],
                ['key' => 'role_label', 'label' => 'Role', 'sortable' => false],
                ['key' => 'created_at', 'label' => 'Created', 'sortable' => true],
            ],
            fields: [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'required' => true, 'createOnly' => true],
                ['name' => 'password', 'label' => 'New password (optional)', 'type' => 'password', 'required' => false, 'updateOnly' => true],
                ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'required' => true, 'options' => $roles],
            ],
            storeRules: [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', Password::defaults()],
                'role' => ['required', Rule::enum(UserRole::class)],
            ],
            updateRules: [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['nullable', 'string', Password::defaults()],
                'role' => ['required', Rule::enum(UserRole::class)],
            ],
            hidden: ['password', 'remember_token'],
            map: function (User $user): array {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role?->value,
                    'role_label' => $user->role?->label(),
                    'created_at' => optional($user->created_at)?->toDateTimeString(),
                ];
            },
            prepare: function (array $data, string $action): array {
                if ($action === 'update' && blank($data['password'] ?? null)) {
                    unset($data['password']);
                }

                return $data;
            },
            singular: 'User',
        );
    }

    private static function children(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'children',
            label: 'Children',
            model: Child::class,
            navGroup: 'Programmes',
            icon: 'users-round',
            searchable: ['first_name', 'last_name', 'programme', 'school', 'grade', 'status', 'location'],
            sortable: ['id', 'first_name', 'last_name', 'programme', 'status', 'created_at'],
            defaultSort: 'last_name',
            defaultDirection: 'asc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'full_name', 'label' => 'Name', 'sortable' => false],
                ['key' => 'programme', 'label' => 'Programme', 'sortable' => true],
                ['key' => 'school', 'label' => 'School', 'sortable' => false],
                ['key' => 'sponsor_name', 'label' => 'Sponsor', 'sortable' => false],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            fields: [
                ['name' => 'user_id', 'label' => 'Linked beneficiary user', 'type' => 'relation', 'required' => false, 'relation' => 'users', 'relationParams' => ['role' => UserRole::Beneficiary->value, 'unassigned' => 'children'], 'selectedLabelKey' => 'user_label'],
                ['name' => 'first_name', 'label' => 'First name', 'type' => 'text', 'required' => true],
                ['name' => 'last_name', 'label' => 'Last name', 'type' => 'text', 'required' => true],
                ['name' => 'programme', 'label' => 'Programme', 'type' => 'text', 'required' => true],
                ['name' => 'school', 'label' => 'School', 'type' => 'text'],
                ['name' => 'grade', 'label' => 'Grade', 'type' => 'text'],
                ['name' => 'guardian_name', 'label' => 'Guardian', 'type' => 'text'],
                ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
                ['name' => 'is_featured', 'label' => 'Featured (1/0)', 'type' => 'number'],
                ['name' => 'photo_consent', 'label' => 'Photo consent (1/0)', 'type' => 'number'],
                ['name' => 'public_slug', 'label' => 'Public slug', 'type' => 'text'],
                ['name' => 'attendance_percent', 'label' => 'Attendance %', 'type' => 'number'],
                ['name' => 'health_percent', 'label' => 'Health %', 'type' => 'number'],
                ['name' => 'mentorship_percent', 'label' => 'Mentorship %', 'type' => 'number'],
                ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea'],
                ['name' => 'public_story', 'label' => 'Public story', 'type' => 'textarea'],
            ],
            storeRules: [
                'user_id' => ['nullable', 'integer', 'unique:children,user_id', new EligibleProfileUser([UserRole::Beneficiary], 'children')],
                'first_name' => ['required', 'string', 'max:100'],
                'last_name' => ['required', 'string', 'max:100'],
                'programme' => ['required', 'string', 'max:120'],
                'school' => ['nullable', 'string', 'max:160'],
                'grade' => ['nullable', 'string', 'max:40'],
                'guardian_name' => ['nullable', 'string', 'max:120'],
                'location' => ['nullable', 'string', 'max:120'],
                'attendance_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
                'health_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
                'mentorship_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
                'bio' => ['nullable', 'string', 'max:2000'],
                'public_story' => ['nullable', 'string', 'max:2000'],
                'is_featured' => ['nullable', 'boolean'],
                'photo_consent' => ['nullable', 'boolean'],
                'public_slug' => ['nullable', 'string', 'max:160'],
            ],
            updateRules: [],
            with: ['sponsorship.sponsor', 'user'],
            map: function (Child $child): array {
                return [
                    'id' => $child->id,
                    'user_id' => $child->user_id,
                    'user_label' => $child->user ? AdminRelationOptions::formatUserLabel($child->user) : null,
                    'first_name' => $child->first_name,
                    'last_name' => $child->last_name,
                    'full_name' => $child->full_name,
                    'programme' => $child->programme,
                    'school' => $child->school,
                    'grade' => $child->grade,
                    'guardian_name' => $child->guardian_name,
                    'location' => $child->location,
                    'status' => $child->status,
                    'attendance_percent' => $child->attendance_percent,
                    'health_percent' => $child->health_percent,
                    'mentorship_percent' => $child->mentorship_percent,
                    'bio' => $child->bio,
                    'public_story' => $child->public_story,
                    'is_featured' => $child->is_featured ? 1 : 0,
                    'photo_consent' => $child->photo_consent ? 1 : 0,
                    'public_slug' => $child->public_slug,
                    'sponsor_name' => $child->sponsorship?->sponsor?->name ?? '—',
                ];
            },
            prepare: function (array $data, string $action): array {
                $data['attendance_percent'] = (int) ($data['attendance_percent'] ?? 0);
                $data['health_percent'] = (int) ($data['health_percent'] ?? 0);
                $data['mentorship_percent'] = (int) ($data['mentorship_percent'] ?? 0);
                if (array_key_exists('user_id', $data) && blank($data['user_id'])) {
                    $data['user_id'] = null;
                }

                // Status is managed exclusively via the Intake desk / matching workflow.
                unset($data['status']);

                if ($action === 'store') {
                    $data['photo_path'] = $data['photo_path'] ?? 'images/sponsorship.jpg';
                    $data['status'] = ChildStatus::Scouted->value;
                    $data['scouted_at'] = now();
                }

                return $data;
            },
            singular: 'Child',
        );
    }

    private static function sponsors(): AdminTableDefinition
    {
        return self::profileTable(
            key: 'sponsors',
            label: 'Sponsors',
            model: Sponsor::class,
            icon: 'users',
            role: UserRole::Sponsor,
            profileKey: 'sponsors',
            uniqueTable: 'sponsors',
            searchable: ['organization', 'phone', 'country', 'preferred_contact', 'notes'],
            fields: [
                self::userRelationField('Linked user', UserRole::Sponsor, 'sponsors'),
                ['name' => 'organization', 'label' => 'Organization', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['name' => 'country', 'label' => 'Country', 'type' => 'text'],
                ['name' => 'preferred_contact', 'label' => 'Preferred contact', 'type' => 'text'],
                ['name' => 'max_active_sponsorships', 'label' => 'Max active sponsorships', 'type' => 'number'],
                ['name' => 'preferred_location', 'label' => 'Preferred location', 'type' => 'text'],
                ['name' => 'preferred_programme', 'label' => 'Preferred programme', 'type' => 'text'],
                ['name' => 'preferred_grade', 'label' => 'Preferred grade', 'type' => 'text'],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
            ],
            extraColumns: [
                ['key' => 'organization', 'label' => 'Organization', 'sortable' => true],
                ['key' => 'phone', 'label' => 'Phone', 'sortable' => false],
                ['key' => 'country', 'label' => 'Country', 'sortable' => true],
                ['key' => 'max_active_sponsorships', 'label' => 'Capacity', 'sortable' => true],
            ],
            storeRules: [
                'organization' => ['nullable', 'string', 'max:160'],
                'phone' => ['nullable', 'string', 'max:40'],
                'country' => ['nullable', 'string', 'max:80'],
                'preferred_contact' => ['nullable', 'string', 'max:80'],
                'max_active_sponsorships' => ['nullable', 'integer', 'min:1', 'max:50'],
                'preferred_location' => ['nullable', 'string', 'max:120'],
                'preferred_programme' => ['nullable', 'string', 'max:120'],
                'preferred_grade' => ['nullable', 'string', 'max:40'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ],
        );
    }

    private static function donors(): AdminTableDefinition
    {
        return self::profileTable(
            key: 'donors',
            label: 'Donors',
            model: Donor::class,
            icon: 'coins',
            role: UserRole::Donor,
            profileKey: 'donors',
            uniqueTable: 'donors',
            searchable: ['organization', 'phone', 'country', 'giving_focus', 'notes'],
            fields: [
                self::userRelationField('Linked donor user', UserRole::Donor, 'donors'),
                ['name' => 'organization', 'label' => 'Organization', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['name' => 'country', 'label' => 'Country', 'type' => 'text'],
                ['name' => 'giving_focus', 'label' => 'Giving focus', 'type' => 'text'],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
            ],
            extraColumns: [
                ['key' => 'organization', 'label' => 'Organization', 'sortable' => true],
                ['key' => 'giving_focus', 'label' => 'Focus', 'sortable' => true],
                ['key' => 'country', 'label' => 'Country', 'sortable' => true],
            ],
            storeRules: [
                'organization' => ['nullable', 'string', 'max:160'],
                'phone' => ['nullable', 'string', 'max:40'],
                'country' => ['nullable', 'string', 'max:80'],
                'giving_focus' => ['nullable', 'string', 'max:120'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ],
        );
    }

    private static function churches(): AdminTableDefinition
    {
        return self::profileTable(
            key: 'churches',
            label: 'Churches',
            model: Church::class,
            icon: 'home',
            role: UserRole::Church,
            profileKey: 'churches',
            uniqueTable: 'churches',
            searchable: ['name', 'denomination', 'location', 'contact_person', 'phone', 'status'],
            fields: [
                self::userRelationField('Linked user', UserRole::Church, 'churches'),
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'denomination', 'label' => 'Denomination', 'type' => 'text'],
                ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
                ['name' => 'contact_person', 'label' => 'Contact person', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'inactive', 'label' => 'Inactive'],
                ]],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
            ],
            extraColumns: [
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'location', 'label' => 'Location', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            storeRules: [
                'name' => ['required', 'string', 'max:160'],
                'denomination' => ['nullable', 'string', 'max:120'],
                'location' => ['nullable', 'string', 'max:160'],
                'contact_person' => ['nullable', 'string', 'max:120'],
                'phone' => ['nullable', 'string', 'max:40'],
                'status' => ['required', Rule::in(['active', 'inactive'])],
                'notes' => ['nullable', 'string', 'max:2000'],
            ],
            defaultSort: 'name',
        );
    }

    private static function partners(): AdminTableDefinition
    {
        return self::profileTable(
            key: 'partners',
            label: 'Partners',
            model: PartnerOrganization::class,
            icon: 'users',
            role: UserRole::PartnerOrganization,
            profileKey: 'partners',
            uniqueTable: 'partner_organizations',
            searchable: ['name', 'sector', 'country', 'contact_person', 'phone', 'status'],
            fields: [
                self::userRelationField('Linked user', UserRole::PartnerOrganization, 'partners'),
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'sector', 'label' => 'Sector', 'type' => 'text'],
                ['name' => 'country', 'label' => 'Country', 'type' => 'text'],
                ['name' => 'contact_person', 'label' => 'Contact person', 'type' => 'text'],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['name' => 'website', 'label' => 'Website', 'type' => 'text'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'inactive', 'label' => 'Inactive'],
                ]],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
            ],
            extraColumns: [
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'sector', 'label' => 'Sector', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            storeRules: [
                'name' => ['required', 'string', 'max:160'],
                'sector' => ['nullable', 'string', 'max:120'],
                'country' => ['nullable', 'string', 'max:80'],
                'contact_person' => ['nullable', 'string', 'max:120'],
                'phone' => ['nullable', 'string', 'max:40'],
                'website' => ['nullable', 'string', 'max:255'],
                'status' => ['required', Rule::in(['active', 'inactive'])],
                'notes' => ['nullable', 'string', 'max:2000'],
            ],
            defaultSort: 'name',
        );
    }

    private static function youth(): AdminTableDefinition
    {
        return self::profileTable(
            key: 'youth',
            label: 'Youth',
            model: EntrepreneurshipParticipant::class,
            icon: 'users-round',
            role: UserRole::YouthParticipant,
            profileKey: 'youth',
            uniqueTable: 'entrepreneurship_participants',
            searchable: ['business_name', 'sector', 'cohort', 'stage', 'location'],
            fields: [
                self::userRelationField('Linked user', UserRole::YouthParticipant, 'youth'),
                ['name' => 'business_name', 'label' => 'Business name', 'type' => 'text'],
                ['name' => 'sector', 'label' => 'Sector', 'type' => 'text'],
                ['name' => 'cohort', 'label' => 'Cohort', 'type' => 'text'],
                ['name' => 'stage', 'label' => 'Stage', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'enrolled', 'label' => 'Enrolled'],
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'graduated', 'label' => 'Graduated'],
                ]],
                ['name' => 'location', 'label' => 'Location', 'type' => 'text'],
                ['name' => 'progress_percent', 'label' => 'Progress %', 'type' => 'number'],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
            ],
            extraColumns: [
                ['key' => 'business_name', 'label' => 'Business', 'sortable' => true],
                ['key' => 'cohort', 'label' => 'Cohort', 'sortable' => true],
                ['key' => 'stage', 'label' => 'Stage', 'sortable' => true],
                ['key' => 'progress_percent', 'label' => 'Progress', 'sortable' => true],
            ],
            storeRules: [
                'business_name' => ['nullable', 'string', 'max:160'],
                'sector' => ['nullable', 'string', 'max:120'],
                'cohort' => ['nullable', 'string', 'max:80'],
                'stage' => ['required', Rule::in(['enrolled', 'active', 'graduated'])],
                'location' => ['nullable', 'string', 'max:120'],
                'progress_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ],
            defaultSort: 'business_name',
            singular: 'Youth participant',
        );
    }

    /**
     * @param  list<string>  $searchable
     * @param  list<array{name: string, label: string, type?: string, required?: bool, options?: list<array{value: string, label: string}>, relation?: string, relationParams?: array<string, scalar|null>, selectedLabelKey?: string}>  $fields
     * @param  list<array{key: string, label: string, sortable?: bool}>  $extraColumns
     * @param  array<string, array<int, mixed>>  $storeRules
     */
    private static function profileTable(
        string $key,
        string $label,
        string $model,
        string $icon,
        UserRole $role,
        string $profileKey,
        string $uniqueTable,
        array $searchable,
        array $fields,
        array $extraColumns,
        array $storeRules,
        string $defaultSort = 'id',
        string $singular = '',
    ): AdminTableDefinition {
        $userRules = [
            'required',
            'integer',
            new EligibleProfileUser([$role], $profileKey),
            "unique:{$uniqueTable},user_id",
        ];

        return new AdminTableDefinition(
            key: $key,
            label: $label,
            model: $model,
            navGroup: 'People',
            icon: $icon,
            searchable: $searchable,
            sortable: array_values(array_unique(array_merge(['id', 'created_at'], array_column($extraColumns, 'key')))),
            defaultSort: $defaultSort,
            defaultDirection: 'asc',
            columns: array_merge(
                [
                    ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                    ['key' => 'user_name', 'label' => 'User', 'sortable' => false],
                ],
                $extraColumns,
            ),
            fields: $fields,
            storeRules: array_merge(['user_id' => $userRules], $storeRules),
            updateRules: array_merge(['user_id' => $userRules], $storeRules),
            with: ['user'],
            map: function ($record) use ($fields): array {
                $row = [
                    'id' => $record->id,
                    'user_id' => $record->user_id,
                    'user_name' => $record->user?->name ?? '—',
                    'user_label' => $record->user ? AdminRelationOptions::formatUserLabel($record->user) : null,
                ];

                foreach ($fields as $field) {
                    if ($field['name'] === 'user_id') {
                        continue;
                    }
                    $row[$field['name']] = $record->{$field['name']};
                }

                return $row;
            },
            singular: $singular,
        );
    }

    /**
     * @param  array<string, scalar|null>  $extraParams
     * @return array{name: string, label: string, type: string, required: bool, relation: string, relationParams: array<string, scalar|null>, selectedLabelKey: string}
     */
    private static function userRelationField(
        string $label,
        UserRole|array $roles,
        ?string $unassigned = null,
        bool $required = true,
        array $extraParams = [],
    ): array {
        $roleParam = is_array($roles)
            ? collect($roles)->map(fn (UserRole $role) => $role->value)->implode(',')
            : $roles->value;

        $params = array_filter([
            'role' => $roleParam,
            'unassigned' => $unassigned,
            ...$extraParams,
        ], fn ($value) => $value !== null && $value !== '');

        return [
            'name' => 'user_id',
            'label' => $label,
            'type' => 'relation',
            'required' => $required,
            'relation' => 'users',
            'relationParams' => $params,
            'selectedLabelKey' => 'user_label',
        ];
    }

    /**
     * @return array{name: string, label: string, type: string, required: bool, relation: string, relationParams: array<string, scalar|null>, selectedLabelKey: string}
     */
    private static function childRelationField(string $label = 'Child', bool $required = true): array
    {
        return [
            'name' => 'child_id',
            'label' => $label,
            'type' => 'relation',
            'required' => $required,
            'relation' => 'children',
            'relationParams' => [],
            'selectedLabelKey' => 'child_label',
        ];
    }

    private static function sponsorships(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'sponsorships',
            label: 'Sponsorships',
            model: Sponsorship::class,
            navGroup: 'Giving',
            icon: 'users',
            searchable: ['status'],
            sortable: ['id', 'started_at', 'status', 'created_at'],
            defaultSort: 'started_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'sponsor_name', 'label' => 'Sponsor', 'sortable' => false],
                ['key' => 'child_name', 'label' => 'Child', 'sortable' => false],
                ['key' => 'started_at', 'label' => 'Started', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            fields: [
                self::userRelationField('Sponsor', UserRole::Sponsor),
                self::childRelationField(),
                ['name' => 'started_at', 'label' => 'Started at', 'type' => 'date'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'completed', 'label' => 'Completed'],
                    ['value' => 'cancelled', 'label' => 'Cancelled'],
                ]],
            ],
            storeRules: [
                'user_id' => ['required', 'integer', new EligibleProfileUser([UserRole::Sponsor])],
                'child_id' => ['required', 'integer', 'exists:children,id'],
                'started_at' => ['nullable', 'date'],
                'status' => ['required', Rule::in(['pending', 'active', 'completed', 'cancelled'])],
            ],
            updateRules: [
                'user_id' => ['required', 'integer', new EligibleProfileUser([UserRole::Sponsor])],
                'child_id' => ['required', 'integer', 'exists:children,id'],
                'started_at' => ['nullable', 'date'],
                'status' => ['required', Rule::in(['pending', 'active', 'completed', 'cancelled'])],
            ],
            with: ['sponsor', 'child'],
            map: function (Sponsorship $sponsorship): array {
                return [
                    'id' => $sponsorship->id,
                    'user_id' => $sponsorship->user_id,
                    'child_id' => $sponsorship->child_id,
                    'user_label' => $sponsorship->sponsor ? AdminRelationOptions::formatUserLabel($sponsorship->sponsor) : null,
                    'child_label' => $sponsorship->child?->full_name,
                    'sponsor_name' => $sponsorship->sponsor?->name ?? '—',
                    'child_name' => $sponsorship->child?->full_name ?? '—',
                    'started_at' => optional($sponsorship->started_at)?->toDateString(),
                    'status' => $sponsorship->status,
                ];
            },
            prepare: function (array $data, string $action = 'store'): array {
                $data['started_at'] = $data['started_at'] ?? now()->toDateString();

                return $data;
            },
            singular: 'Sponsorship',
        );
    }

    private static function donations(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'donations',
            label: 'Donations',
            model: Donation::class,
            navGroup: 'Giving',
            icon: 'coins',
            searchable: ['fund', 'currency', 'notes'],
            sortable: ['id', 'amount', 'donated_at', 'created_at'],
            defaultSort: 'donated_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'donor_name', 'label' => 'Donor', 'sortable' => false],
                ['key' => 'amount', 'label' => 'Amount', 'sortable' => true],
                ['key' => 'fund', 'label' => 'Fund', 'sortable' => false],
                ['key' => 'donated_at', 'label' => 'Date', 'sortable' => true],
            ],
            fields: [
                self::userRelationField('Giver', [UserRole::Donor, UserRole::Sponsor]),
                ['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'required' => true],
                ['name' => 'currency', 'label' => 'Currency', 'type' => 'text', 'placeholder' => 'KES'],
                ['name' => 'fund', 'label' => 'Fund', 'type' => 'text', 'required' => true],
                ['name' => 'donated_at', 'label' => 'Donated at', 'type' => 'datetime-local'],
                ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
            ],
            storeRules: [
                'user_id' => ['required', 'integer', new EligibleProfileUser([UserRole::Donor, UserRole::Sponsor])],
                'amount' => ['required', 'numeric', 'min:1'],
                'currency' => ['nullable', 'string', 'size:3'],
                'fund' => ['required', 'string', 'max:120'],
                'donated_at' => ['nullable', 'date'],
                'notes' => ['nullable', 'string', 'max:500'],
            ],
            updateRules: [],
            with: ['donor'],
            map: function (Donation $donation): array {
                return [
                    'id' => $donation->id,
                    'user_id' => $donation->user_id,
                    'user_label' => $donation->donor ? AdminRelationOptions::formatUserLabel($donation->donor) : null,
                    'donor_name' => $donation->donor?->name ?? '—',
                    'amount' => $donation->amount,
                    'currency' => $donation->currency,
                    'fund' => $donation->fund,
                    'donated_at' => optional($donation->donated_at)?->format('Y-m-d\TH:i'),
                    'notes' => $donation->notes,
                ];
            },
            prepare: function (array $data, string $action = 'store'): array {
                $data['currency'] = $data['currency'] ?? 'KES';
                $data['donated_at'] = $data['donated_at'] ?? now();

                return $data;
            },
            singular: 'Donation',
        );
    }

    private static function volunteers(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'volunteers',
            label: 'Volunteers',
            model: Volunteer::class,
            navGroup: 'Programmes',
            icon: 'clipboard-list',
            searchable: ['name', 'email', 'phone', 'area_of_interest', 'status'],
            sortable: ['id', 'name', 'status', 'applied_at', 'created_at'],
            defaultSort: 'applied_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'email', 'label' => 'Email', 'sortable' => false],
                ['key' => 'area_of_interest', 'label' => 'Interest', 'sortable' => false],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            fields: [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['name' => 'area_of_interest', 'label' => 'Area of interest', 'type' => 'text'],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'pending', 'label' => 'Pending'],
                    ['value' => 'engaged', 'label' => 'Engaged'],
                    ['value' => 'alumni', 'label' => 'Alumni'],
                ]],
                ['name' => 'applied_at', 'label' => 'Applied at', 'type' => 'datetime-local'],
            ],
            storeRules: [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['nullable', 'string', 'max:40'],
                'area_of_interest' => ['nullable', 'string', 'max:120'],
                'status' => ['required', Rule::in(['pending', 'engaged', 'alumni'])],
                'applied_at' => ['nullable', 'date'],
            ],
            updateRules: [],
            prepare: function (array $data, string $action = 'store'): array {
                $data['applied_at'] = $data['applied_at'] ?? now();

                return $data;
            },
            singular: 'Volunteer',
        );
    }

    private static function programmes(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'programmes',
            label: 'Programmes',
            model: Programme::class,
            navGroup: 'Programmes',
            icon: 'file-text',
            searchable: ['name'],
            sortable: ['id', 'name', 'progress_percent', 'created_at'],
            defaultSort: 'name',
            defaultDirection: 'asc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'progress_percent', 'label' => 'Progress %', 'sortable' => true],
            ],
            fields: [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'progress_percent', 'label' => 'Progress %', 'type' => 'number', 'required' => true],
            ],
            storeRules: [
                'name' => ['required', 'string', 'max:160'],
                'progress_percent' => ['required', 'integer', 'min:0', 'max:100'],
            ],
            updateRules: [],
            singular: 'Programme',
        );
    }

    private static function news(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'news',
            label: 'News',
            model: NewsPost::class,
            navGroup: 'Content',
            icon: 'file-text',
            searchable: ['title', 'body', 'status'],
            sortable: ['id', 'title', 'status', 'published_at', 'created_at'],
            defaultSort: 'created_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'title', 'label' => 'Title', 'sortable' => true],
                ['key' => 'author_name', 'label' => 'Author', 'sortable' => false],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
                ['key' => 'published_at', 'label' => 'Published', 'sortable' => true],
            ],
            fields: [
                ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'required' => true],
                ['name' => 'body', 'label' => 'Body', 'type' => 'textarea', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'draft', 'label' => 'Draft'],
                    ['value' => 'published', 'label' => 'Published'],
                ]],
                ['name' => 'published_at', 'label' => 'Published at', 'type' => 'datetime-local'],
            ],
            storeRules: [
                'title' => ['required', 'string', 'max:200'],
                'body' => ['required', 'string', 'max:20000'],
                'status' => ['required', Rule::in(['draft', 'published'])],
                'published_at' => ['nullable', 'date'],
            ],
            updateRules: [],
            with: ['author'],
            map: function (NewsPost $post): array {
                return [
                    'id' => $post->id,
                    'title' => $post->title,
                    'body' => $post->body,
                    'status' => $post->status,
                    'author_name' => $post->author?->name ?? '—',
                    'published_at' => optional($post->published_at)?->format('Y-m-d\TH:i'),
                ];
            },
            prepare: function (array $data, string $action = 'store'): array {
                $data['author_id'] = $data['author_id'] ?? Auth::id();
                if (($data['status'] ?? null) === 'published') {
                    $data['published_at'] = $data['published_at'] ?? now();
                }

                return $data;
            },
            singular: 'News post',
        );
    }

    private static function messages(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'messages',
            label: 'Messages',
            model: ContactMessage::class,
            navGroup: 'Content',
            icon: 'mail',
            searchable: ['name', 'email', 'interest', 'message', 'status'],
            sortable: ['id', 'name', 'interest', 'status', 'replied_at', 'created_at'],
            defaultSort: 'created_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'email', 'label' => 'Email', 'sortable' => false],
                ['key' => 'interest', 'label' => 'Interest', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
                ['key' => 'reply_status', 'label' => 'Reply', 'sortable' => false],
                ['key' => 'created_at', 'label' => 'Received', 'sortable' => true],
            ],
            fields: [
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['name' => 'interest', 'label' => 'Interest', 'type' => 'text'],
                ['name' => 'message', 'label' => 'Message', 'type' => 'textarea', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => ContactMessage::STATUS_NEW, 'label' => 'New'],
                    ['value' => ContactMessage::STATUS_READ, 'label' => 'Read'],
                    ['value' => ContactMessage::STATUS_ARCHIVED, 'label' => 'Archived'],
                ]],
                ['name' => 'replied_at', 'label' => 'Replied at', 'type' => 'datetime-local'],
                ['name' => 'ip_address', 'label' => 'IP address', 'type' => 'text'],
            ],
            storeRules: [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:255'],
                'interest' => ['nullable', 'string', 'max:120'],
                'message' => ['required', 'string', 'max:5000'],
                'status' => ['required', Rule::in([
                    ContactMessage::STATUS_NEW,
                    ContactMessage::STATUS_READ,
                    ContactMessage::STATUS_ARCHIVED,
                ])],
                'replied_at' => ['nullable', 'date'],
                'ip_address' => ['nullable', 'string', 'max:45'],
            ],
            updateRules: [],
            canCreate: false,
            map: function (ContactMessage $message): array {
                return [
                    'id' => $message->id,
                    'name' => $message->name,
                    'email' => $message->email,
                    'interest' => $message->interest ?? '—',
                    'message' => $message->message,
                    'status' => $message->status,
                    'reply_status' => $message->isReplied() ? 'Replied' : 'Awaiting reply',
                    'replied_at' => optional($message->replied_at)?->format('Y-m-d\TH:i'),
                    'ip_address' => $message->ip_address,
                    'created_at' => optional($message->created_at)?->format('d M Y H:i'),
                ];
            },
            singular: 'Message',
        );
    }

    private static function communications(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'communications',
            label: 'Communications',
            model: Communication::class,
            navGroup: 'Content',
            icon: 'file-text',
            searchable: ['type', 'summary', 'status'],
            sortable: ['id', 'type', 'status', 'occurred_at', 'created_at'],
            defaultSort: 'occurred_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'child_name', 'label' => 'Child', 'sortable' => false],
                ['key' => 'sponsor_name', 'label' => 'Sponsor', 'sortable' => false],
                ['key' => 'type', 'label' => 'Type', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            fields: [
                self::childRelationField(),
                self::userRelationField('Sponsor', UserRole::Sponsor),
                ['name' => 'type', 'label' => 'Type', 'type' => 'text', 'required' => true],
                ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'required' => true],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'open', 'label' => 'Open'],
                    ['value' => 'closed', 'label' => 'Closed'],
                ]],
                ['name' => 'is_read', 'label' => 'Read (1/0)', 'type' => 'number'],
                ['name' => 'occurred_at', 'label' => 'Occurred at', 'type' => 'datetime-local'],
            ],
            storeRules: [
                'child_id' => ['required', 'integer', 'exists:children,id'],
                'user_id' => ['required', 'integer', new EligibleProfileUser([UserRole::Sponsor])],
                'type' => ['required', 'string', 'max:80'],
                'summary' => ['required', 'string', 'max:2000'],
                'status' => ['required', Rule::in(['open', 'closed'])],
                'is_read' => ['nullable', 'boolean'],
                'occurred_at' => ['nullable', 'date'],
            ],
            updateRules: [],
            with: ['child', 'sponsor'],
            map: function (Communication $communication): array {
                return [
                    'id' => $communication->id,
                    'child_id' => $communication->child_id,
                    'user_id' => $communication->user_id,
                    'child_label' => $communication->child?->full_name,
                    'user_label' => $communication->sponsor ? AdminRelationOptions::formatUserLabel($communication->sponsor) : null,
                    'child_name' => $communication->child?->full_name ?? '—',
                    'sponsor_name' => $communication->sponsor?->name ?? '—',
                    'type' => $communication->type,
                    'summary' => $communication->summary,
                    'status' => $communication->status,
                    'is_read' => $communication->is_read ? 1 : 0,
                    'occurred_at' => optional($communication->occurred_at)?->format('Y-m-d\TH:i'),
                ];
            },
            prepare: function (array $data, string $action = 'store'): array {
                $data['is_read'] = (bool) ($data['is_read'] ?? false);
                $data['occurred_at'] = $data['occurred_at'] ?? now();

                return $data;
            },
            singular: 'Communication',
        );
    }

    private static function academicScores(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'academic-scores',
            label: 'Academic scores',
            model: AcademicScore::class,
            navGroup: 'Programmes',
            icon: 'clipboard-list',
            searchable: ['term_label'],
            sortable: ['id', 'term_label', 'score', 'created_at'],
            defaultSort: 'term_label',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'id', 'label' => 'ID', 'sortable' => true],
                ['key' => 'child_name', 'label' => 'Child', 'sortable' => false],
                ['key' => 'term_label', 'label' => 'Term', 'sortable' => true],
                ['key' => 'score', 'label' => 'Score', 'sortable' => true],
            ],
            fields: [
                self::childRelationField(),
                ['name' => 'term_label', 'label' => 'Term', 'type' => 'text', 'required' => true],
                ['name' => 'score', 'label' => 'Score', 'type' => 'number', 'required' => true],
            ],
            storeRules: [
                'child_id' => ['required', 'integer', 'exists:children,id'],
                'term_label' => ['required', 'string', 'max:80'],
                'score' => ['required', 'numeric', 'min:0', 'max:100'],
            ],
            updateRules: [],
            with: ['child'],
            map: function (AcademicScore $score): array {
                return [
                    'id' => $score->id,
                    'child_id' => $score->child_id,
                    'child_label' => $score->child?->full_name,
                    'child_name' => $score->child?->full_name ?? '—',
                    'term_label' => $score->term_label,
                    'score' => $score->score,
                ];
            },
            singular: 'Academic score',
        );
    }

    private static function meIndicators(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'me-indicators',
            label: 'M&E indicators',
            model: MeIndicator::class,
            navGroup: 'Monitoring',
            icon: 'clipboard-list',
            searchable: ['code', 'name', 'pillar', 'status', 'description'],
            sortable: ['id', 'code', 'name', 'pillar', 'current_value', 'status', 'created_at'],
            defaultSort: 'code',
            defaultDirection: 'asc',
            columns: [
                ['key' => 'code', 'label' => 'Code', 'sortable' => true],
                ['key' => 'name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'pillar', 'label' => 'Pillar', 'sortable' => true],
                ['key' => 'current_value', 'label' => 'Current', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            fields: [
                ['name' => 'code', 'label' => 'Code', 'type' => 'text', 'required' => true],
                ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'required' => true],
                ['name' => 'pillar', 'label' => 'Pillar', 'type' => 'text', 'required' => true],
                ['name' => 'unit', 'label' => 'Unit', 'type' => 'text'],
                ['name' => 'baseline_value', 'label' => 'Baseline', 'type' => 'number'],
                ['name' => 'target_value', 'label' => 'Target', 'type' => 'number'],
                ['name' => 'current_value', 'label' => 'Current', 'type' => 'number'],
                ['name' => 'frequency', 'label' => 'Frequency', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'monthly', 'label' => 'Monthly'],
                    ['value' => 'quarterly', 'label' => 'Quarterly'],
                    ['value' => 'annual', 'label' => 'Annual'],
                ]],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'active', 'label' => 'Active'],
                    ['value' => 'archived', 'label' => 'Archived'],
                ]],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ],
            storeRules: [
                'code' => ['required', 'string', 'max:40', 'unique:me_indicators,code'],
                'name' => ['required', 'string', 'max:160'],
                'pillar' => ['required', 'string', 'max:80'],
                'unit' => ['nullable', 'string', 'max:40'],
                'baseline_value' => ['nullable', 'numeric'],
                'target_value' => ['nullable', 'numeric'],
                'current_value' => ['nullable', 'numeric'],
                'frequency' => ['required', Rule::in(['monthly', 'quarterly', 'annual'])],
                'status' => ['required', Rule::in(['active', 'archived'])],
                'description' => ['nullable', 'string', 'max:2000'],
            ],
            updateRules: [
                'code' => ['required', 'string', 'max:40'],
                'name' => ['required', 'string', 'max:160'],
                'pillar' => ['required', 'string', 'max:80'],
                'unit' => ['nullable', 'string', 'max:40'],
                'baseline_value' => ['nullable', 'numeric'],
                'target_value' => ['nullable', 'numeric'],
                'current_value' => ['nullable', 'numeric'],
                'frequency' => ['required', Rule::in(['monthly', 'quarterly', 'annual'])],
                'status' => ['required', Rule::in(['active', 'archived'])],
                'description' => ['nullable', 'string', 'max:2000'],
            ],
            singular: 'M&E indicator',
        );
    }

    private static function safeguarding(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'safeguarding',
            label: 'Safeguarding',
            model: SafeguardingRecord::class,
            navGroup: 'Monitoring',
            icon: 'shield-check',
            searchable: ['reference_code', 'category', 'severity', 'status', 'summary'],
            sortable: ['id', 'reference_code', 'category', 'severity', 'status', 'occurred_at', 'created_at'],
            defaultSort: 'created_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'reference_code', 'label' => 'Reference', 'sortable' => true],
                ['key' => 'child_name', 'label' => 'Child', 'sortable' => false],
                ['key' => 'category', 'label' => 'Category', 'sortable' => true],
                ['key' => 'severity', 'label' => 'Severity', 'sortable' => true],
                ['key' => 'status', 'label' => 'Status', 'sortable' => true],
            ],
            fields: [
                self::childRelationField(required: false),
                ['name' => 'reference_code', 'label' => 'Reference code', 'type' => 'text', 'required' => true],
                ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'required' => true],
                ['name' => 'severity', 'label' => 'Severity', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'low', 'label' => 'Low'],
                    ['value' => 'medium', 'label' => 'Medium'],
                    ['value' => 'high', 'label' => 'High'],
                    ['value' => 'confidential', 'label' => 'Confidential'],
                ]],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'open', 'label' => 'Open'],
                    ['value' => 'investigating', 'label' => 'Investigating'],
                    ['value' => 'closed', 'label' => 'Closed'],
                ]],
                ['name' => 'occurred_at', 'label' => 'Occurred at', 'type' => 'datetime-local'],
                ['name' => 'summary', 'label' => 'Summary', 'type' => 'textarea', 'required' => true],
                ['name' => 'actions_taken', 'label' => 'Actions taken', 'type' => 'textarea'],
            ],
            storeRules: [
                'child_id' => ['nullable', 'integer', 'exists:children,id'],
                'reference_code' => ['required', 'string', 'max:40', 'unique:safeguarding_records,reference_code'],
                'category' => ['required', 'string', 'max:80'],
                'severity' => ['required', Rule::in(['low', 'medium', 'high', 'confidential'])],
                'status' => ['required', Rule::in(['open', 'investigating', 'closed'])],
                'occurred_at' => ['nullable', 'date'],
                'summary' => ['required', 'string', 'max:5000'],
                'actions_taken' => ['nullable', 'string', 'max:5000'],
            ],
            updateRules: [
                'child_id' => ['nullable', 'integer', 'exists:children,id'],
                'reference_code' => ['required', 'string', 'max:40'],
                'category' => ['required', 'string', 'max:80'],
                'severity' => ['required', Rule::in(['low', 'medium', 'high', 'confidential'])],
                'status' => ['required', Rule::in(['open', 'investigating', 'closed'])],
                'occurred_at' => ['nullable', 'date'],
                'summary' => ['required', 'string', 'max:5000'],
                'actions_taken' => ['nullable', 'string', 'max:5000'],
            ],
            with: ['child', 'reporter'],
            map: function (SafeguardingRecord $record): array {
                return [
                    'id' => $record->id,
                    'child_id' => $record->child_id,
                    'child_label' => $record->child?->full_name,
                    'reference_code' => $record->reference_code,
                    'child_name' => $record->child?->full_name ?? '—',
                    'category' => $record->category,
                    'severity' => $record->severity,
                    'status' => $record->status,
                    'occurred_at' => optional($record->occurred_at)?->format('Y-m-d\TH:i'),
                    'summary' => $record->summary,
                    'actions_taken' => $record->actions_taken,
                ];
            },
            prepare: function (array $data, string $action = 'store'): array {
                $data['reported_by'] = $data['reported_by'] ?? Auth::id();
                if (array_key_exists('child_id', $data) && blank($data['child_id'])) {
                    $data['child_id'] = null;
                }

                return $data;
            },
            singular: 'Safeguarding record',
        );
    }

    private static function documents(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'documents',
            label: 'Documents',
            model: Document::class,
            navGroup: 'Monitoring',
            icon: 'file-text',
            searchable: ['original_name', 'category', 'visibility', 'mime_type', 'description'],
            sortable: ['id', 'original_name', 'category', 'visibility', 'size', 'created_at'],
            defaultSort: 'created_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'original_name', 'label' => 'Name', 'sortable' => true],
                ['key' => 'category', 'label' => 'Category', 'sortable' => true],
                ['key' => 'visibility', 'label' => 'Visibility', 'sortable' => true],
                ['key' => 'uploader_name', 'label' => 'Uploader', 'sortable' => false],
                ['key' => 'download_url', 'label' => 'Download', 'sortable' => false],
            ],
            fields: [
                ['name' => 'original_name', 'label' => 'Original name', 'type' => 'text', 'required' => true],
                ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'required' => true],
                ['name' => 'visibility', 'label' => 'Visibility', 'type' => 'select', 'required' => true, 'options' => [
                    ['value' => 'private', 'label' => 'Private'],
                    ['value' => 'internal', 'label' => 'Internal'],
                ]],
                ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ],
            storeRules: [],
            updateRules: [
                'original_name' => ['required', 'string', 'max:255'],
                'category' => ['required', 'string', 'max:80'],
                'visibility' => ['required', Rule::in(['private', 'internal'])],
                'description' => ['nullable', 'string', 'max:2000'],
            ],
            with: ['uploader'],
            canCreate: false,
            map: function (Document $document): array {
                return [
                    'id' => $document->id,
                    'uuid' => $document->uuid,
                    'original_name' => $document->original_name,
                    'category' => $document->category,
                    'visibility' => $document->visibility,
                    'mime_type' => $document->mime_type,
                    'size' => $document->size,
                    'description' => $document->description,
                    'uploader_name' => $document->uploader?->name ?? '—',
                    'download_url' => Route::has('portal.documents.download')
                        ? route('portal.documents.download', $document)
                        : null,
                ];
            },
            singular: 'Document',
        );
    }

    private static function auditLogs(): AdminTableDefinition
    {
        return new AdminTableDefinition(
            key: 'audit-logs',
            label: 'Audit logs',
            model: AuditLog::class,
            navGroup: 'System',
            icon: 'shield-check',
            searchable: ['actor_name', 'action', 'result', 'event'],
            sortable: ['id', 'actor_name', 'action', 'result', 'created_at'],
            defaultSort: 'created_at',
            defaultDirection: 'desc',
            columns: [
                ['key' => 'created_at', 'label' => 'Timestamp', 'sortable' => true],
                ['key' => 'actor_name', 'label' => 'Actor', 'sortable' => true],
                ['key' => 'action', 'label' => 'Action', 'sortable' => false],
                ['key' => 'event', 'label' => 'Event', 'sortable' => false],
                ['key' => 'result', 'label' => 'Result', 'sortable' => true],
            ],
            fields: [],
            storeRules: [],
            updateRules: [],
            with: ['user'],
            readOnly: true,
            map: function (AuditLog $log): array {
                return [
                    'id' => $log->id,
                    'actor_name' => $log->actor_name,
                    'action' => $log->action,
                    'event' => $log->event,
                    'result' => $log->result,
                    'created_at' => optional($log->created_at)?->toDateTimeString(),
                    'ip_address' => $log->ip_address,
                ];
            },
            singular: 'Audit log',
            perPage: 25,
        );
    }
}
