<?php

namespace App\Notifications\Comic;

class EventNotification extends ComicMessageNotification
{
    /**
     * @param  array<string, scalar|null>  $placeholders
     */
    public function __construct(string $title, string $body, ?string $url = null, array $placeholders = [])
    {
        parent::__construct(ComicNoticeType::Event, $title, $body, $url, $placeholders);
    }
}
