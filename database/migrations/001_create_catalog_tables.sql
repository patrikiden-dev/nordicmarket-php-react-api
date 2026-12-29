-- NordicMarket: product catalog tables (MariaDB 10.4+)
-- Select your database first. This file does not create or drop anything else.

SET NAMES utf8mb4;

-- ---------------------------------------------------------------- languages
CREATE TABLE locales (
    code        CHAR(5)      NOT NULL,               -- sv-SE, en-IE
    name        VARCHAR(50)  NOT NULL,
    currency    CHAR(3)      NOT NULL,               -- SEK, EUR
    is_default  TINYINT(1)   NOT NULL DEFAULT 0,     -- used when a translation is missing
    PRIMARY KEY (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------- brands, categories, tags
CREATE TABLE brands (
    id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name  VARCHAR(100)  NOT NULL,
    slug  VARCHAR(120)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_brands_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
    id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    code  VARCHAR(100)  NOT NULL,                    -- stable name for use in code
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE category_translations (
    category_id  INT UNSIGNED  NOT NULL,
    locale       CHAR(5)       NOT NULL,
    name         VARCHAR(100)  NOT NULL,
    slug         VARCHAR(120)  NOT NULL,
    PRIMARY KEY (category_id, locale),
    UNIQUE KEY uq_category_translations_slug (locale, slug),
    CONSTRAINT fk_category_translations_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE,
    CONSTRAINT fk_category_translations_locale FOREIGN KEY (locale) REFERENCES locales (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tags (
    id    INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    code  VARCHAR(100)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tags_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE tag_translations (
    tag_id  INT UNSIGNED  NOT NULL,
    locale  CHAR(5)       NOT NULL,
    name    VARCHAR(100)  NOT NULL,
    PRIMARY KEY (tag_id, locale),
    CONSTRAINT fk_tag_translations_tag FOREIGN KEY (tag_id) REFERENCES tags (id) ON DELETE CASCADE,
    CONSTRAINT fk_tag_translations_locale FOREIGN KEY (locale) REFERENCES locales (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------- products
-- Only facts that are the same in every language.
CREATE TABLE products (
    id                   INT UNSIGNED       NOT NULL AUTO_INCREMENT,
    category_id          INT UNSIGNED       NOT NULL,
    brand_id             INT UNSIGNED       NULL,        -- many products have no brand
    sku                  VARCHAR(50)        NOT NULL,
    thumbnail            VARCHAR(191)       NOT NULL,    -- file name only: my-product.webp
    stock                INT UNSIGNED       NOT NULL DEFAULT 0,
    min_order_quantity   SMALLINT UNSIGNED  NOT NULL DEFAULT 1,
    discount_percentage  DECIMAL(5,2)       NOT NULL DEFAULT 0.00,
    weight               DECIMAL(8,2)       NULL,        -- the source file gives no units
    width                DECIMAL(8,2)       NULL,
    height               DECIMAL(8,2)       NULL,
    depth                DECIMAL(8,2)       NULL,
    warranty_code        VARCHAR(30)        NOT NULL,    -- text comes from translation files
    shipping_code        VARCHAR(30)        NOT NULL,    -- text comes from translation files
    return_days          SMALLINT UNSIGNED  NOT NULL DEFAULT 0,  -- 0 = no returns
    created_at           TIMESTAMP          NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           TIMESTAMP          NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_sku (sku),
    UNIQUE KEY uq_products_thumbnail (thumbnail),
    KEY ix_products_category (category_id),
    KEY ix_products_brand (brand_id),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id),
    CONSTRAINT fk_products_brand FOREIGN KEY (brand_id) REFERENCES brands (id) ON DELETE SET NULL,
    CONSTRAINT ck_products_discount CHECK (discount_percentage BETWEEN 0 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_translations (
    product_id   INT UNSIGNED  NOT NULL,
    locale       CHAR(5)       NOT NULL,
    title        VARCHAR(150)  NOT NULL,
    slug         VARCHAR(180)  NOT NULL,
    description  TEXT          NOT NULL,
    PRIMARY KEY (product_id, locale),
    UNIQUE KEY uq_product_translations_slug (locale, slug),
    CONSTRAINT fk_product_translations_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
    CONSTRAINT fk_product_translations_locale FOREIGN KEY (locale) REFERENCES locales (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_prices (
    product_id  INT UNSIGNED   NOT NULL,
    currency    CHAR(3)        NOT NULL,
    amount      DECIMAL(10,2)  NOT NULL,             -- never FLOAT for money
    PRIMARY KEY (product_id, currency),
    CONSTRAINT fk_product_prices_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
    CONSTRAINT ck_product_prices_currency CHECK (currency IN ('EUR', 'SEK')),
    CONSTRAINT ck_product_prices_amount CHECK (amount >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- og:url and twitter:card are not stored: the URL is built from domain + locale
-- + slug, and the card type is the same on every page.
CREATE TABLE product_seo (
    product_id        INT UNSIGNED  NOT NULL,
    locale            CHAR(5)       NOT NULL,
    meta_title        VARCHAR(70)   NOT NULL,
    meta_description  VARCHAR(170)  NOT NULL,
    og_title          VARCHAR(100)  NULL,            -- NULL = use meta_title
    og_description    VARCHAR(200)  NULL,            -- NULL = use meta_description
    og_image          VARCHAR(191)  NULL,            -- NULL = use the first product image
    PRIMARY KEY (product_id, locale),
    CONSTRAINT fk_product_seo_translation FOREIGN KEY (product_id, locale)
        REFERENCES product_translations (product_id, locale) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_images (
    id          INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    product_id  INT UNSIGNED      NOT NULL,
    position    TINYINT UNSIGNED  NOT NULL,
    file_name   VARCHAR(191)      NOT NULL,          -- my-product-1.webp
    PRIMARY KEY (id),
    UNIQUE KEY uq_product_images_position (product_id, position),
    UNIQUE KEY uq_product_images_file (file_name),
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE product_tags (
    product_id  INT UNSIGNED  NOT NULL,
    tag_id      INT UNSIGNED  NOT NULL,
    PRIMARY KEY (product_id, tag_id),
    KEY ix_product_tags_tag (tag_id),
    CONSTRAINT fk_product_tags_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
    CONSTRAINT fk_product_tags_tag FOREIGN KEY (tag_id) REFERENCES tags (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------ reviews
CREATE TABLE reviewers (
    id     INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name   VARCHAR(100)  NOT NULL,
    email  VARCHAR(191)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_reviewers_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE reviews (
    id           INT UNSIGNED      NOT NULL AUTO_INCREMENT,
    product_id   INT UNSIGNED      NOT NULL,
    reviewer_id  INT UNSIGNED      NOT NULL,
    rating       TINYINT UNSIGNED  NOT NULL,
    comment      TEXT              NOT NULL,
    created_at   DATETIME          NOT NULL DEFAULT CURRENT_TIMESTAMP,   -- UTC
    PRIMARY KEY (id),
    KEY ix_reviews_product (product_id),
    KEY ix_reviews_reviewer (reviewer_id),
    CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products (id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_reviewer FOREIGN KEY (reviewer_id) REFERENCES reviewers (id) ON DELETE CASCADE,
    CONSTRAINT ck_reviews_rating CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
