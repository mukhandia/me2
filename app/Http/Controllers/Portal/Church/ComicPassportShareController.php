<?php

namespace App\Http\Controllers\Portal\Church;

use App\Comic\ComicAccess;
use App\Comic\ComicProgrammeAccess;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Portal\Concerns\ResolvesComicChurch;
use App\Models\ComicPassportShare;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ComicPassportShareController extends Controller
{
    use ResolvesComicChurch;

    public function __construct(
        private ComicAccess $access,
        private ComicProgrammeAccess $programme,
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $church = $this->churchFor($user);
        abort_unless($this->programme->sharePassport($user, $church), 404);

        $data = $request->validate([
            'email' => ['required', 'email'],
            'expires_at' => ['nullable', 'date', 'after:now'],
        ]);

        $grantee = User::query()->where('email', $data['email'])->first();
        if ($grantee === null || ! $this->access->canReceiveShare($grantee)) {
            throw ValidationException::withMessages([
                'email' => __('Choose an existing portal user. The link only works for that signed-in account.'),
            ]);
        }

        if ((int) $grantee->id === (int) $church->user_id) {
            throw ValidationException::withMessages([
                'email' => __('This church account already has the passport.'),
            ]);
        }

        ComicPassportShare::query()->updateOrCreate(
            [
                'church_id' => $church->id,
                'user_id' => $grantee->id,
            ],
            [
                'granted_by' => $user->id,
                'token' => Str::random(48),
                'expires_at' => $data['expires_at'] ?? null,
            ],
        );

        return back()->with('status', __('Passport shared with :name. Only that signed-in user can open the link.', ['name' => $grantee->name]));
    }

    public function destroy(ComicPassportShare $share): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $share->loadMissing('church');
        abort_unless($share->church !== null && $this->programme->sharePassport($user, $share->church), 404);
        Gate::authorize('delete', $share);
        $share->delete();

        return back()->with('status', __('Shared passport access removed.'));
    }
}
