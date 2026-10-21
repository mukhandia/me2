<?php

namespace App\Comic\Payments\Gateway;

readonly class CheckoutResult
{
    public function __construct(
        public string $redirectUrl,
        public ?string $message = null,
    ) {}
}
