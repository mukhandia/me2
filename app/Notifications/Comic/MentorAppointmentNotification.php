<?php

namespace App\Notifications\Comic;

class MentorAppointmentNotification extends ComicMessageNotification
{
    /**
     * @param  array<string, scalar|null>  $placeholders
     */
    public function __construct(string $title, string $body, ?string $url = null, array $placeholders = [])
    {
        parent::__construct(ComicNoticeType::MentorAppointment, $title, $body, $url, $placeholders);
    }
}
