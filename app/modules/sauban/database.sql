-- PawHome | TV6 - Sau bán & nội dung
-- Bản chính thức thiết kế CSDL TV6 — rà soát 29/12/2026 | MariaDB 10.11 / XAMPP
-- Nền main/dev 982c978: đã tích hợp schema TV2. Dùng migration riêng nếu bảng cũ đã tồn tại.
-- Đặt tại app/modules/sauban/database.sql; importer nhóm nạp sau TV3, TV2, TV4, TV5.
-- Không chứa dữ liệu khách, DROP, CREATE DATABASE hoặc tắt FK.
-- Đã đối chiếu đầy đủ FK vật lý tới users (TV3), products/product_variants (TV2) và orders/order_items (TV4).

CREATE TABLE IF NOT EXISTS `return_requests` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int(10) UNSIGNED NOT NULL,
  `order_item_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `return_type` enum('exchange','refund') NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `reason` text NOT NULL,
  `evidence_images` JSON NOT NULL COMMENT 'JSON array đường dẫn ảnh đã xác thực',
  `fault_party` enum('undetermined','shop','customer') NOT NULL DEFAULT 'undetermined',
  `status` enum('pending','approved','rejected','received','completed','cancelled') NOT NULL DEFAULT 'pending',
  `resolution_note` text DEFAULT NULL,
  `decided_by` int(10) UNSIGNED DEFAULT NULL,
  `decided_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `refund_amount` decimal(12,0) DEFAULT NULL,
  `refunded_by` int(10) UNSIGNED DEFAULT NULL,
  `refunded_at` datetime DEFAULT NULL,
  `refund_reference` varchar(100) DEFAULT NULL,
  `refund_bank_name` varchar(150) DEFAULT NULL,
  `refund_account_no` varchar(50) DEFAULT NULL COMMENT 'Giữ số 0 ở đầu; không ghi vào log',
  `refund_account_name` varchar(150) DEFAULT NULL,
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_returns_order` (`order_id`),
  KEY `idx_returns_order_item` (`order_item_id`),
  KEY `idx_returns_user` (`user_id`),
  KEY `idx_returns_status_requested` (`status`, `requested_at`),
  KEY `idx_returns_decided_by` (`decided_by`),
  KEY `idx_returns_refunded_by` (`refunded_by`),
  UNIQUE KEY `uq_returns_refund_reference` (`refund_reference`),
  CONSTRAINT `fk_tv6_returns_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_returns_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_returns_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_returns_decider` FOREIGN KEY (`decided_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_returns_refunder` FOREIGN KEY (`refunded_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_tv6_returns_quantity` CHECK (`quantity` >= 1),
  CONSTRAINT `ck_tv6_returns_reason` CHECK (CHAR_LENGTH(TRIM(`reason`)) > 0),
  CONSTRAINT `ck_tv6_returns_images` CHECK (JSON_TYPE(`evidence_images`) = 'ARRAY' AND JSON_LENGTH(`evidence_images`) >= 1),
  CONSTRAINT `ck_tv6_returns_decision` CHECK ((`decided_by` IS NULL AND `decided_at` IS NULL) OR (`decided_by` IS NOT NULL AND `decided_at` IS NOT NULL)),
  CONSTRAINT `ck_tv6_returns_refund` CHECK (
    (`refunded_at` IS NULL AND `refunded_by` IS NULL AND `refund_reference` IS NULL)
    OR (`return_type` = 'refund' AND `status` IN ('received','completed') AND
        `refunded_at` IS NOT NULL AND `refunded_by` IS NOT NULL AND `refund_amount` IS NOT NULL AND `refund_amount` > 0 AND
        `refund_reference` IS NOT NULL AND CHAR_LENGTH(TRIM(`refund_reference`)) > 0)
  ),
  CONSTRAINT `ck_tv6_returns_refund_amount` CHECK (`refund_amount` IS NULL OR `refund_amount` >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Yêu cầu đổi trả và theo dõi hoàn tiền theo dòng đơn';

CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_item_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `images` JSON DEFAULT NULL COMMENT 'JSON array đường dẫn ảnh đã xác thực; NULL nếu không có ảnh',
  `status` enum('visible','hidden') NOT NULL DEFAULT 'visible',
  `hidden_by` int(10) UNSIGNED DEFAULT NULL,
  `hidden_at` datetime DEFAULT NULL,
  `hidden_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reviews_order_item` (`order_item_id`),
  KEY `idx_reviews_product_status` (`product_id`, `status`, `created_at`),
  KEY `idx_reviews_user` (`user_id`),
  KEY `idx_reviews_hidden_by` (`hidden_by`),
  CONSTRAINT `fk_tv6_reviews_order_item` FOREIGN KEY (`order_item_id`) REFERENCES `order_items` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_reviews_hidden_by` FOREIGN KEY (`hidden_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_tv6_reviews_rating` CHECK (`rating` BETWEEN 1 AND 5),
  CONSTRAINT `ck_tv6_reviews_images` CHECK (`images` IS NULL OR JSON_TYPE(`images`) = 'ARRAY'),
  CONSTRAINT `ck_tv6_reviews_hidden` CHECK (`status` <> 'hidden' OR (`hidden_by` IS NOT NULL AND `hidden_at` IS NOT NULL))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Đánh giá sản phẩm theo từng dòng hàng đã mua';

CREATE TABLE IF NOT EXISTS `articles` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `author_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(190) NOT NULL,
  `type` enum('guide','faq') NOT NULL,
  `category` varchar(100) NOT NULL,
  `excerpt` varchar(500) DEFAULT NULL,
  `content` longtext NOT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_articles_slug` (`slug`),
  KEY `idx_articles_author` (`author_id`),
  KEY `idx_articles_public` (`status`, `type`, `published_at`),
  KEY `idx_articles_category` (`category`),
  FULLTEXT KEY `ft_articles_search` (`title`, `content`),
  CONSTRAINT `fk_tv6_articles_author` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_tv6_articles_title` CHECK (CHAR_LENGTH(TRIM(`title`)) > 0),
  CONSTRAINT `ck_tv6_articles_slug` CHECK (CHAR_LENGTH(TRIM(`slug`)) > 0),
  CONSTRAINT `ck_tv6_articles_content` CHECK (CHAR_LENGTH(TRIM(`content`)) > 0),
  CONSTRAINT `ck_tv6_articles_publish` CHECK (`status` <> 'published' OR `published_at` IS NOT NULL)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Cẩm nang chăm sóc và câu hỏi thường gặp';

-- Đăng ký theo biến thể (SKU) vì tồn kho TV5 quản lý theo variant_id.
-- Mỗi khách một đăng ký cho mỗi biến thể; cho phép đăng ký lại sau notified/cancelled.
CREATE TABLE IF NOT EXISTS `restock_alerts` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED NOT NULL COMMENT 'FK vật lý tới product_variants.id (TV2)',
  `status` enum('pending','notified','cancelled') NOT NULL DEFAULT 'pending',
  `requested_at` datetime NOT NULL DEFAULT current_timestamp(),
  `notified_at` datetime DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_restock_user_variant` (`user_id`, `variant_id`),
  KEY `idx_restock_variant_status` (`variant_id`, `status`),
  KEY `idx_restock_status_requested` (`status`, `requested_at`),
  CONSTRAINT `fk_tv6_restock_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `fk_tv6_restock_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `ck_tv6_restock_notified` CHECK (
    (`status` = 'notified' AND `notified_at` IS NOT NULL)
    OR (`status` IN ('pending','cancelled') AND `notified_at` IS NULL)
  )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Đăng ký nhận thông báo khi có hàng lại theo biến thể';

-- Bảo đảm return_requests.order_id khớp order_items.order_id,
-- user_id khớp orders.user_id, sản phẩm khớp dòng đơn, trạng thái
-- orders.order_status IN ('delivered','completed') và delivered_at.
-- Các quy tắc liên bảng, thời hạn 7 ngày, phân quyền xử lý tại PHP service.
