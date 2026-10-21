<?php

namespace App\Comic\Payments\Http;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicScope;
use App\Comic\Payments\Models\Order;
use App\Comic\Payments\PaymentCompleter;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    public function index(Request $request, ComicScope $scope): View
    {
        $user = $this->authenticatedUser();

        return view('comic.payments.admin.orders', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'orders' => $this->scoped($user, $scope)->with('offering')->latest('id')->limit(100)->get(),
        ]);
    }

    public function show(Request $request, Order $order, ComicScope $scope): View
    {
        $user = $this->authenticatedUser();
        $this->visible($user, $order, $scope);
        $order->load(['offering', 'user', 'church', 'invoice', 'issuedVoucher', 'grant']);

        return view('comic.payments.admin.order', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'payments'),
            'order' => $order,
        ]);
    }

    public function confirm(Request $request, Order $order, PaymentCompleter $completer, ComicScope $scope): RedirectResponse
    {
        $user = $this->authenticatedUser();
        $this->visible($user, $order, $scope);
        abort_unless($order->driver === 'manual' && $order->status === 'pending', 404);

        $completer->markPaid($order, 'manual-'.$order->number, 'manual:'.$order->id, ['confirmed_by' => $user->id], $user);

        return redirect()
            ->route('comic.payments.orders.show', $order)
            ->with('status', __('Offline payment confirmed.'));
    }

    private function scoped(User $user, ComicScope $scope)
    {
        $query = Order::query();

        if (! $scope->seesAll($user)) {
            $ids = $scope->churches($user)->pluck('id')->map(fn ($id) => (int) $id)->all();
            $query->whereIn('church_id', $ids === [] ? [0] : $ids);
        }

        return $query;
    }

    private function visible(User $user, Order $order, ComicScope $scope): void
    {
        if ($scope->seesAll($user)) {
            return;
        }

        $ids = $scope->churches($user)->pluck('id')->map(fn ($id) => (int) $id)->all();
        abort_unless(in_array((int) $order->church_id, $ids, true), 404);
    }
}
