<?php

namespace App\Enums\Learning;

enum DeliveryMode: string
{
    case Online = 'online';
    case InPerson = 'in_person';
    case Blended = 'blended';

    public function label(): string
    {
        return match ($this) {
            self::Online => __('Online'),
            self::InPerson => __('In person'),
            self::Blended => __('Blended'),
        };
    }
}
