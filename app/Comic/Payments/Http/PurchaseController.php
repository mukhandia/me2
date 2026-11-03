<?php

namespace App\Comic\Payments\Http;

use App\Comic\Payments\Models\Order;
use App\Http\Controllers\Controller;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);

        return view('comic.payments.purchases', [
            'orders' => Order::query()->where('user_id', $user->id)->with(['offering', 'invoice', 'issuedVoucher'])->latest('id')->get(),
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);
        $order->load(['offering.course', 'invoice', 'issuedVoucher', 'grant']);

        return view('comic.payments.purchase', [
            'order' => $order,
        ]);
    }

    public function receipt(Request $request, Order $order): Response
    {
        $this->authorizeOrder($request, $order);
        abort_unless($order->isPaid(), 404);
        $order->load(['offering', 'invoice', 'user', 'issuedVoucher', 'grant']);

        return Pdf::loadView('comic.payments.receipt', ['order' => $order])
            ->download(($order->invoice?->number ?: $order->number).'.pdf');
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        $user = $request->user();
        abort_unless($user instanceof User, 404);
        abort_unless($order->user_id === $user->id || $user->can('payments.manage'), 404);
    }
}
