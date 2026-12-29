<?php

declare(strict_types=1);

namespace NordicMarket\Features\Pricing\Contracts;

interface ExchangeRateProvider
{
    /** How many SEK one EUR is worth. */
    public function eurToSek(): float;
}
