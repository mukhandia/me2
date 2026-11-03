<?php

namespace App\Http\Controllers\Auth;

use App\Geography\Support\ChurchPlacementSync;
use App\Geography\Support\RegistrationGeography;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterChurchRequest;
use App\Security\ConsentRecorder;
use App\Services\Auth\ChurchAccountService;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ChurchRegistrationController extends Controller
{
    public function create(RegistrationGeography $geography): View
    {
        return view('pages.portal.register-church', [
            'channelLabels' => RegisterChurchRequest::communicationChannelLabels(),
            ...$geography->lists(),
        ]);
    }

    public function store(
        RegisterChurchRequest $request,
        ChurchAccountService $accounts,
        RecordsAuditLog $auditLog,
        ChurchPlacementSync $placements,
        ConsentRecorder $consents,
    ): RedirectResponse {
        $user = $accounts->register([
            ...$request->churchAttributes(),
            'password' => $request->validated('password'),
        ]);

        $consents->capture($user, $user);

        if ($user->churchProfile !== null) {
            $placements->sync($user->churchProfile);
            $consents->capture($user->churchProfile, $user);
        }

        $auditLog->record($user, 'Registered church CoMiC profile');

        Auth::login($user);
        $request->session()->regenerate();

        $churchName = $user->churchProfile?->name ?? 'your church';

        return redirect()
            ->intended(route('portal.church'))
            ->with('status', "Welcome. {$churchName}'s Church CoMiC Profile has been created.");
    }
}
