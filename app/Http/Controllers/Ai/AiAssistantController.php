<?php

namespace App\Http\Controllers\Ai;

use App\Ai\AiAssistant;
use App\Ai\AiTask;
use App\Ai\AiUnavailable;
use App\Comic\Access\ComicPermission;
use App\Comic\Access\ComicScope;
use App\Communication\Navigation;
use App\Http\Controllers\Controller;
use App\Http\Requests\Ai\GenerateAiDraftRequest;
use App\Models\Church;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AiAssistantController extends Controller
{
    public function index(Request $request, ComicScope $scope): View
    {
        $this->ensureEnabled();
        $user = $this->authenticatedUser();
        abort_unless($user->can(ComicPermission::AI_USE), 403);

        return view('pages.communication.ai.index', [
            'tasks' => AiTask::assistantCases(),
            'churches' => $scope->churches($user)->orderBy('name')->get(),
            'user' => $user,
            'groups' => Navigation::groups($user, 'ai'),
        ]);
    }

    public function store(GenerateAiDraftRequest $request, AiAssistant $assistant): RedirectResponse
    {
        $this->ensureEnabled();

        $church = $request->filled('church_id')
            ? Church::query()->find($request->integer('church_id'))
            : null;

        $user = $request->user();
        abort_unless($user instanceof User, 403);

        try {
            $item = $assistant->draft(
                $user,
                AiTask::from($request->validated('task')),
                $request->validated('input'),
                $church,
                $request->validated('language'),
            );
        } catch (AiUnavailable $exception) {
            return back()->withInput()->withErrors(['input' => $exception->getMessage()]);
        }

        return redirect()
            ->route('communication.content.show', $item)
            ->with('status', __('AI-generated draft saved for review.'));
    }

    private function ensureEnabled(): void
    {
        abort_unless(config('ai.assistant_enabled'), 404);
    }
}
