<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products\Dto;

/** The product as it is shown on a card in a list. */
final readonly class ProductSummary
{
    /** @param array{code: string, name: string, slug: string} $category */
    public function __construct(
        public int $id,
        public string $title,
        public string $slug,
        public ?string $brand,
        public array $category,
        public string $thumbnail,
        public ?Price $price,
        public Availability $availability,
        public ?float $rating,
        public int $reviewCount,
    ) {
    }

    /** @param array<string, mixed> $row */
    public static function fromRow(array $row): self
    {
        return new self(
            id: (int) $row['id'],
            title: (string) $row['title'],
            slug: (string) $row['slug'],
            brand: $row['brand'],
            category: [
                'code' => (string) $row['category_code'],
                'name' => (string) $row['category_name'],
                'slug' => (string) $row['category_slug'],
            ],
            thumbnail: (string) $row['thumbnail'],
            price: $row['amount'] === null ? null : Price::fromDecimal(
                (string) $row['amount'],
                (string) $row['currency'],
                (float) $row['discount_percentage'],
            ),
            availability: Availability::fromStock((int) $row['stock']),
            rating: $row['rating'] === null ? null : round((float) $row['rating'], 1),
            reviewCount: (int) $row['review_count'],
        );
    }
}
