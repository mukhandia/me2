<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\StoreSponsorMessageRequest;
use App\Models\Communication;
use App\Models\Sponsorship;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SponsorMessageController extends Controller
{
    public function index(): View
    {
        $user = $this->authenticatedUser();

        $sponsorship = Sponsorship::query()
            ->with('child')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        $communications = Communication::query()
            ->where('user_id', $user->id)
            ->orderByDesc('occurred_at')
            ->paginate(15);

        return view('pages.portal.sponsor-messages', [
            'user' => $user,
            'child' => $sponsorship?->child,
            'communications' => $communications,
            'groups' => SponsorDashboardController::navGroups('messages'),
        ]);
    }

    public function store(StoreSponsorMessageRequest $request, RecordsAuditLog $auditLog): RedirectResponse
    {
        $user = $this->authenticatedUser();

        $sponsorship = Sponsorship::query()
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->firstOrFail();

        Gate::authorize('view', $sponsorship->child);

        Communication::query()->create([
            'child_id' => $sponsorship->child_id,
            'user_id' => $user->id,
            'type' => $request->validated('type'),
            'summary' => $request->validated('summary'),
            'status' => 'delivered',
            'is_read' => true,
            'occurred_at' => now(),
        ]);

        $auditLog->record($user, 'Sent sponsor message');

        return back()->with('status', 'Message sent.');
    }

    public function markRead(Communication $communication, RecordsAuditLog $auditLog): RedirectResponse
    {
        $user = $this->authenticatedUser();

        abort_unless($communication->user_id === $user->id, 403);

        $communication->update([
            'is_read' => true,
            'status' => $communication->status === 'new' ? 'delivered' : $communication->status,
        ]);

        $auditLog->record($user, "Marked communication #{$communication->id} as read");

        return back()->with('status', 'Message marked as read.');
    }
}
