<?php

namespace App\Communication;

final class Channels
{
    /**
     * @return list<string>
     */
    public static function options(): array
    {
        return [
            'Sunday service',
            'WhatsApp',
            'Facebook',
            'Instagram',
            'SMS',
            'Email',
            'Notice board',
            'Radio',
            'Website',
            'Youth meeting',
            'Community meeting',
        ];
    }
}
