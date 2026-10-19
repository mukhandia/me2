<?php

namespace App\Comic\Dashboards;

class Widget
{
    /**
     * @param  list<array{label: string, value: int|float}>  $series
     */
    public function __construct(
        public string $key,
        public string $title,
        public string $state,
        public ?string $value = null,
        public ?string $detail = null,
        public ?int $progress = null,
        public array $series = [],
    ) {}

    public function ready(): bool
    {
        return $this->state === 'ready';
    }
}
