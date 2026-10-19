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
            self::Online => 'Online',
            self::InPerson => 'In person',
            self::Blended => 'Blended',
        };
    }
}
