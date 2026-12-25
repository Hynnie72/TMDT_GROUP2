-- =====================================================================
-- MODULE: THANH TOÁN (TV4)
-- Bao gồm: Mã giảm giá, Giỏ hàng, Đơn hàng, Chi tiết đơn hàng, Giao dịch VNPay
-- Tương thích: MySQL 8.0 / MariaDB 10.4+ (XAMPP)
-- =====================================================================

-- 1. Bảng mã giảm giá (Coupons)
CREATE TABLE IF NOT EXISTS coupons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL UNIQUE COMMENT 'Mã nhập lúc thanh toán, VD: PAW10',
    name VARCHAR(150) NOT NULL COMMENT 'Tên chương trình khuyến mãi',
    discount_type ENUM('percent', 'fixed') NOT NULL DEFAULT 'fixed' COMMENT 'percent: %, fixed: VND',
    discount_value DECIMAL(10, 2) NOT NULL COMMENT 'Giá trị giảm (% hoặc số tiền)',
    max_discount DECIMAL(12, 0) DEFAULT NULL COMMENT 'Giảm tối đa (dùng cho loại percent)',
    min_order_value DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Đơn tối thiểu để áp dụng',
    usage_limit INT UNSIGNED DEFAULT NULL COMMENT 'Tổng lượt dùng tối đa (NULL = không giới hạn)',
    used_count INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Số lượt đã sử dụng',
    start_at DATETIME NOT NULL COMMENT 'Thời gian bắt đầu',
    end_at DATETIME NOT NULL COMMENT 'Thời gian kết thúc',
    is_active TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1: đang bật, 0: tắt',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_coupons_active_time (is_active, start_at, end_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Bảng giỏ hàng (Cart Items)
-- Hỗ trợ cả user đã đăng nhập (user_id) và khách vãng lai (session_id)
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
-- Lưu snapshot thông tin người nhận & số tiền để TV5 quản lý đơn và TV7 thống kê doanh thu chính xác
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_code VARCHAR(30) NOT NULL UNIQUE COMMENT 'Mã đơn hiển thị, VD: ORD202612260001',
    user_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới users.id (TV3)',
    recipient_name VARCHAR(120) NOT NULL,
    recipient_phone VARCHAR(20) NOT NULL,
    shipping_address TEXT NOT NULL,
    note TEXT DEFAULT NULL,

    subtotal DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Tạm tính trước giảm giá & ship',
    shipping_fee DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Phí vận chuyển',
    coupon_id INT UNSIGNED DEFAULT NULL,
    coupon_code VARCHAR(50) DEFAULT NULL COMMENT 'Snapshot mã giảm giá lúc đặt',
    discount_amount DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Số tiền được giảm',
    total_amount DECIMAL(12, 0) NOT NULL DEFAULT 0 COMMENT 'Tổng tiền khách phải trả',

    payment_method ENUM('cod', 'vnpay') NOT NULL DEFAULT 'cod',
    payment_status ENUM('unpaid', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'unpaid',
    order_status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_orders_user (user_id),
    INDEX idx_orders_status (order_status, payment_status),
    INDEX idx_orders_created (created_at),
    CONSTRAINT fk_orders_coupon
        FOREIGN KEY (coupon_id) REFERENCES coupons(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bảng chi tiết đơn hàng (Order Items)
-- Lưu snapshot tên sản phẩm, kích cỡ/biến thể và đơn giá tại thời điểm mua
CREATE TABLE IF NOT EXISTS order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED DEFAULT NULL COMMENT 'Khóa ngoại logic tới products.id (TV2)',
    variant_id INT UNSIGNED NOT NULL COMMENT 'Khóa ngoại logic tới product_variants.id (TV2)',
    product_name VARCHAR(255) NOT NULL,
    variant_label VARCHAR(100) DEFAULT NULL COMMENT 'VD: Cỡ M / Gói 2kg',
    unit_price DECIMAL(12, 0) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    line_total DECIMAL(12, 0) NOT NULL,

    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_variant (variant_id),
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Bảng giao dịch thanh toán (Payment Transactions - dùng cho VNPay & đối soát)
CREATE TABLE IF NOT EXISTS payment_transactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    provider ENUM('vnpay', 'cod') NOT NULL DEFAULT 'vnpay',
    txn_ref VARCHAR(100) NOT NULL UNIQUE COMMENT 'vnp_TxnRef gửi sang VNPay',
    provider_txn_no VARCHAR(100) DEFAULT NULL COMMENT 'vnp_TransactionNo do VNPay trả về',
    amount DECIMAL(12, 0) NOT NULL,
    bank_code VARCHAR(30) DEFAULT NULL COMMENT 'vnp_BankCode',
    response_code VARCHAR(20) DEFAULT NULL COMMENT 'vnp_ResponseCode (00 = thành công)',
    status ENUM('pending', 'success', 'failed') NOT NULL DEFAULT 'pending',
    raw_response TEXT DEFAULT NULL COMMENT 'Lưu JSON phản hồi từ VNPay để tra soát',
    paid_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_payment_order (order_id),
    CONSTRAINT fk_payment_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dữ liệu mẫu mã giảm giá để cả nhóm test nhanh
INSERT IGNORE INTO coupons (code, name, discount_type, discount_value, max_discount, min_order_value, usage_limit, start_at, end_at, is_active)
VALUES
('CHAOBAN', 'Giảm 10% đơn đầu tiên', 'percent', 10.00, 50000, 150000, 100, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1),
('GIAM30K', 'Giảm thẳng 30.000đ', 'fixed', 30000.00, NULL, 250000, 50, '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1);
