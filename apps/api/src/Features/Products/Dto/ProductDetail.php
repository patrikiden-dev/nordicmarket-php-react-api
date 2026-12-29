<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products\Dto;

/** Everything the product page needs. */
final readonly class ProductDetail
{
    /**
     * @param list<string> $images
     * @param array<string, ?string> $seo
     */
    public function __construct(
        public ProductSummary $summary,
        public string $contentLocale,
        public string $sku,
        public string $description,
        public array $images,
        public int $minOrderQuantity,
        public string $warrantyCode,
        public string $shippingCode,
        public int $returnDays,
        public array $seo,
    ) {
    }

    /**
     * @param array<string, mixed> $row
     * @param list<string> $images
     */
    public static function fromRow(array $row, array $images): self
    {
        return new self(
            summary: ProductSummary::fromRow($row),
            contentLocale: (string) $row['content_locale'],
            sku: (string) $row['sku'],
            description: (string) $row['description'],
            images: $images,
            minOrderQuantity: (int) $row['min_order_quantity'],
            warrantyCode: (string) $row['warranty_code'],
            shippingCode: (string) $row['shipping_code'],
            returnDays: (int) $row['return_days'],
            seo: [
                'title' => $row['meta_title'] ?? $row['title'],
                'description' => $row['meta_description'],
                'ogTitle' => $row['og_title'] ?? $row['meta_title'] ?? $row['title'],
                'ogDescription' => $row['og_description'] ?? $row['meta_description'],
                'ogImage' => $row['og_image'] ?? $images[0] ?? null,
            ],
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        $data = get_object_vars($this);
        unset($data['summary']);

        // Same fields as in the list, plus the extra ones.
        return [...get_object_vars($this->summary), ...$data];
    }
}
