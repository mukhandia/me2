<?php

namespace App\Entrepreneurship\Http;

use App\Entrepreneurship\Applications\ApplicationFieldCatalog;
use App\Entrepreneurship\Http\Requests\UpdateApplicationSettingsRequest;
use App\Entrepreneurship\Models\EntrepreneurshipApplicationSetting;
use App\Entrepreneurship\Support\AccessAuditor;
use App\Entrepreneurship\Support\EntrepreneurshipAdminNavigation;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EntrepreneurshipAdminSettingsController extends Controller
{
    public function edit(): View
    {
        $settings = EntrepreneurshipApplicationSetting::current();

        return view('entrepreneurship.admin.settings', [
            'user' => auth()->user(),
            'groups' => EntrepreneurshipAdminNavigation::groups('settings'),
            'settings' => $settings,
            'catalogFields' => ApplicationFieldCatalog::fields(),
            'defaultSupportOptions' => ApplicationFieldCatalog::defaultSupportTypeOptions(),
        ]);
    }

    public function update(UpdateApplicationSettingsRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $config = [
            'mandatory_fields' => array_values($validated['mandatory_fields'] ?? []),
            'support_type_options' => $this->normalizeSupportOptions($validated['support_type_options'] ?? ''),
            'amount_field_enabled' => (bool) ($validated['amount_field_enabled'] ?? false),
            'max_attachments' => (int) $validated['max_attachments'],
            'max_attachment_kb' => (int) $validated['max_attachment_kb'],
            'allowed_mimes' => $this->normalizeMimes($validated['allowed_mimes'] ?? ''),
            'privacy_notice' => $validated['privacy_notice'],
            'retention_days' => filled($validated['retention_days'] ?? null)
                ? (int) $validated['retention_days']
                : null,
            'edit_window_hours' => (int) $validated['edit_window_hours'],
        ];

        $row = EntrepreneurshipApplicationSetting::query()->latest('id')->first();

        if ($row === null) {
            $row = EntrepreneurshipApplicationSetting::query()->create(['config' => $config]);
        } else {
            $row->update(['config' => array_merge(
                ApplicationFieldCatalog::defaultSettings(),
                is_array($row->config) ? $row->config : [],
                $config,
            )]);
        }

        AccessAuditor::log($row, 'settings_updated');

        return redirect()
            ->route('portal.admin.entrepreneurship.settings')
            ->with('status', __('Application settings saved.'));
    }

    /**
     * @return list<string>
     */
    private function normalizeSupportOptions(string $raw): array
    {
        $parts = preg_split('/[\r\n,]+/', $raw) ?: [];

        $options = collect($parts)
            ->map(fn (string $option) => trim($option))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $options !== [] ? $options : ApplicationFieldCatalog::defaultSupportTypeOptions();
    }

    /**
     * @return list<string>
     */
    private function normalizeMimes(string $raw): array
    {
        $parts = preg_split('/[\r\n,\s]+/', $raw) ?: [];

        $mimes = collect($parts)
            ->map(fn (string $mime) => strtolower(trim($mime)))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $mimes !== [] ? $mimes : ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'];
    }
}
