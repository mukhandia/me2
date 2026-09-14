<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreSponsorshipApplicationRequest;
use App\Models\Child;
use App\Services\Auth\SponsorAccountService;
use App\Services\Matching\SponsorshipMatching;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BeneficiaryProfileController extends Controller
{
    public function index(): View
    {
        $children = Child::query()
            ->matchable()
            ->whereNotNull('public_slug')
            ->orderByDesc('is_featured')
            ->orderByDesc('approved_at')
            ->paginate(12);

        return view('pages.sponsorship-children', [
            'children' => $children,
        ]);
    }

    public function show(string $slug): View
    {
        $child = Child::query()
            ->sponsorVisible()
            ->where('public_slug', $slug)
            ->firstOrFail();

        $available = $child->statusEnum()->isMatchable()
            && ! $child->openSponsorships()->exists();

        return view('pages.sponsorship-child', [
            'child' => $child,
            'available' => $available,
        ]);
    }

    public function apply(
        StoreSponsorshipApplicationRequest $request,
        string $slug,
        SponsorshipMatching $matching,
        SponsorAccountService $accounts,
    ): RedirectResponse {
        $child = Child::query()
            ->sponsorVisible()
            ->where('public_slug', $slug)
            ->firstOrFail();

        $sponsorUser = $accounts->resolveFromApplication($request->validated(), $this->user());
        $matching->apply($child, $sponsorUser, [
            'message' => $request->string('message')->toString() ?: null,
            'agreement_version' => '2026-week3-public',
        ], $this->user());

        $status = $sponsorUser->must_set_password
            ? 'Thank you. Your sponsorship application was received. Check your email to set a password, then sign in at /signin.'
            : 'Thank you. Your sponsorship application was received and is pending review.';

        return redirect()
            ->route('sponsorship.children.show', $slug)
            ->with('status', $status);
    }
}
