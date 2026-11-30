<?php

namespace App\Entrepreneurship\Models;

use Illuminate\Database\Eloquent\Model;

class EntrepreneurshipMentorshipSetting extends Model
{
    protected $table = 'entrepreneurship_mentorship_settings';

    protected $fillable = [
        'config',
    ];

    protected function casts(): array
    {
        return [
            'config' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'payment_driver' => 'fake',
            'currency' => 'USD',
            'default_fee' => 0,
            'default_duration_minutes' => 60,
            'default_session_format' => 'video',
            'policy_enabled' => false,
            'policy_text' => 'Cancellation, rescheduling, refund, and no-show policy pending ME2 approval. Bookings remain subject to programme confirmation until the approved policy is published.',
            'allow_cancel' => false,
            'allow_reschedule' => false,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function current(): array
    {
        $row = static::query()->latest('id')->first();

        return array_merge(static::defaults(), is_array($row?->config) ? $row->config : []);
    }
}
