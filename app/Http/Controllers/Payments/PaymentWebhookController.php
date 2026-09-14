<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Payments\PaymentGatewayManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function mpesa(Request $request, PaymentGatewayManager $gateways): JsonResponse
    {
        $gateways->driver('mpesa')->handleWebhook($request->all());

        return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Accepted']);
    }

    public function stripe(Request $request, PaymentGatewayManager $gateways): JsonResponse
    {
        $gateways->driver('stripe')->handleWebhook(
            $request->all(),
            $request->header('Stripe-Signature'),
        );

        return response()->json(['received' => true]);
    }

    public function fakeConfirm(Request $request, Donation $donation, PaymentGatewayManager $gateways): RedirectResponse
    {
        abort_unless($request->hasValidSignature(), 403);

        $gateways->driver('fake')->completeCheckout($donation);

        return redirect()->route('give.success', $donation);
    }
}
