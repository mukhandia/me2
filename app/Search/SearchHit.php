<?php

namespace App\Search;

final class SearchHit
{
    public function __construct(
        public string $type,
        public string $typeLabel,
        public string $title,
        public string $excerpt,
        public ?string $url,
    ) {}
}
