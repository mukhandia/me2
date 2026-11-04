<?php

namespace App\Internships\Http;

use App\Comic\Access\ComicPermission;
use App\Http\Controllers\Controller;
use App\Internships\EducationStatus;
use App\Internships\InternshipApplication;
use App\Internships\InternshipAvailability;
use App\Internships\InternshipTrack;
use App\Notifications\Comic\ComicNotifier;
use App\Notifications\Comic\PermissionRecipients;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InternshipApplicationController extends Controller
{
    public function create(): View
    {
        return view('internships.apply', [
            'tracks' => InternshipTrack::ordered(),
            'availability' => InternshipAvailability::ordered(),
            'educationStatuses' => EducationStatus::ordered(),
        ]);
    }

    public function store(StoreInternshipApplicationRequest $request): RedirectResponse
    {
        $application = InternshipApplication::query()->create([
            ...$request->safe()->except(['consent']),
            'consent' => true,
            'status' => 'pending',
        ]);

        try {
            app(ComicNotifier::class)->announce(
                app(PermissionRecipients::class)->for(ComicPermission::NETWORK_MANAGE),
                __('New internship application'),
                __(':name applied for a CoMiC internship.', ['name' => $application->full_name]),
                route('comic.internships.create'),
            );
        } catch (\Throwable $exception) {
            report($exception);
        }

        return redirect()
            ->route('comic.internships.create')
            ->with('status', __('Internship application received. A CoMiC administrator will review it and contact you.'));
    }
}
