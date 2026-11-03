<?php

namespace App\Comic\Payments\Gateway;

use InvalidArgumentException;

class GatewayRegistry
{
    public function __construct(
        private MpesaOrderDriver $mpesa,
        private CardOrderDriver $card,
        private ManualOrderDriver $manual,
        private FakeOrderDriver $fake,
    ) {}

    public function get(string $driver): ComicOrderDriver
    {
        return match ($driver) {
            'mpesa' => $this->mpesa,
            'card' => $this->card,
            'manual' => $this->manual,
            'fake' => $this->fake,
            default => throw new InvalidArgumentException(__('That payment method is not available.')),
        };
    }

    /**
     * @return list<ComicOrderDriver>
     */
    public function enabled(): array
    {
        return array_values(array_filter(
            [$this->mpesa, $this->card, $this->manual, $this->fake],
            fn (ComicOrderDriver $driver) => $driver->enabled(),
        ));
    }
}
