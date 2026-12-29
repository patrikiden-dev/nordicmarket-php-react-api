<?php

declare(strict_types=1);

namespace NordicMarket\Features\Pricing;

final readonly class SekPriceCalculator
{
    // A rate outside this range is almost certainly an error.
    private const float MIN_RATE = 7.0;
    private const float MAX_RATE = 16.0;

    public function __construct(private float $rate)
    {
        if ($rate < self::MIN_RATE || $rate > self::MAX_RATE) {
            throw new ExchangeRateException("The rate $rate looks wrong, so no prices were changed.");
        }
    }

    /** Below 100 kr: whole kronor. From 100 kr: ends with 9, such as 559 kr. */
    public function fromEur(float $eur): int
    {
        $sek = $eur * $this->rate;

        return $sek < 100
            ? max(1, (int) round($sek))
            : (int) round($sek / 10) * 10 - 1;
    }
}
