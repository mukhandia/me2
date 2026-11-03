<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicAccess;
use App\Http\Controllers\Controller;
use App\Models\ComicAssessment;
use App\Models\ComicAssessmentShare;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ComicAssessmentShareController extends Controller
{
    public function __construct(private ComicAccess $access) {}

    public function store(Request $request, ComicAssessment $assessment): RedirectResponse
    {
        Gate::authorize('share', $assessment);
        $data = $request->validate([
            'email' => ['required', 'email'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $grantee = User::query()->where('email', $data['email'])->first();
        if ($grantee === null || ! $this->access->canReceiveShare($grantee)) {
            throw ValidationException::withMessages([
                'email' => 'Choose an existing portal user. The link only works for that signed-in account.',
            ]);
        }

        $assessment->loadMissing('church');
        if ((int) $grantee->id === (int) $assessment->church?->user_id) {
            throw ValidationException::withMessages([
                'email' => 'This church account already has the report.',
            ]);
        }

        ComicAssessmentShare::query()->updateOrCreate(
            [
                'comic_assessment_id' => $assessment->id,
                'user_id' => $grantee->id,
            ],
            [
                'granted_by' => $request->user()->id,
                'token' => Str::random(48),
                'expires_at' => $data['expires_at'] ?? null,
            ],
        );

        return back()->with('status', 'Report shared with '.$grantee->name.'. Only that signed-in user can open the link.');
    }

    public function destroy(ComicAssessment $assessment, ComicAssessmentShare $share): RedirectResponse
    {
        Gate::authorize('share', $assessment);
        if ((int) $share->comic_assessment_id !== (int) $assessment->id) {
            abort(404);
        }

        Gate::authorize('delete', $share);
        $share->delete();

        return back()->with('status', 'Shared access removed.');
    }
}
