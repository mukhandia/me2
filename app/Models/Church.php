<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Database\Factories\ChurchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'user_id',
    'name',
    'denomination',
    'country',
    'county',
    'region',
    'town',
    'location',
    'website',
    'email',
    'contact_person',
    'phone',
    'congregations_count',
    'membership_approx',
    'senior_pastor',
    'senior_pastor_contact',
    'communication_lead',
    'communication_lead_contact',
    'communication_team_size',
    'communication_channels',
    'status',
    'registered_at',
    'notes',
])]
class Church extends Model
{
    /** @use HasFactory<ChurchFactory> */
    use Auditable, HasFactory, SoftDeletes;

    /**
     * Communication checklist keys from CoMiC Section 7.
     *
     * @var list<string>
     */
    public const COMMUNICATION_CHANNEL_KEYS = [
        'website',
        'facebook',
        'instagram',
        'youtube',
        'tiktok',
        'whatsapp',
        'livestream',
        'podcast',
        'newsletter',
        'communication_policy',
        'communication_strategy',
        'communication_team',
        'content_calendar',
    ];

    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'congregations_count' => 'integer',
            'membership_approx' => 'integer',
            'communication_team_size' => 'integer',
            'communication_channels' => 'array',
            'registered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return array<string, string>
     */
    public static function communicationChannelLabels(): array
    {
        return [
            'website' => 'Website',
            'facebook' => 'Facebook page',
            'instagram' => 'Instagram',
            'youtube' => 'YouTube',
            'tiktok' => 'TikTok',
            'whatsapp' => 'WhatsApp communication system',
            'livestream' => 'Livestream',
            'podcast' => 'Podcast',
            'newsletter' => 'Newsletter',
            'communication_policy' => 'Communication policy',
            'communication_strategy' => 'Communication strategy',
            'communication_team' => 'Communication team',
            'content_calendar' => 'Content calendar',
        ];
    }

    /**
     * @return array<string, bool>
     */
    public function communicationChannelChecklist(): array
    {
        $stored = $this->communication_channels ?? [];

        return collect(self::COMMUNICATION_CHANNEL_KEYS)
            ->mapWithKeys(fn (string $key) => [$key => (bool) ($stored[$key] ?? false)])
            ->all();
    }

    public function activeCommunicationChannelCount(): int
    {
        return collect($this->communicationChannelChecklist())->filter()->count();
    }
}
