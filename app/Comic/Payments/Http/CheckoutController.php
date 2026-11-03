<?php

namespace App\Comic\Payments\Http;

use App\Comic\Payments\Checkout;
use App\Comic\Payments\Gateway\GatewayRegistry;
use App\Comic\Payments\Models\Offering;
use App\Comic\Payments\VoucherRedeemer;
use App\Http\Controllers\Controller;
use App\Models\Church;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function show(Request $request, Offering $offering, GatewayRegistry $gateways): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        return view('comic.payments.checkout', [
            'offering' => $offering,
            'drivers' => $gateways->enabled(),
            'churches' => $this->churches($user),
        ]);
    }

    public function store(Request $request, Offering $offering, Checkout $checkout, GatewayRegistry $gateways): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        $data = $request->validate([
            'driver' => ['required', 'string', Rule::in(array_map(fn ($driver) => $driver->driver(), $gateways->enabled()))],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
            'phone' => ['required_if:driver,mpesa', 'nullable', 'string', 'max:20'],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        $result = $checkout->start($user, $offering, $data['driver'], $data);

        return redirect()->to($result->redirectUrl)->with('status', $result->message);
    }

    public function redeem(Request $request, VoucherRedeemer $redeemer): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:32'],
            'church_id' => ['nullable', 'integer', 'exists:churches,id'],
        ]);

        $order = $redeemer->redeem($user, $data['code'], isset($data['church_id']) ? (int) $data['church_id'] : null);

        return redirect()
            ->route('comic.purchases.show', $order)
            ->with('status', __('The sponsor code has been applied.'));
    }

    /**
     * @return Collection<int, Church>
     */
    private function churches(User $user)
    {
        $ids = collect([$user->churchProfile?->id])
            ->merge($user->comicRoleAssignments()->pluck('church_id'))
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->all();

        if ($user->can('churches.view') || $user->can('payments.manage')) {
            return Church::query()->orderBy('name')->limit(100)->get();
        }

        return Church::query()->whereIn('id', $ids === [] ? [0] : $ids)->orderBy('name')->get();
    }
}
