-- =====================================================================
-- MODULE: THANH TOÁN (TV4)
-- Bao gồm: coupons, coupon_usages, cart_items, orders, order_items, payment_transactions
-- Tương thích: MySQL 8.0 / MariaDB 10.4+ (XAMPP)
-- =====================================================================

-- 1. Bảng mã giảm giá (Coupons)
CREATE TABLE IF NOT EXISTS coupons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE COMMENT 'Mã nhập lúc thanh toán, VD: CHAOBAN',
    name VARCHAR(150) NOT NULL COMMENT 'Tên chương trình khuyến mãi',
    category_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới product_categories.id (NULL = áp dụng toàn shop)',
    discount_type ENUM('percent', 'fixed') NOT NULL DEFAULT 'fixed' COMMENT 'percent: %, fixed: VND',
    discount_value DECIMAL(10, 2) NOT NULL COMMENT 'Giá trị giảm (% hoặc số tiền)',
    max_discount DECIMAL(12, 0) DEFAULT NULL COMMENT 'Giảm tối đa (dùng cho loại percent)',
    min_order_value DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Đơn tối thiểu để áp dụng',
    is_welcome TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1: chỉ áp dụng cho đơn đầu tiên của khách',
    usage_limit INT UNSIGNED DEFAULT NULL COMMENT 'Tổng lượt dùng tối đa (NULL = không giới hạn)',
    per_user_limit INT UNSIGNED DEFAULT 1 COMMENT 'Số lượt tối đa mỗi tài khoản (NULL = không giới hạn)',
    used_count INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Số lượt đã sử dụng',
    start_at DATETIME NOT NULL COMMENT 'Thời gian bắt đầu',
    end_at DATETIME NOT NULL COMMENT 'Thời gian kết thúc',
    is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: đang bật, 0: tắt',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_coupons_active_time (is_active, start_at, end_at),
    INDEX idx_coupons_category (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng giỏ hàng (Cart Items)
CREATE TABLE IF NOT EXISTS cart_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới users.id (TV3)',
    session_id VARCHAR(128) DEFAULT NULL COMMENT 'PHP session_id cho khách chưa đăng nhập',
    variant_id INT UNSIGNED NOT NULL COMMENT 'Khóa ngoại logic tới product_variants.id (TV2)',
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_cart_user_variant (user_id, variant_id),
    UNIQUE KEY uq_cart_session_variant (session_id, variant_id),
    INDEX idx_cart_user (user_id),
    INDEX idx_cart_session (session_id),
    INDEX idx_cart_variant (variant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Bảng đơn hàng (Orders)
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(30) NOT NULL UNIQUE COMMENT 'Mã đơn hiển thị, VD: ORD202612260001',
    idempotency_key VARCHAR(64) DEFAULT NULL UNIQUE COMMENT 'Chống tạo trùng đơn khi gửi request lặp lại',
    user_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới users.id (TV3)',

    recipient_name VARCHAR(120) NOT NULL,
    recipient_phone VARCHAR(20) NOT NULL,
    district VARCHAR(100) DEFAULT NULL COMMENT 'Quận/Huyện giao hàng',
    shipping_address TEXT NOT NULL,
    note TEXT DEFAULT NULL,

    subtotal DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Tạm tính trước giảm giá & ship',
    shipping_fee DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Phí vận chuyển',
    coupon_id INT UNSIGNED DEFAULT NULL,
    coupon_code VARCHAR(50) DEFAULT NULL COMMENT 'Snapshot mã giảm giá lúc đặt',
    discount_amount DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Số tiền giảm từ mã giảm giá',
    points_used INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Số điểm tích lũy đã đổi',
    points_discount DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Số tiền giảm từ điểm tích lũy',
    referral_code VARCHAR(50) DEFAULT NULL COMMENT 'Mã giới thiệu áp dụng',
    referral_discount DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Số tiền giảm từ mã giới thiệu',
    total_amount DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Tổng tiền khách phải trả',

    subscription_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới đơn giao định kỳ (nếu có)',
    order_source VARCHAR(30) NOT NULL DEFAULT 'web' COMMENT 'Nguồn đơn: web, staff, subscription',
    created_by INT UNSIGNED DEFAULT NULL COMMENT 'user_id nhân viên/người tạo đơn',

    payment_method ENUM('cod', 'vnpay') NOT NULL DEFAULT 'cod',
    payment_status ENUM('unpaid', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'unpaid',
    payment_expires_at DATETIME DEFAULT NULL COMMENT 'Hạn thanh toán online (VD: VNPay 30 phút tự hủy)',
    order_status ENUM(
        'pending',
        'confirmed',
        'packing',
        'shipping',
        'delivered',
        'completed',
        'delivery_failed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',

    delivered_at DATETIME DEFAULT NULL COMMENT 'Thời điểm giao hàng thành công',
    completed_at DATETIME DEFAULT NULL COMMENT 'Thời điểm hoàn tất đơn hàng',
    cancelled_at DATETIME DEFAULT NULL COMMENT 'Thời điểm hủy đơn',
    cancel_reason TEXT DEFAULT NULL COMMENT 'Lý do hủy đơn',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_orders_user (user_id),
    INDEX idx_orders_phone (recipient_phone),
    INDEX idx_orders_status (order_status, payment_status),
    INDEX idx_orders_created (created_at),
    INDEX idx_orders_district (district),
    INDEX idx_orders_source (order_source),
    INDEX idx_orders_subscription (subscription_id),
    CONSTRAINT fk_orders_coupon
        FOREIGN KEY (coupon_id) REFERENCES coupons(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng chi tiết đơn hàng (Order Items)
CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới products.id (TV2)',
    variant_id INT UNSIGNED NOT NULL COMMENT 'Khóa ngoại logic tới product_variants.id (TV2)',
    product_name VARCHAR(255) NOT NULL,
    variant_label VARCHAR(100) DEFAULT NULL COMMENT 'VD: Cỡ M / Gói 2kg',
    unit_price DECIMAL(12, 0) NOT NULL COMMENT 'Giá bán tại thời điểm mua',
    cost_price DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Giá vốn tại thời điểm mua để tính lợi nhuận gộp',
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    line_total DECIMAL(12, 0) NOT NULL,

    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_variant (variant_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng lịch sử sử dụng mã giảm giá (Coupon Usages)
CREATE TABLE IF NOT EXISTS coupon_usages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    coupon_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới users.id (TV3)',
    order_id INT UNSIGNED NOT NULL,
    discount_amount DECIMAL(12, 0) NOT NULL DEFAULT 0,
    used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_coupon_usages_coupon_user (coupon_id, user_id),
    INDEX idx_coupon_usages_order (order_id),
    CONSTRAINT fk_coupon_usages_coupon
        FOREIGN KEY (coupon_id) REFERENCES coupons(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_coupon_usages_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Bảng giao dịch thanh toán (Payment Transactions)
CREATE TABLE IF NOT EXISTS payment_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    provider ENUM('vnpay', 'cod') NOT NULL DEFAULT 'vnpay',
    txn_ref VARCHAR(100) NOT NULL UNIQUE COMMENT 'vnp_TxnRef gửi sang VNPay',
    provider_txn_no VARCHAR(100) DEFAULT NULL COMMENT 'vnp_TransactionNo do VNPay trả về',
    amount DECIMAL(12, 0) NOT NULL,
    bank_code VARCHAR(30) DEFAULT NULL COMMENT 'vnp_BankCode',
    response_code VARCHAR(20) DEFAULT NULL COMMENT 'vnp_ResponseCode (00 = thành công)',
    status ENUM('pending', 'success', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    raw_response TEXT DEFAULT NULL COMMENT 'Lưu JSON phản hồi từ VNPay để tra soát',
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_payment_order (order_id),
    CONSTRAINT fk_payment_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
