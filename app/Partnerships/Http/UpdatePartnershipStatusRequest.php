<?php

namespace App\Partnerships\Http;

use App\Comic\Access\ComicPermission;
use App\Models\User;
use App\Partnerships\PartnershipStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartnershipStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User && $user->can(ComicPermission::PARTNERSHIPS_MANAGE);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(PartnershipStatus::class)],
        ];
    }
}
