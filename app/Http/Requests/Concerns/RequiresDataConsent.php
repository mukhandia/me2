<?php

namespace App\Http\Requests\Concerns;

trait RequiresDataConsent
{
    /**
     * @return array<string, array<int, string>>
     */
    protected function consentRules(): array
    {
        return [
            'privacy_consent' => ['accepted'],
            'data_processing_consent' => ['accepted'],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function consentMessages(): array
    {
        return [
            'privacy_consent.accepted' => __('security.privacy_consent_required'),
            'data_processing_consent.accepted' => __('security.processing_consent_required'),
        ];
    }
}
