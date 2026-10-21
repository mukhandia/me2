<?php

namespace App\Services\Events;

use Illuminate\Support\Collection;

class CalendarIcs
{
    /**
     * @param  Collection<int, array<string, mixed>>  $items
     */
    public function render(Collection $items, string $name): string
    {
        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//ME2 Foundation//CoMiC Calendar//EN',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:'.$this->escape($name),
        ];

        foreach ($items as $item) {
            $start = $item['starts_at'];
            $end = $item['ends_at'] ?? null;
            $lines[] = 'BEGIN:VEVENT';
            $lines[] = 'UID:'.str_replace(':', '-', (string) $item['key']).'@comic.me2';
            $lines[] = 'DTSTAMP:'.now()->utc()->format('Ymd\THis\Z');
            $lines[] = 'DTSTART:'.$start->utc()->format('Ymd\THis\Z');

            if ($end !== null) {
                $lines[] = 'DTEND:'.$end->utc()->format('Ymd\THis\Z');
            }

            $lines[] = 'SUMMARY:'.$this->escape((string) $item['title']);

            if (filled($item['location'] ?? null)) {
                $lines[] = 'LOCATION:'.$this->escape((string) $item['location']);
            }

            if (filled($item['summary'] ?? null)) {
                $lines[] = 'DESCRIPTION:'.$this->escape((string) $item['summary']);
            }

            $lines[] = 'END:VEVENT';
        }

        $lines[] = 'END:VCALENDAR';

        return implode("\r\n", $lines)."\r\n";
    }

    private function escape(string $value): string
    {
        return str_replace(
            ['\\', ';', ',', "\r\n", "\n", "\r"],
            ['\\\\', '\\;', '\\,', '\\n', '\\n', ''],
            $value,
        );
    }
}
