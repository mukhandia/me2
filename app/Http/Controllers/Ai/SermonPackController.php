<?php

namespace App\Http\Controllers\Ai;

use App\Ai\AiUnavailable;
use App\Ai\SermonPackBuilder;
use App\Ai\SpeechUnavailable;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Communication\Navigation;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\StoreSermonPackRequest;
use App\Models\Church;
use App\Models\Communication\SermonPack;
use App\Models\User;
use App\Security\SecureDownload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SermonPackController extends Controller
{
    public function create(Request $request, ComicScope $scope): View
    {
        $this->ensureEnabled();
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::AI_USE), 403);

        return view('pages.communication.ai.sermon', [
            'churches' => $scope->churches($user)->orderBy('name')->get(),
            'user' => $user,
            'groups' => Navigation::groups($user, 'ai'),
            'maxKilobytes' => (int) config('ai.speech.max_kilobytes', 20480),
        ]);
    }

    public function store(StoreSermonPackRequest $request, SermonPackBuilder $builder): RedirectResponse
    {
        $this->ensureEnabled();

        $user = $request->user();
        abort_unless($user instanceof User, 403);
        $church = Church::query()->findOrFail($request->integer('church_id'));

        try {
            $pack = $builder->create(
                $user,
                $church,
                $request->validated('transcript'),
                $request->file('audio'),
                $request->validated('language'),
            );
        } catch (SpeechUnavailable|AiUnavailable $exception) {
            return back()->withInput()->withErrors(['transcript' => $exception->getMessage()]);
        }

        return redirect()
            ->route('communication.ai.sermons.show', $pack)
            ->with('status', __('Sermon pack saved as drafts for review.'));
    }

    public function show(SermonPack $sermonPack, ComicScope $scope): View
    {
        $this->ensureEnabled();
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::AI_USE), 403);
        $this->ensureChurch($scope, $sermonPack);

        $sermonPack->load(['items', 'church']);

        return view('pages.communication.ai.pack', [
            'pack' => $sermonPack,
            'user' => $user,
            'groups' => Navigation::groups($user, 'ai'),
        ]);
    }

    public function audio(SermonPack $sermonPack, ComicScope $scope, SecureDownload $downloads): StreamedResponse
    {
        $this->ensureEnabled();
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::AI_USE), 403);
        $this->ensureChurch($scope, $sermonPack);
        abort_unless(is_string($sermonPack->audio_path) && $sermonPack->audio_path !== '', 404);
        $downloads->assertSafePath($sermonPack->audio_path);
        abort_unless(Storage::disk('sermons')->exists($sermonPack->audio_path), 404);

        return Storage::disk('sermons')->download(
            $sermonPack->audio_path,
            $sermonPack->audio_original_name ?: 'sermon-audio',
            $downloads->headers(),
        );
    }

    private function ensureEnabled(): void
    {
        abort_unless(config('ai.assistant_enabled'), 404);
    }

    private function ensureChurch(ComicScope $scope, SermonPack $pack): void
    {
        $user = $this->authenticatedUser();

        if ($pack->church_id === null || ! $scope->allowsChurch($user, (int) $pack->church_id)) {
            abort(404);
        }
    }
}
