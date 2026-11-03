<?php

namespace App\Geography\Http\Requests;

use App\Geography\Authorization\StructureAccess;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

abstract class StructureRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user instanceof User || ! app(StructureAccess::class)->manage($user)) {
            abort(404);
        }

        return true;
    }
}
