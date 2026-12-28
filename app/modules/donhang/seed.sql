-- Dữ liệu mẫu TV5 (chạy lại được). Variant 1-3 cần khớp sản phẩm của TV2.
INSERT IGNORE INTO inventory (variant_id, on_hand, held) VALUES (1,50,2),(2,30,0),(3,40,0);
INSERT IGNORE INTO orders (order_code, user_id, recipient_name, recipient_phone, shipping_address, subtotal, total_amount, payment_method, payment_status, order_status, delivered_at, completed_at) VALUES
('TV5-MAU-1', 1, 'Nguyễn An', '0900000001', 'Quận 1, TP.HCM', 240000, 240000, 'cod', 'unpaid', 'pending', NULL, NULL),
('TV5-MAU-2', 1, 'Trần Bình', '0900000002', 'Quận 3, TP.HCM', 85000, 85000, 'cod', 'unpaid', 'packing', NULL, NULL),
('TV5-MAU-3', 1, 'Lê Chi', '0900000003', 'Quận 7, TP.HCM', 70000, 70000, 'cod', 'paid', 'delivered', NOW(), NULL),
('TV5-MAU-4', 1, 'Phạm Dũng', '0900000004', 'Thủ Đức, TP.HCM', 120000, 120000, 'cod', 'paid', 'completed', NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 3 DAY);
INSERT INTO order_items (order_id, product_id, variant_id, product_name, variant_label, unit_price, cost_price, quantity, line_total)
SELECT o.id, x.v, x.v, x.n, x.l, x.p, 0, x.q, x.p*x.q FROM orders o JOIN (
  SELECT 'TV5-MAU-1' c, 1 v, 'Hạt cho mèo' n, '1kg' l, 120000 p, 2 q UNION ALL SELECT 'TV5-MAU-2', 2, 'Dây dắt chó', 'M', 85000, 1
  UNION ALL SELECT 'TV5-MAU-3', 3, 'Cát vệ sinh', '5L', 70000, 1 UNION ALL SELECT 'TV5-MAU-4', 1, 'Hạt cho mèo', '1kg', 120000, 1
) x ON x.c = o.order_code WHERE NOT EXISTS (SELECT 1 FROM order_items i WHERE i.order_id = o.id);
INSERT IGNORE INTO order_fulfillment (order_id, stock_state)
SELECT id, IF(order_status='pending','held','deducted') FROM orders WHERE order_code LIKE 'TV5-MAU-%';
