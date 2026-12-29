<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products\Dto;

/** Amounts are whole cents or öre: 49.99 EUR is 4999. */
final readonly class Price
{
    private function __construct(
        public int $amount,
        public int $originalAmount,
        public float $discountPercentage,
        public string $currency,
    ) {
    }

    public static function fromDecimal(string $amount, string $currency, float $discountPercentage): self
    {
        $original = (int) round((float) $amount * 100);

        return new self(
            amount: (int) round($original * (100 - $discountPercentage) / 100),
            originalAmount: $original,
            discountPercentage: $discountPercentage,
            currency: $currency,
        );
    }
}
