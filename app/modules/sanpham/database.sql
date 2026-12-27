-- PawHome / TV2 - CSDL san pham, nhom hang, bien the va hinh anh
-- Cap nhat theo phan hoi leader ngay 26/12/2026.
-- Chay tren database test moi hoac database chua ton tai cac bang ben duoi.
-- Neu bang da ton tai, CREATE TABLE IF NOT EXISTS KHONG cap nhat cau truc bang cu.

CREATE TABLE IF NOT EXISTS product_categories (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL,
    description TEXT NULL,
    image VARCHAR(500) NULL,
    size_guide TEXT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_product_categories_slug (slug),
    KEY idx_product_categories_visible (is_active, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    short_description VARCHAR(500) NULL,
    description TEXT NULL,
    primary_image VARCHAR(500) NULL,
    og_image VARCHAR(500) NULL,
    search_text VARCHAR(500) NULL,
    species ENUM('dog','cat','both') NOT NULL DEFAULT 'both',
    min_pet_weight_kg DECIMAL(6,2) NULL,
    max_pet_weight_kg DECIMAL(6,2) NULL,
    is_subscription_eligible TINYINT(1) NOT NULL DEFAULT 0,
    is_returnable TINYINT(1) NOT NULL DEFAULT 1,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    low_stock_threshold INT UNSIGNED NOT NULL DEFAULT 5,
    meta_title VARCHAR(255) NULL,
    meta_description VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_slug (slug),
    KEY idx_products_category_active (category_id, is_active),
    KEY idx_products_species_active (species, is_active),
    KEY idx_products_search_text (search_text),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES product_categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_products_pet_weight CHECK (
        min_pet_weight_kg IS NULL OR max_pet_weight_kg IS NULL
        OR min_pet_weight_kg <= max_pet_weight_kg
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_variants (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id INT UNSIGNED NOT NULL,
    sku VARCHAR(80) NOT NULL,
    variant_name VARCHAR(120) NOT NULL,
    size_label VARCHAR(50) NULL,
    weight_value DECIMAL(8,2) NULL,
    weight_unit ENUM('g','kg') NULL,
    price DECIMAL(12,0) NOT NULL,
    cost_price DECIMAL(12,0) NOT NULL DEFAULT 0,
    sale_price DECIMAL(12,0) NULL,
    sale_start_at DATETIME NULL,
    sale_end_at DATETIME NULL,
    image VARCHAR(500) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_product_variants_sku (sku),
    KEY idx_product_variants_product_active (product_id, is_active),
    CONSTRAINT fk_product_variants_product FOREIGN KEY (product_id)
        REFERENCES products(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_variant_prices CHECK (
        price >= 0 AND cost_price >= 0
        AND (sale_price IS NULL OR (sale_price >= 0 AND sale_price < price))
    ),
    CONSTRAINT chk_variant_weight CHECK (weight_value IS NULL OR weight_value > 0),
    CONSTRAINT chk_variant_sale_dates CHECK (
        sale_start_at IS NULL OR sale_end_at IS NULL OR sale_start_at < sale_end_at
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS product_images (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    product_id INT UNSIGNED NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_product_images_product_order (product_id, sort_order),
    CONSTRAINT fk_product_images_product FOREIGN KEY (product_id)
        REFERENCES products(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
