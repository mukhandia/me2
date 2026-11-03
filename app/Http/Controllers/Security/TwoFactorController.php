<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Security\TwoFactorAuthentication;
use App\Services\Learning\QrCodeRenderer;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TwoFactorController extends Controller
{
    public function __construct(
        private TwoFactorAuthentication $twoFactor,
        private QrCodeRenderer $qrCodes,
    ) {}

    public function create(): View
    {
        $user = $this->authenticatedUser();
        $uri = $this->twoFactor->provisioningUri($user);

        return view('pages.security.two-factor', [
            'user' => $user,
            'required' => $this->twoFactor->isRequiredFor($user),
            'requiredRoles' => $this->twoFactor->requiredRoleNames(),
            'qrDataUri' => $uri ? $this->qrCodes->dataUri($uri) : null,
            'secret' => $user->hasConfirmedTwoFactor() ? null : $user->two_factor_secret,
            'recoveryCodes' => session('recovery_codes', []),
        ]);
    }

    public function enable(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();

        if ($user->hasConfirmedTwoFactor()) {
            return redirect()->route('account.security');
        }

        $this->twoFactor->begin($user);

        return redirect()
            ->route('account.security')
            ->with('status', __('security.two_factor_scan'));
    }

    public function confirm(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20'],
        ]);

        $codes = $this->twoFactor->confirm($this->authenticatedUser(), $data['code']);

        if ($codes === null) {
            throw ValidationException::withMessages([
                'code' => __('security.two_factor_invalid'),
            ]);
        }

        return redirect()
            ->route('account.security')
            ->with('recovery_codes', $codes)
            ->with('status', __('security.two_factor_enabled'));
    }

    public function disable(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $data = $request->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => __('security.password_incorrect'),
            ]);
        }

        $this->twoFactor->disable($user);

        return redirect()
            ->route('account.security')
            ->with('status', __('security.two_factor_disabled'));
    }

    public function challenge(): View
    {
        abort_unless(session()->has('comic.two_factor.user_id'), 404);

        return view('pages.security.challenge');
    }

    public function verify(Request $request, AuditLogger $auditLog): RedirectResponse
    {
        $userId = $request->session()->get('comic.two_factor.user_id');
        $user = $userId ? User::query()->find($userId) : null;

        if ($user === null) {
            return redirect()->route('login');
        }

        $key = 'two-factor|'.$user->id.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => __('security.two_factor_throttled'),
            ]);
        }

        $data = $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ]);

        if (! $this->twoFactor->challenge($user, $data['code'])) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'code' => __('security.two_factor_invalid'),
            ]);
        }

        RateLimiter::clear($key);
        $remember = (bool) $request->session()->pull('comic.two_factor.remember', false);
        $request->session()->forget('comic.two_factor.user_id');

        Auth::login($user, $remember);
        $request->session()->regenerate();
        $auditLog->record($user, 'Signed in');

        return redirect()->intended(route($user->homeRouteName()));
    }
}
