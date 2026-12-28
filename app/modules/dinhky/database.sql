-- PawHome / TV7 - Goi dinh ky, diem, gioi thieu va lien he
-- Đã gắn đầy đủ khóa ngoại vật lý tới users/addresses (TV3), product_variants (TV2) và orders (TV4).

CREATE TABLE IF NOT EXISTS subscriptions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    product_variant_id INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    interval_weeks TINYINT UNSIGNED NOT NULL,
    next_order_at DATETIME NOT NULL,
    payment_method ENUM('cod', 'vnpay') NOT NULL DEFAULT 'cod',
    address_id INT UNSIGNED NULL,
    discount_percent DECIMAL(5,2) NOT NULL DEFAULT 5.00,
    status ENUM('active', 'paused', 'cancelled') NOT NULL DEFAULT 'active',
    paused_at DATETIME NULL,
    cancelled_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_subscriptions_user_status (user_id, status),
    KEY idx_subscriptions_due (status, next_order_at),
    KEY idx_subscriptions_variant (product_variant_id),
    KEY idx_subscriptions_address (address_id),
    CONSTRAINT fk_subscriptions_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_subscriptions_address FOREIGN KEY (address_id)
        REFERENCES addresses(id) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_subscriptions_product_variant FOREIGN KEY (product_variant_id)
        REFERENCES product_variants(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_subscriptions_quantity CHECK (quantity > 0),
    CONSTRAINT chk_subscriptions_interval CHECK (interval_weeks IN (2, 4, 6))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS subscription_cycles (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    subscription_id INT UNSIGNED NOT NULL,
    cycle_date DATE NOT NULL,
    status ENUM('scheduled', 'order_created', 'paid', 'skipped', 'failed') NOT NULL DEFAULT 'scheduled',
    order_id INT UNSIGNED NULL,
    reminder_sent_at DATETIME NULL,
    closed_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_subscription_cycles_period (subscription_id, cycle_date),
    UNIQUE KEY uq_subscription_cycles_order (order_id),
    KEY idx_subscription_cycles_status_date (status, cycle_date),
    CONSTRAINT fk_subscription_cycles_subscription FOREIGN KEY (subscription_id)
        REFERENCES subscriptions(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_subscription_cycles_order FOREIGN KEY (order_id)
        REFERENCES orders(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS points_transactions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    points_delta INT NOT NULL,
    reason VARCHAR(255) NOT NULL,
    order_id INT UNSIGNED NULL,
    created_by INT UNSIGNED NULL,
    idempotency_key VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_points_transactions_idempotency (idempotency_key),
    KEY idx_points_transactions_user_created (user_id, created_at),
    KEY idx_points_transactions_order (order_id),
    KEY idx_points_transactions_created_by (created_by),
    CONSTRAINT fk_points_transactions_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_points_transactions_order FOREIGN KEY (order_id)
        REFERENCES orders(id) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_points_transactions_created_by FOREIGN KEY (created_by)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT chk_points_transactions_nonzero CHECK (points_delta <> 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS referral_codes (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    code VARCHAR(32) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_referral_codes_user (user_id),
    UNIQUE KEY uq_referral_codes_code (code),
    KEY idx_referral_codes_active (is_active),
    CONSTRAINT fk_referral_codes_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS referral_redemptions (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    referral_code_id INT UNSIGNED NOT NULL,
    referred_user_id INT UNSIGNED NOT NULL,
    phone_norm VARCHAR(20) NULL,
    address_hash CHAR(64) NULL,
    qualifying_order_id INT UNSIGNED NULL,
    status ENUM('pending', 'qualified', 'rewarded', 'rejected') NOT NULL DEFAULT 'pending',
    reward_points INT UNSIGNED NOT NULL DEFAULT 0,
    rewarded_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_referral_redemptions_user (referred_user_id),
    KEY idx_referral_redemptions_code_status (referral_code_id, status),
    KEY idx_referral_redemptions_order (qualifying_order_id),
    KEY idx_referral_redemptions_phone_norm (phone_norm),
    KEY idx_referral_redemptions_address_hash (address_hash),
    CONSTRAINT fk_referral_redemptions_code FOREIGN KEY (referral_code_id)
        REFERENCES referral_codes(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_referral_redemptions_user FOREIGN KEY (referred_user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_referral_redemptions_order FOREIGN KEY (qualifying_order_id)
        REFERENCES orders(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(254) NULL,
    phone VARCHAR(30) NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'in_progress', 'resolved') NOT NULL DEFAULT 'new',
    staff_note TEXT NULL,
    handled_by_user_id INT UNSIGNED NULL,
    handled_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_contact_messages_status_created (status, created_at),
    KEY idx_contact_messages_user (user_id),
    KEY idx_contact_messages_handler (handled_by_user_id),
    CONSTRAINT fk_contact_messages_user FOREIGN KEY (user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_contact_messages_handler FOREIGN KEY (handled_by_user_id)
        REFERENCES users(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
