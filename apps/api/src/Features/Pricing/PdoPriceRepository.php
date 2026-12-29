<?php

declare(strict_types=1);

namespace NordicMarket\Features\Pricing;

use PDO;

final readonly class PdoPriceRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return array<int, float> product id => EUR price */
    public function eurPrices(): array
    {
        $rows = $this->pdo->query(
            "SELECT product_id, amount FROM product_prices WHERE currency = 'EUR' ORDER BY product_id"
        )->fetchAll(PDO::FETCH_KEY_PAIR);

        return array_map(floatval(...), $rows);
    }

    /** @param array<int, int> $prices product id => SEK price */
    public function saveSekPrices(array $prices): void
    {
        $statement = $this->pdo->prepare(
            "INSERT INTO product_prices (product_id, currency, amount) VALUES (:id, 'SEK', :amount)
             ON DUPLICATE KEY UPDATE amount = VALUES(amount)"
        );

        // All prices are saved, or none of them.
        $this->pdo->beginTransaction();

        try {
            foreach ($prices as $id => $amount) {
                $statement->execute(['id' => $id, 'amount' => $amount]);
            }

            $this->pdo->commit();
        } catch (\Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }
}
