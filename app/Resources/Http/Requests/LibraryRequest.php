<?php

namespace App\Resources\Http\Requests;

use App\Models\User;
use App\Resources\Access\LibraryAccess;
use Illuminate\Foundation\Http\FormRequest;

abstract class LibraryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user instanceof User || ! app(LibraryAccess::class)->manage($user)) {
            abort(404);
        }

        return true;
    }
}
