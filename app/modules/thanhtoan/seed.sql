-- =====================================================================
-- DỮ LIỆU MẪU: MODULE THANH TOÁN (TV4)
-- =====================================================================

INSERT IGNORE INTO coupons (
    code,
    name,
    category_id,
    discount_type,
    discount_value,
    max_discount,
    min_order_value,
    is_welcome,
    usage_limit,
    per_user_limit,
    start_at,
    end_at,
    is_active
) VALUES
(
    'CHAOBAN',
    'Giảm 20.000đ cho đơn đầu tiên từ 200.000đ',
    NULL,
    'fixed',
    20000.00,
    NULL,
    200000,
    1,
    1000,
    1,
    '2026-01-01 00:00:00',
    '2027-12-31 23:59:59',
    1
),
(
    'GIAM30K',
    'Giảm thẳng 30.000đ cho đơn từ 300.000đ',
    NULL,
    'fixed',
    30000.00,
    NULL,
    300000,
    0,
    200,
    2,
    '2026-01-01 00:00:00',
    '2027-12-31 23:59:59',
    1
);
