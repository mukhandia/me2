<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Security\TwoFactorAuthentication;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorSatisfied
{
    public function __construct(private TwoFactorAuthentication $twoFactor) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user instanceof User || $user->hasConfirmedTwoFactor()) {
            return $next($request);
        }

        if (! $this->twoFactor->isRequiredFor($user)) {
            return $next($request);
        }

        if ($request->routeIs(
            'account.security',
            'account.two-factor.*',
            'two-factor.*',
            'logout',
            'preferences.*',
            'legal.*',
        )) {
            return $next($request);
        }

        return redirect()->route('account.security');
    }
}
