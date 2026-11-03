<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterSponsorRequest;
use App\Http\Requests\Auth\SetPasswordRequest;
use App\Security\ConsentRecorder;
use App\Services\Auth\SponsorAccountService;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class SponsorRegistrationController extends Controller
{
    public function create(): View
    {
        return view('pages.portal.register-sponsor');
    }

    public function store(RegisterSponsorRequest $request, SponsorAccountService $accounts, RecordsAuditLog $auditLog, ConsentRecorder $consents): RedirectResponse
    {
        $user = $accounts->register($request->safe()->except([
            'privacy_consent',
            'data_processing_consent',
            'password_confirmation',
        ]));
        $consents->capture($user, $user);
        $auditLog->record($user, 'Registered sponsor account');

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('portal.sponsor')
            ->with('status', 'Welcome. Your sponsor account is ready.');
    }

    public function showSetPassword(Request $request, string $token): View
    {
        return view('pages.portal.set-password', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function storeSetPassword(SetPasswordRequest $request, SponsorAccountService $accounts): RedirectResponse
    {
        $status = Password::broker()->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) use ($accounts): void {
                $accounts->setPassword($user, $password);
            },
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => __($status)]);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Password saved. You can sign in now.');
    }
}
