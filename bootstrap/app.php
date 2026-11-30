<?php

use App\Entrepreneurship\Http\Middleware\EnsureEntrepreneurshipAdmin;
use App\Http\Middleware\EnsureAuthenticatedOrNotFound;
use App\Http\Middleware\EnsureTwoFactorSatisfied;
use App\Http\Middleware\EnsureUserHasRole;
use App\Models\User;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withCommands([
        \App\Entrepreneurship\Console\SendMentorSessionRemindersCommand::class,
    ])
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')->group(base_path('routes/structure.php'));
            require base_path('routes/comic-assessment.php');
            require base_path('routes/comic-journey.php');
            require base_path('routes/comic-capacity.php');
            require base_path('routes/comic-passport.php');
            require base_path('routes/entrepreneurship.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => EnsureUserHasRole::class,
            'auth.private' => EnsureAuthenticatedOrNotFound::class,
            'entrepreneurship.admin' => EnsureEntrepreneurshipAdmin::class,
        ]);

        $middleware->web(append: [
            EnsureTwoFactorSatisfied::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'payments/mpesa/callback',
            'payments/stripe/webhook',
            'comic/payments/mpesa/callback',
            'comic/payments/card/webhook',
            'comic/payments/fake/webhook',
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(function () {
            $user = Auth::user();

            if ($user instanceof User) {
                return route($user->homeRouteName());
            }

            return route('home');
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
