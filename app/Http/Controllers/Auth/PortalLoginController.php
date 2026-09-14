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
        $request->session()->regenerate();

        $user = $this->authenticatedUser();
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
