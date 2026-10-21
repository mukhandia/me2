<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicApplication;
use App\Comic\Access\ComicPermission;
use App\Geography\Support\RegistrationGeography;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comic\StoreComicApplicationRequest;
use App\Network\NetworkProfession;
use App\Notifications\Comic\ComicNotifier;
use App\Notifications\Comic\PermissionRecipients;
use App\Security\ConsentRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PublicAccessController extends Controller
{
    public function show(): View
    {
        return view('comic.public');
    }

    public function create(RegistrationGeography $geography): View
    {
        return view('comic.join', [
            ...$geography->lists(),
            'professions' => NetworkProfession::ordered(),
            'availability' => config('mentorship.availability'),
            'supportAreas' => config('mentorship.areas'),
        ]);
    }

    public function store(StoreComicApplicationRequest $request, ConsentRecorder $consents): RedirectResponse
    {
        $application = ComicApplication::query()->create([
            'name' => $request->string('name')->toString(),
            'email' => $request->string('email')->toString(),
            'church_name' => $request->input('church_name'),
            'message' => $request->filled('message') ? $request->string('message')->toString() : null,
            'profession' => $request->string('profession')->toString(),
            'expertise' => $request->string('expertise')->toString(),
            'experience' => $request->string('experience')->toString(),
            'country' => $request->string('country')->toString(),
            'county' => $request->filled('county') ? $request->string('county')->toString() : null,
            'region' => $request->string('region')->toString(),
            'region_id' => $request->regionId(),
            'availability' => $request->string('availability')->toString(),
            'support_areas' => $request->input('support_areas'),
            'status' => 'pending',
        ]);

        $consents->capture($application);

        app(ComicNotifier::class)->announce(
            app(PermissionRecipients::class)->for(ComicPermission::NETWORK_MANAGE),
            __('New CoMiC Network application'),
            __(':name applied to join the CoMiC Network.', ['name' => $application->name]),
            route('comic.network.index'),
        );

        return redirect()
            ->route('comic.join')
            ->with('status', __('Application received. A CoMiC administrator will review it before your expert profile becomes active.'));
    }
}
