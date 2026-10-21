<?php

namespace App\Comic\Payments\Http;

use App\Comic\Access\ComicNavigation;
use App\Comic\Payments\Currency;
use App\Comic\Payments\Models\Offering;
use App\Comic\Payments\Models\PartnershipGrant;
use App\Comic\Payments\OfferingKind;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Security\SensitiveAudit;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GrantAdminController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        return view('comic.payments.admin.grants', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'grants' => PartnershipGrant::query()->latest('id')->get(),
            'offerings' => Offering::query()->where('kind', OfferingKind::Grant)->orderBy('name')->get(),
            'currency' => Currency::current(),
        ]);
    }

    public function store(Request $request, SensitiveAudit $audit): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        $data = $request->validate([
            'partner_name' => ['required', 'string', 'max:180'],
            'title' => ['required', 'string', 'max:180'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'amount' => ['nullable', 'integer', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'churches_covered' => ['nullable', 'integer', 'min:0'],
            'offering_id' => ['nullable', 'integer', 'exists:comic_offerings,id'],
        ]);

        $grant = PartnershipGrant::query()->create([
            'partner_name' => $data['partner_name'],
            'title' => $data['title'],
            'notes' => $data['notes'] ?? null,
            'amount' => (int) ($data['amount'] ?? 0),
            'currency' => strtoupper($data['currency'] ?? Currency::current()),
            'churches_covered' => (int) ($data['churches_covered'] ?? 0),
            'offering_id' => $data['offering_id'] ?? null,
            'recorded_by' => $user->id,
        ]);

        $audit->record($user, 'comic.grant.recorded', __('CoMiC grant recorded'), $grant, [
            'partner' => $grant->partner_name,
            'amount' => $grant->amount,
            'currency' => $grant->currency,
        ]);

        return back()->with('status', __('Grant recorded. This is not a payment.'));
    }
}
