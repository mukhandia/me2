<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreDonationCheckoutRequest;
use App\Models\Donation;
use App\Payments\PaymentCheckoutResult;
use App\Services\Donations\DonationCheckoutService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class DonationCheckoutController extends Controller
{
    public function store(StoreDonationCheckoutRequest $request, DonationCheckoutService $checkout): RedirectResponse
    {
        try {
            $result = $checkout->initiate($request->validated(), $this->user());
        } catch (\RuntimeException $exception) {
            return back()
                ->withInput()
                ->withErrors(['payment' => $exception->getMessage()]);
        }

        /** @var PaymentCheckoutResult $payment */
        $payment = $result['checkout'];

        return redirect()
            ->to($payment->redirectUrl)
            ->with('status', $payment->message ?? 'Processing your gift…');
    }

    public function pending(Donation $donation): View
    {
        return view('pages.give-pending', [
            'donation' => $donation,
        ]);
    }

    public function success(Request $request, Donation $donation, DonationCheckoutService $checkout): View
    {
        if (! $donation->isPaid() && $request->boolean('confirm')) {
            $checkout->complete($donation, $request->all());
            $donation->refresh();
        }

        return view('pages.give-success', [
            'donation' => $donation->fresh(),
        ]);
    }

    public function status(Donation $donation): JsonResponse
    {
        return response()->json([
            'status' => $donation->status,
            'paid' => $donation->isPaid(),
            'receipt_number' => $donation->receipt_number,
            'receipt_url' => $donation->isPaid() ? route('give.receipt', $donation) : null,
        ]);
    }

    public function receipt(Donation $donation): View|Response
    {
        abort_unless($donation->isPaid(), 404);

        if (request()->query('download') === '1') {
            $filename = ($donation->receipt_number ?: 'me2-receipt').'.pdf';

            return Pdf::loadView('pages.give-receipt', [
                'donation' => $donation,
                'download' => true,
            ])
                ->setPaper('a4')
                ->download($filename);
        }

        return view('pages.give-receipt', [
            'donation' => $donation,
            'download' => false,
        ]);
    }
}
