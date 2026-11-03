<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PortalLoginController extends Controller
{
    public function create(): View
    {
        return view('pages.portal.login');
    }

    public function store(LoginRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $request->authenticate();

        $user = $this->authenticatedUser();

        if ($user->hasConfirmedTwoFactor()) {
            Auth::guard('web')->logout();
            $request->session()->put('comic.two_factor.user_id', $user->id);
            $request->session()->put('comic.two_factor.remember', $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        $request->session()->regenerate();
        $auditLog->record($user, 'Signed in');

        return redirect()->intended(route($user->homeRouteName()));
    }

    public function destroy(Request $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $auditLog->record($this->user(), 'Signed out');

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
