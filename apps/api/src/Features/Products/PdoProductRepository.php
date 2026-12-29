<?php

declare(strict_types=1);

namespace NordicMarket\Features\Products;

use NordicMarket\Features\Products\Contracts\ProductRepository;
use NordicMarket\Features\Products\Dto\ProductDetail;
use NordicMarket\Features\Products\Dto\ProductSummary;
use NordicMarket\Shared\Locale\Locale;
use PDO;
use PDOStatement;

final readonly class PdoProductRepository implements ProductRepository
{
    private const string SUMMARY_COLUMNS = <<<'SQL'
        p.id, p.thumbnail, p.stock, p.discount_percentage,
        COALESCE(t.title, d.title) AS title,
        COALESCE(t.slug, d.slug) AS slug,
        b.name AS brand,
        c.code AS category_code,
        COALESCE(ct.name, cd.name) AS category_name,
        COALESCE(ct.slug, cd.slug) AS category_slug,
        COALESCE(pr.amount, pd.amount) AS amount,
        COALESCE(pr.currency, pd.currency) AS currency,
        (SELECT AVG(r.rating) FROM reviews r WHERE r.product_id = p.id) AS rating,
        (SELECT COUNT(*) FROM reviews r WHERE r.product_id = p.id) AS review_count
        SQL;

    // t, ct, pr = the language the visitor asked for (may be missing)
    // d, cd, pd = the default language, used as fallback
    private const string TABLES = <<<'SQL'
        FROM products p
        JOIN categories c ON c.id = p.category_id
        LEFT JOIN brands b ON b.id = p.brand_id
        JOIN product_translations d ON d.product_id = p.id AND d.locale = :default_locale_1
        LEFT JOIN product_translations t ON t.product_id = p.id AND t.locale = :locale_1
        JOIN category_translations cd ON cd.category_id = c.id AND cd.locale = :default_locale_2
        LEFT JOIN category_translations ct ON ct.category_id = c.id AND ct.locale = :locale_2
        LEFT JOIN product_prices pd ON pd.product_id = p.id AND pd.currency = :default_currency
        LEFT JOIN product_prices pr ON pr.product_id = p.id AND pr.currency = :currency
        SQL;

    public function __construct(private PDO $pdo)
    {
    }

    public function findAll(Locale $locale, int $limit, int $offset): array
    {
        $statement = $this->pdo->prepare(
            'SELECT ' . self::SUMMARY_COLUMNS . ' ' . self::TABLES . ' ORDER BY p.id LIMIT :limit OFFSET :offset'
        );
        $this->bindLocale($statement, $locale);
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->bindValue('offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return array_map(ProductSummary::fromRow(...), $statement->fetchAll());
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
    }

    public function findBySlug(string $slug, Locale $locale): ?ProductDetail
    {
        $id = $this->findIdBySlug($slug, $locale);

        if ($id === null) {
            return null;
        }

        $statement = $this->pdo->prepare(
            'SELECT ' . self::SUMMARY_COLUMNS . ',
                p.sku, p.min_order_quantity, p.warranty_code, p.shipping_code, p.return_days,
                COALESCE(t.locale, d.locale) AS content_locale,
                COALESCE(t.description, d.description) AS description,
                s.meta_title, s.meta_description, s.og_title, s.og_description, s.og_image
            ' . self::TABLES . '
            LEFT JOIN product_seo s ON s.product_id = p.id AND s.locale = COALESCE(t.locale, d.locale)
            WHERE p.id = :id'
        );
        $this->bindLocale($statement, $locale);
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch();

        return $row === false ? null : ProductDetail::fromRow($row, $this->findImages($id));
    }

    private function findIdBySlug(string $slug, Locale $locale): ?int
    {
        // Accept the English slug too, and prefer a match in the visitor's language.
        $statement = $this->pdo->prepare(
            'SELECT product_id
               FROM product_translations
              WHERE slug = :slug AND locale IN (:locale, :default_locale)
              ORDER BY CASE WHEN locale = :preferred_locale THEN 0 ELSE 1 END
              LIMIT 1'
        );
        $statement->execute([
            'slug' => $slug,
            'locale' => $locale->value,
            'default_locale' => Locale::DEFAULT->value,
            'preferred_locale' => $locale->value,
        ]);
        $id = $statement->fetchColumn();

        return $id === false ? null : (int) $id;
    }

    /** @return list<string> */
    private function findImages(int $productId): array
    {
        $statement = $this->pdo->prepare(
            'SELECT file_name FROM product_images WHERE product_id = :id ORDER BY position'
        );
        $statement->execute(['id' => $productId]);

        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    private function bindLocale(PDOStatement $statement, Locale $locale): void
    {
        // Each placeholder may be used only once per query, so they are numbered.
        $statement->bindValue('locale_1', $locale->value);
        $statement->bindValue('locale_2', $locale->value);
        $statement->bindValue('default_locale_1', Locale::DEFAULT->value);
        $statement->bindValue('default_locale_2', Locale::DEFAULT->value);
        $statement->bindValue('currency', $locale->currency());
        $statement->bindValue('default_currency', Locale::DEFAULT->currency());
    }
}
