-- CẢNH BÁO: Chỉ dùng nâng cấp MỘT LẦN cho CSDL cũ tạo trước ngày 27/12/2026.
-- KHÔNG chạy file này trên CSDL mới vì app/modules/dinhky/database.sql đã gồm đủ các cột bên dưới.
-- One-time migration for existing TV7 tables; run once on the PawHome database.

ALTER TABLE subscriptions
    ADD COLUMN payment_method ENUM('cod', 'vnpay') NOT NULL DEFAULT 'cod' AFTER next_order_at,
    ADD COLUMN address_id INT UNSIGNED NULL AFTER payment_method,
    ADD COLUMN discount_percent DECIMAL(5,2) NOT NULL DEFAULT 5.00 AFTER address_id,
    ADD KEY idx_subscriptions_address (address_id);

ALTER TABLE referral_redemptions
    ADD COLUMN phone_norm VARCHAR(20) NULL AFTER referred_user_id,
    ADD COLUMN address_hash CHAR(64) NULL AFTER phone_norm,
    ADD KEY idx_referral_redemptions_phone_norm (phone_norm),
    ADD KEY idx_referral_redemptions_address_hash (address_hash);

ALTER TABLE points_transactions
    ADD COLUMN created_by INT UNSIGNED NULL AFTER order_id,
    ADD KEY idx_points_transactions_created_by (created_by);
