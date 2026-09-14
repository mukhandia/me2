<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreNewsPostRequest;
use App\Models\AuditLog;
use App\Models\NewsPost;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminNewsPostController extends Controller
{
    public function index(): View
    {
        abort_unless($this->user()?->isAdmin(), 403);

        $posts = NewsPost::query()
            ->with('author')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('pages.portal.admin-news', [
            'posts' => $posts,
            'groups' => AdminDashboardController::navGroups('news'),
            'user' => $this->user(),
        ]);
    }

    public function store(StoreNewsPostRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $validated = $request->validated();
        $user = $this->authenticatedUser();

        $post = NewsPost::query()->create([
            'title' => $validated['title'],
            'body' => $validated['body'],
            'status' => $validated['status'],
            'author_id' => $user->id,
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        $auditLog->record($user, "Created news post #{$post->id}");

        return back()->with('status', 'News post saved.');
    }

    public function auditLogs(): View
    {
        abort_unless($this->user()?->isAdmin(), 403);

        $logs = AuditLog::query()
            ->latest()
            ->paginate(30);

        return view('pages.portal.admin-audit-logs', [
            'logs' => $logs,
            'groups' => AdminDashboardController::navGroups('audit'),
            'user' => $this->user(),
        ]);
    }
}
