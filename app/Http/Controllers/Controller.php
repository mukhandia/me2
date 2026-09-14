<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

abstract class Controller
{
    protected function user(): ?User
    {
        $user = Auth::user();

        return $user instanceof User ? $user : null;
    }

    protected function authenticatedUser(): User
    {
        return $this->user() ?? abort(401);
    }
}
