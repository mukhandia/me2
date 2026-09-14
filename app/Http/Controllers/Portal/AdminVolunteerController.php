<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\UpdateVolunteerRequest;
use App\Models\Volunteer;
use App\Support\RecordsAuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminVolunteerController extends Controller
{
    public function index(): View
    {
        abort_unless($this->user()?->isAdmin(), 403);

        $volunteers = Volunteer::query()
            ->orderByDesc('applied_at')
            ->paginate(20);

        return view('pages.portal.admin-volunteers', [
            'volunteers' => $volunteers,
            'groups' => AdminDashboardController::navGroups('volunteers'),
            'user' => $this->user(),
        ]);
    }

    public function update(UpdateVolunteerRequest $request, Volunteer $volunteer, RecordsAuditLog $auditLog): RedirectResponse
    {
        $volunteer->update($request->validated());

        $auditLog->record($this->user(), "Updated volunteer #{$volunteer->id} status to {$volunteer->status}");

        return back()->with('status', 'Volunteer status updated.');
    }
}
