<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicRole;
use App\Comic\Content\ComicCopy;
use App\Comic\Reporting\ReportLevel;
use App\Comic\Reporting\ReportSettings;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComicSettingsController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        return view('comic.settings.index', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'settings'),
            'links' => $this->moduleLinks(),
        ]);
    }

    public function roles(): View
    {
        $user = $this->authenticatedUser();
        $permissions = ComicPermission::names();

        $roles = collect(ComicRole::ordered())
            ->reject(fn (ComicRole $role) => $role === ComicRole::SuperAdministrator)
            ->map(fn (ComicRole $role) => [
                'key' => $role->value,
                'label' => $role->label(),
                'summary' => $role->summary(),
                'custom' => false,
                'granted' => $role->granted(),
            ]);

        $custom = DB::table('comic_role_profiles')
            ->where('is_custom', true)
            ->orderBy('label')
            ->get()
            ->map(function (object $profile) {
                $decoded = json_decode((string) $profile->permissions, true);

                return [
                    'key' => $profile->role_key,
                    'label' => (string) $profile->label,
                    'summary' => (string) ($profile->summary ?? ''),
                    'custom' => true,
                    'granted' => is_array($decoded) ? array_values(array_filter($decoded, is_string(...))) : [],
                ];
            });

        return view('comic.settings.roles', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'settings'),
            'permissions' => $permissions,
            'roles' => $roles->concat($custom)->all(),
        ]);
    }

    public function updateRoles(Request $request): RedirectResponse
    {
        $permissions = ComicPermission::names();
        $roles = $request->input('roles', []);

        if (! is_array($roles)) {
            $roles = [];
        }

        foreach ($roles as $key => $payload) {
            $roleKey = (string) $key;
            $builtIn = ComicRole::tryFrom($roleKey);
            $custom = DB::table('comic_role_profiles')->where('role_key', $roleKey)->where('is_custom', true)->first();

            if ($builtIn === null && $custom === null) {
                continue;
            }

            if ($builtIn === ComicRole::SuperAdministrator) {
                continue;
            }

            $selected = is_array($payload['permissions'] ?? null) ? $payload['permissions'] : [];
            $selected = array_values(array_intersect($selected, $permissions));

            DB::table('comic_role_profiles')->updateOrInsert(
                ['role_key' => $roleKey],
                [
                    'label' => $custom->label ?? $builtIn?->label(),
                    'summary' => $custom->summary ?? $builtIn?->summary(),
                    'is_custom' => $custom !== null,
                    'permissions' => json_encode($selected),
                    'updated_at' => now(),
                    'created_at' => $custom->created_at ?? now(),
                ],
            );
        }

        return redirect()->route('comic.settings.roles')->with('status', __('Role permissions saved.'));
    }

    public function storeRole(Request $request): RedirectResponse
    {
        $reserved = array_map(fn (ComicRole $role) => $role->value, ComicRole::cases());
        $data = $request->validate([
            'label' => ['required', 'string', 'max:80'],
            'summary' => ['nullable', 'string', 'max:500'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(ComicPermission::names())],
        ]);

        $key = Str::snake(Str::ascii($data['label']));
        $key = preg_replace('/[^a-z0-9_]/', '', $key) ?: '';

        if (strlen($key) < 3 || in_array($key, $reserved, true) || DB::table('comic_role_profiles')->where('role_key', $key)->exists()) {
            return back()->withErrors(['label' => __('Choose a role name that does not match an existing role.')])->withInput();
        }

        DB::table('comic_role_profiles')->insert([
            'role_key' => $key,
            'label' => $data['label'],
            'summary' => $data['summary'] ?? null,
            'is_custom' => true,
            'permissions' => json_encode(array_values($data['permissions'] ?? [])),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('comic.settings.roles')->with('status', __('Custom role added.'));
    }

    public function destroyRole(string $roleKey): RedirectResponse
    {
        $profile = DB::table('comic_role_profiles')->where('role_key', $roleKey)->where('is_custom', true)->first();
        abort_unless($profile !== null, 404);

        if (DB::table('comic_role_assignments')->where('role', $roleKey)->exists()) {
            return back()->withErrors(['role' => __('Remove assignments for this role before deleting it.')]);
        }

        DB::table('comic_role_profiles')->where('role_key', $roleKey)->delete();

        return redirect()->route('comic.settings.roles')->with('status', __('Custom role removed.'));
    }

    public function content(): View
    {
        $user = $this->authenticatedUser();

        return view('comic.settings.content', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'settings'),
            'blocks' => collect(ComicCopy::blocks())->map(fn (array $block, string $key) => [
                'key' => $key,
                'label' => $block['label'],
                'body' => ComicCopy::text($key),
            ])->values()->all(),
        ]);
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'blocks' => ['required', 'array'],
            'blocks.*' => ['nullable', 'string', 'max:5000'],
        ]);

        foreach (ComicCopy::blocks() as $key => $block) {
            if (! array_key_exists($key, $data['blocks'])) {
                continue;
            }

            $body = trim((string) $data['blocks'][$key]);

            if ($body === '' || $body === $block['default']) {
                DB::table('comic_content_blocks')->where('block_key', $key)->delete();

                continue;
            }

            DB::table('comic_content_blocks')->updateOrInsert(
                ['block_key' => $key],
                ['body' => $body, 'updated_at' => now(), 'created_at' => now()],
            );
        }

        return redirect()->route('comic.settings.content')->with('status', __('Website content saved.'));
    }

    public function reports(): View
    {
        $user = $this->authenticatedUser();
        $levels = array_map(function (ReportLevel $level) {
            $settings = ReportSettings::for($level);

            return [
                'value' => $level->value,
                'label' => $level->label(),
                'title' => $settings->title ?? '',
                'enabled' => $settings->enabled,
            ];
        }, ReportLevel::cases());

        return view('comic.settings.reports', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'settings'),
            'levels' => $levels,
        ]);
    }

    public function updateReports(Request $request): RedirectResponse
    {
        $levels = array_map(fn (ReportLevel $level) => $level->value, ReportLevel::cases());
        $request->validate([
            'reports' => ['required', 'array'],
            'reports.*.title' => ['nullable', 'string', 'max:120'],
            'reports.*.enabled' => ['nullable', 'boolean'],
        ]);
        $data = $request->input('reports', []);

        foreach ($levels as $level) {
            $payload = $data[$level] ?? [];
            $title = trim((string) ($payload['title'] ?? ''));

            DB::table('comic_report_settings')->updateOrInsert(
                ['level' => $level],
                [
                    'title' => $title !== '' ? $title : null,
                    'is_enabled' => isset($payload['enabled']),
                    'updated_at' => now(),
                    'created_at' => now(),
                ],
            );
        }

        return redirect()->route('comic.settings.reports')->with('status', __('Report settings saved.'));
    }

    /**
     * @return list<array{label: string, href: ?string, detail: string}>
     */
    private function moduleLinks(): array
    {
        return [
            [
                'label' => __('Programme stages'),
                'href' => $this->firstRoute([
                    'comic.programme-stages.index',
                    'portal.admin.comic.stages.index',
                    'portal.admin.comic.programme-stages.index',
                    'portal.admin.comic.journey.stages.index',
                ]),
                'detail' => __('Programme stages are configured in their own module.'),
            ],
            [
                'label' => __('Paid services'),
                'href' => $this->firstRoute([
                    'comic.payments.offerings.index',
                ]),
                'detail' => __('Prices, orders, and offline payments are configured with the paid services catalogue.'),
            ],
            [
                'label' => __('Notification templates'),
                'href' => $this->firstRoute([
                    'comic.notification-templates.index',
                    'portal.admin.comic.notifications.index',
                    'portal.admin.notification-templates.index',
                    'comic.notifications.templates',
                ]),
                'detail' => __('Notification templates are configured in their own module.'),
            ],
        ];
    }

    /**
     * @param  list<string>  $names
     */
    private function firstRoute(array $names): ?string
    {
        foreach ($names as $name) {
            if (Route::has($name)) {
                return route($name);
            }
        }

        return null;
    }
}
