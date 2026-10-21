<?php

namespace App\Notifications\Comic;

class CertificationNotification extends ComicMessageNotification
{
    /**
     * @param  array<string, scalar|null>  $placeholders
     */
    public function __construct(string $title, string $body, ?string $url = null, array $placeholders = [])
    {
        parent::__construct(ComicNoticeType::Certification, $title, $body, $url, $placeholders);
    }
}
