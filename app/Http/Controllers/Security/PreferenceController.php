<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PreferenceController extends Controller
{
    public function locale(Request $request): RedirectResponse
    {
        $locales = config('comic-security.locales', ['en', 'sw']);
        $data = $request->validate([
            'locale' => ['required', 'string', Rule::in($locales)],
        ]);

        $request->session()->put('locale', $data['locale']);
        $this->persist($request->user(), ['locale' => $data['locale']]);

        return back()->with('status', __('security.language_saved'));
    }

    public function lowData(Request $request): RedirectResponse
    {
        $enabled = $request->boolean('enabled');
        $request->session()->put('low_data_mode', $enabled);
        $this->persist($request->user(), ['low_data_mode' => $enabled]);

        return back()->with('status', $enabled
            ? __('security.low_data_enabled')
            : __('security.low_data_disabled'));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function persist(mixed $user, array $attributes): void
    {
        if ($user instanceof User) {
            $user->forceFill($attributes)->save();
        }
    }
}
