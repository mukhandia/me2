<?php

namespace App\Security;

use App\Models\DataConsent;
use App\Models\LegalDocument;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;

class ConsentRecorder
{
    public const PRIVACY = 'privacy';

    public const DATA_PROCESSING = 'data_processing';

    public function capture(Model $subject, ?User $acceptedBy = null): void
    {
        $this->record($subject, self::PRIVACY, $acceptedBy);
        $this->record($subject, self::DATA_PROCESSING, $acceptedBy);
    }

    public function record(Model $subject, string $purpose, ?User $acceptedBy = null): DataConsent
    {
        return DataConsent::query()->create([
            'consentable_type' => $subject::class,
            'consentable_id' => $subject->getKey(),
            'purpose' => $purpose,
            'version' => $this->versionFor($purpose),
            'accepted_at' => now(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'accepted_by' => $acceptedBy?->id ?? ($subject instanceof User ? $subject->id : null),
        ]);
    }

    public function versionFor(string $purpose): string
    {
        $slug = $purpose === self::PRIVACY ? LegalDocument::PRIVACY : LegalDocument::RETENTION;
        $stored = LegalDocument::query()->where('slug', $slug)->value('version');

        if (is_string($stored) && $stored !== '') {
            return $stored;
        }

        $configKey = $purpose === self::PRIVACY
            ? 'comic-security.policies.privacy_version'
            : 'comic-security.policies.processing_version';

        return (string) config($configKey, '2026-10-21');
    }
}
