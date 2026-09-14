<?php

namespace App\Enums;

enum SponsorshipStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /** @deprecated Legacy alias */
    case Paused = 'paused';

    /** @deprecated Legacy alias */
    case Ended = 'ended';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Active => 'Active',
            self::Completed, self::Ended => 'Completed',
            self::Cancelled, self::Paused => 'Cancelled',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Pending, self::Active], true);
    }

    /**
     * @return list<string>
     */
    public static function openValues(): array
    {
        return [self::Pending->value, self::Active->value];
    }

    /**
     * @return list<string>
     */
    public static function allValues(): array
    {
        return array_map(fn (self $status) => $status->value, self::cases());
    }

    public function normalize(): self
    {
        return match ($this) {
            self::Paused => self::Cancelled,
            self::Ended => self::Completed,
            default => $this,
        };
    }
}
