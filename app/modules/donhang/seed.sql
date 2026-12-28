-- Dữ liệu mẫu TV5 (chạy lại được). Khớp user_id=3 (khách mẫu TV3) và SKU sản phẩm thật của TV2 (kèm cost_price).
INSERT IGNORE INTO inventory (variant_id, on_hand, held)
SELECT v.id, x.on_hand, x.held
FROM product_variants v
JOIN (
  SELECT 'TV2-CAT_VE_SINH_DAT_SET_5KG-01' AS sku, 50 AS on_hand, 2 AS held
  UNION ALL SELECT 'TV2-CAT_VE_SINH_DAT_SET_10KG-01', 30, 0
  UNION ALL SELECT 'TV2-CAT_VE_SINH_DAU_NANH_6L-01', 40, 0
) x ON x.sku = v.sku;

INSERT IGNORE INTO orders (order_code, user_id, recipient_name, recipient_phone, shipping_address, subtotal, total_amount, payment_method, payment_status, order_status, delivered_at, completed_at) VALUES
('TV5-MAU-1', 3, 'Nguyễn An', '0900000001', 'Quận 1, TP.HCM', 178000, 178000, 'cod', 'unpaid', 'pending', NULL, NULL),
('TV5-MAU-2', 3, 'Trần Bình', '0900000002', 'Quận 3, TP.HCM', 159000, 159000, 'cod', 'unpaid', 'packing', NULL, NULL),
('TV5-MAU-3', 3, 'Lê Chi', '0900000003', 'Quận 7, TP.HCM', 119000, 119000, 'cod', 'paid', 'delivered', NOW(), NULL),
('TV5-MAU-4', 3, 'Phạm Dũng', '0900000004', 'Thủ Đức, TP.HCM', 89000, 89000, 'cod', 'paid', 'completed', NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 3 DAY);

INSERT INTO order_items (order_id, product_id, variant_id, product_name, variant_label, unit_price, cost_price, quantity, line_total)
SELECT o.id, p.id, v.id, p.name, v.variant_name, v.price, v.cost_price, x.q, v.price * x.q
FROM orders o
JOIN (
  SELECT 'TV5-MAU-1' AS c, 'TV2-CAT_VE_SINH_DAT_SET_5KG-01' AS sku, 2 AS q
  UNION ALL SELECT 'TV5-MAU-2', 'TV2-CAT_VE_SINH_DAT_SET_10KG-01', 1
  UNION ALL SELECT 'TV5-MAU-3', 'TV2-CAT_VE_SINH_DAU_NANH_6L-01', 1
  UNION ALL SELECT 'TV5-MAU-4', 'TV2-CAT_VE_SINH_DAT_SET_5KG-01', 1
) x ON x.c = o.order_code
JOIN product_variants v ON v.sku = x.sku
JOIN products p ON p.id = v.product_id
WHERE NOT EXISTS (SELECT 1 FROM order_items i WHERE i.order_id = o.id);

INSERT IGNORE INTO order_fulfillment (order_id, stock_state)
SELECT id, IF(order_status = 'pending', 'held', 'deducted') FROM orders WHERE order_code LIKE 'TV5-MAU-%';
