<?php

namespace App\Comic\Payments\Http;

use App\Comic\Payments\Gateway\WebhookVerifier;
use App\Comic\Payments\WebhookProcessor;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ComicPaymentWebhookController extends Controller
{
    public function mpesa(Request $request, WebhookVerifier $verifier, WebhookProcessor $processor): JsonResponse
    {
        $verifier->assertMpesa($request);
        $order = $processor->mpesa($request->json()->all() ?: $request->all());

        return response()->json(['ok' => true, 'order' => $order?->number]);
    }

    public function card(Request $request, WebhookVerifier $verifier, WebhookProcessor $processor): JsonResponse
    {
        $verifier->assertCard($request);
        $order = $processor->card($request->json()->all() ?: []);

        return response()->json(['ok' => true, 'order' => $order?->number]);
    }

    public function fake(Request $request, WebhookVerifier $verifier, WebhookProcessor $processor): JsonResponse
    {
        $verifier->assertFake($request);
        $order = $processor->fake($request->json()->all() ?: []);

        return response()->json(['ok' => true, 'order' => $order?->number]);
    }
}
