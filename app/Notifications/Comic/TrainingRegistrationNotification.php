<?php

namespace App\Notifications\Comic;

class TrainingRegistrationNotification extends ComicMessageNotification
{
    /**
     * @param  array<string, scalar|null>  $placeholders
     */
    public function __construct(string $title, string $body, ?string $url = null, array $placeholders = [])
    {
        parent::__construct(ComicNoticeType::TrainingRegistration, $title, $body, $url, $placeholders);
    }
}
