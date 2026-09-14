<?php

namespace App\Http\Requests\Site;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDonationCheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $driver = (string) config('payments.driver', 'fake');

        return [
            'amount' => ['required', 'numeric', 'min:1', 'max:10000000'],
            'fund' => ['required', 'string', 'max:120'],
            'frequency' => ['required', Rule::in(['one-time', 'monthly'])],
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => [
                Rule::requiredIf(fn () => in_array($driver, ['mpesa'], true) || filled($this->input('phone'))),
                'nullable',
                'string',
                'max:20',
            ],
            'notes' => ['nullable', 'string', 'max:240'],
            'sponsorship_id' => ['nullable', 'integer', 'exists:sponsorships,id'],
            'custom_amount' => ['nullable', 'string', 'max:20'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $amount = $this->input('amount');
        if (blank($amount) && filled($this->input('custom_amount'))) {
            $amount = $this->input('custom_amount');
        }

        if (is_string($amount)) {
            $amount = (float) str_replace([',', ' '], '', $amount);
        }

        $this->merge([
            'amount' => $amount,
            'frequency' => $this->input('frequency', 'one-time'),
            'fund' => $this->input('fund') ?: $this->input('cause'),
        ]);
    }
}
