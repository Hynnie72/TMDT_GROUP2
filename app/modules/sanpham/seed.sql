-- PawHome TV2 - seed du lieu mau 28/12/2026
-- Chay SAU app/modules/sanpham/database.sql. KHONG tao bang, KHONG xoa du lieu.
-- Du lieu va gia la MAU de kiem thu, khong phai gia ban thuc te.
-- Anh NULL cho den khi co file anh that tren public/assets.
-- Seed co the chay lai: slug va SKU unique; neu trung se cap nhat ten tu du lieu mau.

START TRANSACTION;

-- 5 nhom hang
INSERT INTO product_categories (name,slug,description,size_guide,sort_order,is_active)
VALUES ('Vệ sinh thú cưng','ve-sinh','Cát vệ sinh, tấm lót và dụng cụ vệ sinh cho chó mèo.','Chọn cát theo khối lượng bao; chọn tấm lót theo kích thước chuồng hoặc khu vực sử dụng.',1,1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO product_categories (name,slug,description,size_guide,sort_order,is_active)
VALUES ('Vòng cổ & đi dạo','di-dao','Vòng cổ, dây dắt và yếm đi dạo.','Đo vòng cổ, vòng ngực bằng thước mềm; chọn cỡ dư 1–2 cm để thú cưng thoải mái.',2,1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO product_categories (name,slug,description,size_guide,sort_order,is_active)
VALUES ('Ổ nằm & nghỉ ngơi','nghi-ngoi','Ổ nằm, nệm và chăn cho chó mèo.','Đo chiều dài từ mũi tới gốc đuôi khi bé nằm; chọn ổ dài hơn 10–15 cm.',3,1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO product_categories (name,slug,description,size_guide,sort_order,is_active)
VALUES ('Bát ăn & phụ kiện','an-uong','Bát ăn, bình nước và phụ kiện ăn uống không gồm thức ăn.','Chọn bát theo kích thước thú cưng và nhu cầu sử dụng; tham khảo dung tích từng sản phẩm.',4,1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO product_categories (name,slug,description,size_guide,sort_order,is_active)
VALUES ('Đồ chơi & chăm sóc','do-choi-cham-soc','Đồ chơi, lược chải và dụng cụ chăm sóc lông.','Chọn đồ chơi theo kích thước miệng, không dùng món quá nhỏ dễ nuốt; dụng cụ chải tùy loại lông.',5,1)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- 30 san pham (6 san pham / 1 nhom)
INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Cát vệ sinh đất sét 5kg', 'cat-ve-sinh-dat-set-5kg', 'Cát vệ sinh đất sét 5kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Cát vệ sinh đất sét 5kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'cat ve sinh dat set 5kg', 'cat', 1, 1, 1, 5, 'Cát vệ sinh đất sét 5kg | PawHome', 'Cát vệ sinh đất sét 5kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='ve-sinh'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Cát vệ sinh đất sét 10kg', 'cat-ve-sinh-dat-set-10kg', 'Cát vệ sinh đất sét 10kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Cát vệ sinh đất sét 10kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'cat ve sinh dat set 10kg', 'cat', 1, 1, 1, 5, 'Cát vệ sinh đất sét 10kg | PawHome', 'Cát vệ sinh đất sét 10kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='ve-sinh'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Cát vệ sinh đậu nành 6L', 'cat-ve-sinh-dau-nanh-6l', 'Cát vệ sinh đậu nành 6L - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Cát vệ sinh đậu nành 6L - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'cat ve sinh dau nanh 6l', 'cat', 1, 1, 1, 5, 'Cát vệ sinh đậu nành 6L | PawHome', 'Cát vệ sinh đậu nành 6L - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='ve-sinh'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Cát vệ sinh gỗ thông 5kg', 'cat-ve-sinh-go-thong-5kg', 'Cát vệ sinh gỗ thông 5kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Cát vệ sinh gỗ thông 5kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'cat ve sinh go thong 5kg', 'cat', 1, 1, 1, 5, 'Cát vệ sinh gỗ thông 5kg | PawHome', 'Cát vệ sinh gỗ thông 5kg - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='ve-sinh'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Tấm lót vệ sinh cho chó', 'tam-lot-ve-sinh-cho', 'Tấm lót vệ sinh cho chó - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Tấm lót vệ sinh cho chó - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'tam lot ve sinh cho cho', 'dog', 1, 1, 1, 5, 'Tấm lót vệ sinh cho chó | PawHome', 'Tấm lót vệ sinh cho chó - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='ve-sinh'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Xẻng xúc cát vệ sinh', 'xeng-xuc-cat-ve-sinh', 'Xẻng xúc cát vệ sinh - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Xẻng xúc cát vệ sinh - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'xeng xuc cat ve sinh', 'cat', 0, 1, 1, 5, 'Xẻng xúc cát vệ sinh | PawHome', 'Xẻng xúc cát vệ sinh - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='ve-sinh'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Vòng cổ vải dù', 'vong-co-vai-du', 'Vòng cổ vải dù - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Vòng cổ vải dù - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'vong co vai du', 'both', 0, 1, 1, 5, 'Vòng cổ vải dù | PawHome', 'Vòng cổ vải dù - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='di-dao'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Vòng cổ phản quang', 'vong-co-phan-quang', 'Vòng cổ phản quang - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Vòng cổ phản quang - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'vong co phan quang', 'both', 0, 1, 1, 5, 'Vòng cổ phản quang | PawHome', 'Vòng cổ phản quang - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='di-dao'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Dây dắt nylon', 'day-dat-nylon', 'Dây dắt nylon - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Dây dắt nylon - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'day dat nylon', 'both', 0, 1, 1, 5, 'Dây dắt nylon | PawHome', 'Dây dắt nylon - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='di-dao'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Dây dắt tự động', 'day-dat-tu-dong', 'Dây dắt tự động - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Dây dắt tự động - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'day dat tu dong', 'dog', 0, 1, 1, 5, 'Dây dắt tự động | PawHome', 'Dây dắt tự động - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='di-dao'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Yếm ngực lưới thoáng', 'yem-nguc-luoi-thoang', 'Yếm ngực lưới thoáng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Yếm ngực lưới thoáng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'yem nguc luoi thoang', 'dog', 0, 1, 1, 5, 'Yếm ngực lưới thoáng | PawHome', 'Yếm ngực lưới thoáng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='di-dao'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Hộp đựng túi vệ sinh mang đi', 'tui-dung-tui-ve-sinh', 'Hộp đựng túi vệ sinh mang đi - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Hộp đựng túi vệ sinh mang đi - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'hop dung tui ve sinh mang di', 'dog', 0, 1, 1, 5, 'Hộp đựng túi vệ sinh mang đi | PawHome', 'Hộp đựng túi vệ sinh mang đi - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='di-dao'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Ổ nằm tròn lông mịn', 'o-nam-tron-long-min', 'Ổ nằm tròn lông mịn - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Ổ nằm tròn lông mịn - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'o nam tron long min', 'both', 0, 1, 1, 5, 'Ổ nằm tròn lông mịn | PawHome', 'Ổ nằm tròn lông mịn - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='nghi-ngoi'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Nệm nằm chống trượt', 'nem-nam-chong-truot', 'Nệm nằm chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Nệm nằm chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'nem nam chong truot', 'both', 0, 1, 1, 5, 'Nệm nằm chống trượt | PawHome', 'Nệm nằm chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='nghi-ngoi'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Chăn lông mềm thú cưng', 'chan-long-mem', 'Chăn lông mềm thú cưng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Chăn lông mềm thú cưng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'chan long mem thu cung', 'both', 0, 1, 1, 5, 'Chăn lông mềm thú cưng | PawHome', 'Chăn lông mềm thú cưng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='nghi-ngoi'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Đệm lót chuồng', 'dem-lot-chuong', 'Đệm lót chuồng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Đệm lót chuồng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'dem lot chuong', 'dog', 0, 1, 1, 5, 'Đệm lót chuồng | PawHome', 'Đệm lót chuồng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='nghi-ngoi'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Ổ nằm vải canvas', 'o-nam-vai-canvas', 'Ổ nằm vải canvas - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Ổ nằm vải canvas - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'o nam vai canvas', 'both', 0, 1, 1, 5, 'Ổ nằm vải canvas | PawHome', 'Ổ nằm vải canvas - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='nghi-ngoi'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Thảm mát mùa hè', 'tham-mat-mua-he', 'Thảm mát mùa hè - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Thảm mát mùa hè - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'tham mat mua he', 'both', 0, 1, 1, 5, 'Thảm mát mùa hè | PawHome', 'Thảm mát mùa hè - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='nghi-ngoi'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bát inox chống trượt', 'bat-inox-chong-truot', 'Bát inox chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bát inox chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'bat inox chong truot', 'both', 0, 1, 1, 5, 'Bát inox chống trượt | PawHome', 'Bát inox chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='an-uong'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bát sứ cho mèo', 'bat-su-cho-meo', 'Bát sứ cho mèo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bát sứ cho mèo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'bat su cho meo', 'cat', 0, 1, 1, 5, 'Bát sứ cho mèo | PawHome', 'Bát sứ cho mèo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='an-uong'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bát đôi thú cưng', 'bat-doi-thu-cung', 'Bát đôi thú cưng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bát đôi thú cưng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'bat doi thu cung', 'both', 0, 1, 1, 5, 'Bát đôi thú cưng | PawHome', 'Bát đôi thú cưng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='an-uong'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bình nước mang đi dạo', 'binh-nuoc-di-dao', 'Bình nước mang đi dạo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bình nước mang đi dạo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'binh nuoc mang di dao', 'dog', 0, 1, 1, 5, 'Bình nước mang đi dạo | PawHome', 'Bình nước mang đi dạo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='an-uong'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bát ăn chậm chống trượt', 'bat-an-cham', 'Bát ăn chậm chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bát ăn chậm chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'bat an cham chong truot', 'dog', 0, 1, 1, 5, 'Bát ăn chậm chống trượt | PawHome', 'Bát ăn chậm chống trượt - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='an-uong'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Thảm lót bát ăn', 'tham-lot-bat-an', 'Thảm lót bát ăn - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Thảm lót bát ăn - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'tham lot bat an', 'both', 0, 1, 1, 5, 'Thảm lót bát ăn | PawHome', 'Thảm lót bát ăn - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='an-uong'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bóng chuông cho mèo', 'bong-chuong-cho-meo', 'Bóng chuông cho mèo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bóng chuông cho mèo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'bong chuong cho meo', 'cat', 0, 1, 1, 5, 'Bóng chuông cho mèo | PawHome', 'Bóng chuông cho mèo - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='do-choi-cham-soc'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Cần câu lông vũ', 'can-cau-long-vu', 'Cần câu lông vũ - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Cần câu lông vũ - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'can cau long vu', 'cat', 0, 1, 1, 5, 'Cần câu lông vũ | PawHome', 'Cần câu lông vũ - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='do-choi-cham-soc'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Đồ chơi dây thừng', 'do-choi-day-thung', 'Đồ chơi dây thừng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Đồ chơi dây thừng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'do choi day thung', 'dog', 0, 1, 1, 5, 'Đồ chơi dây thừng | PawHome', 'Đồ chơi dây thừng - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='do-choi-cham-soc'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Bóng cao su gai', 'bong-cao-su-gai', 'Bóng cao su gai - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Bóng cao su gai - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'bong cao su gai', 'dog', 0, 1, 1, 5, 'Bóng cao su gai | PawHome', 'Bóng cao su gai - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='do-choi-cham-soc'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Lược chải lông kim mềm', 'luoc-chai-long-kim', 'Lược chải lông kim mềm - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Lược chải lông kim mềm - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'luoc chai long kim mem', 'both', 0, 1, 1, 5, 'Lược chải lông kim mềm | PawHome', 'Lược chải lông kim mềm - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='do-choi-cham-soc'
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO products (category_id,name,slug,short_description,description,primary_image,og_image,search_text,species,is_subscription_eligible,is_returnable,is_active,low_stock_threshold,meta_title,meta_description)
SELECT c.id, 'Găng tay chải lông', 'gang-tay-chai-long', 'Găng tay chải lông - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', 'Găng tay chải lông - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.', NULL, NULL, 'gang tay chai long', 'both', 0, 1, 1, 5, 'Găng tay chải lông | PawHome', 'Găng tay chải lông - sản phẩm mẫu dành cho thú cưng, dùng để kiểm thử website PawHome.'
FROM product_categories c WHERE c.slug='do-choi-cham-soc'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Cac bien the: moi san pham co it nhat 1 SKU
INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CAT_VE_SINH_DAT_SET_5KG-01','5kg',NULL,5,'kg',89000,58000,NULL,1,1
FROM products p WHERE p.slug='cat-ve-sinh-dat-set-5kg'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CAT_VE_SINH_DAT_SET_10KG-01','10kg',NULL,10,'kg',159000,103000,NULL,1,1
FROM products p WHERE p.slug='cat-ve-sinh-dat-set-10kg'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CAT_VE_SINH_DAU_NANH_6L-01','6L',NULL,NULL,NULL,119000,77000,NULL,1,1
FROM products p WHERE p.slug='cat-ve-sinh-dau-nanh-6l'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CAT_VE_SINH_GO_THONG_5KG-01','5kg',NULL,5,'kg',109000,71000,NULL,1,1
FROM products p WHERE p.slug='cat-ve-sinh-go-thong-5kg'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-TAM_LOT_VE_SINH_CHO-01','Gói 50 miếng S','S',NULL,NULL,79000,51000,NULL,1,1
FROM products p WHERE p.slug='tam-lot-ve-sinh-cho'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-TAM_LOT_VE_SINH_CHO-02','Gói 50 miếng M','M',NULL,NULL,99000,64000,NULL,1,2
FROM products p WHERE p.slug='tam-lot-ve-sinh-cho'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-XENG_XUC_CAT_VE_SINH-01','Tiêu chuẩn',NULL,NULL,NULL,29000,19000,NULL,1,1
FROM products p WHERE p.slug='xeng-xuc-cat-ve-sinh'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-VONG_CO_VAI_DU-01','S','S',NULL,NULL,45000,29000,NULL,1,1
FROM products p WHERE p.slug='vong-co-vai-du'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-VONG_CO_VAI_DU-02','M','M',NULL,NULL,55000,36000,NULL,1,2
FROM products p WHERE p.slug='vong-co-vai-du'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-VONG_CO_VAI_DU-03','L','L',NULL,NULL,65000,42000,NULL,1,3
FROM products p WHERE p.slug='vong-co-vai-du'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-VONG_CO_PHU_QUANG-01','S','S',NULL,NULL,69000,45000,NULL,1,1
FROM products p WHERE p.slug='vong-co-phan-quang'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-VONG_CO_PHU_QUANG-02','M','M',NULL,NULL,79000,51000,NULL,1,2
FROM products p WHERE p.slug='vong-co-phan-quang'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DAY_DAT_NYLON-01','1.2m',NULL,NULL,NULL,59000,38000,NULL,1,1
FROM products p WHERE p.slug='day-dat-nylon'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DAY_DAT_NYLON-02','1.8m',NULL,NULL,NULL,69000,45000,NULL,1,2
FROM products p WHERE p.slug='day-dat-nylon'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DAY_DAT_TU_DONG-01','3m',NULL,NULL,NULL,149000,97000,NULL,1,1
FROM products p WHERE p.slug='day-dat-tu-dong'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DAY_DAT_TU_DONG-02','5m',NULL,NULL,NULL,189000,123000,NULL,1,2
FROM products p WHERE p.slug='day-dat-tu-dong'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-YEM_NGUC_LUOI_THOANG-01','S','S',NULL,NULL,129000,84000,NULL,1,1
FROM products p WHERE p.slug='yem-nguc-luoi-thoang'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-YEM_NGUC_LUOI_THOANG-02','M','M',NULL,NULL,149000,97000,NULL,1,2
FROM products p WHERE p.slug='yem-nguc-luoi-thoang'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-YEM_NGUC_LUOI_THOANG-03','L','L',NULL,NULL,169000,110000,NULL,1,3
FROM products p WHERE p.slug='yem-nguc-luoi-thoang'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-TUI_DUNG_TUI_VE_SINH-01','Tiêu chuẩn',NULL,NULL,NULL,39000,25000,NULL,1,1
FROM products p WHERE p.slug='tui-dung-tui-ve-sinh'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-O_NAM_TRON_LONG_MIN-01','S','S',NULL,NULL,199000,129000,NULL,1,1
FROM products p WHERE p.slug='o-nam-tron-long-min'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-O_NAM_TRON_LONG_MIN-02','M','M',NULL,NULL,259000,168000,NULL,1,2
FROM products p WHERE p.slug='o-nam-tron-long-min'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-NEM_NAM_CHONG_TRUOT-01','M','M',NULL,NULL,169000,110000,NULL,1,1
FROM products p WHERE p.slug='nem-nam-chong-truot'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-NEM_NAM_CHONG_TRUOT-02','L','L',NULL,NULL,229000,149000,NULL,1,2
FROM products p WHERE p.slug='nem-nam-chong-truot'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CHAN_LONG_MEM-01','S','S',NULL,NULL,99000,64000,NULL,1,1
FROM products p WHERE p.slug='chan-long-mem'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CHAN_LONG_MEM-02','M','M',NULL,NULL,129000,84000,NULL,1,2
FROM products p WHERE p.slug='chan-long-mem'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DEM_LOT_CHUONG-01','M','M',NULL,NULL,139000,90000,NULL,1,1
FROM products p WHERE p.slug='dem-lot-chuong'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DEM_LOT_CHUONG-02','L','L',NULL,NULL,179000,116000,NULL,1,2
FROM products p WHERE p.slug='dem-lot-chuong'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-O_NAM_VAI_CANVAS-01','M','M',NULL,NULL,239000,155000,NULL,1,1
FROM products p WHERE p.slug='o-nam-vai-canvas'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-O_NAM_VAI_CANVAS-02','L','L',NULL,NULL,299000,194000,NULL,1,2
FROM products p WHERE p.slug='o-nam-vai-canvas'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-THAM_MAT_MUA_HE-01','S','S',NULL,NULL,129000,84000,NULL,1,1
FROM products p WHERE p.slug='tham-mat-mua-he'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-THAM_MAT_MUA_HE-02','M','M',NULL,NULL,159000,103000,NULL,1,2
FROM products p WHERE p.slug='tham-mat-mua-he'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BAT_INOX_CHONG_TRUOT-01','350ml',NULL,NULL,NULL,49000,32000,NULL,1,1
FROM products p WHERE p.slug='bat-inox-chong-truot'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BAT_INOX_CHONG_TRUOT-02','700ml',NULL,NULL,NULL,69000,45000,NULL,1,2
FROM products p WHERE p.slug='bat-inox-chong-truot'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BAT_SU_CHO_MEO-01','400ml',NULL,NULL,NULL,89000,58000,NULL,1,1
FROM products p WHERE p.slug='bat-su-cho-meo'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BAT_DOI_THU_CUNG-01','Tiêu chuẩn',NULL,NULL,NULL,119000,77000,NULL,1,1
FROM products p WHERE p.slug='bat-doi-thu-cung'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BINH_NUOC_DI_DAO-01','350ml',NULL,NULL,NULL,99000,64000,NULL,1,1
FROM products p WHERE p.slug='binh-nuoc-di-dao'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BINH_NUOC_DI_DAO-02','500ml',NULL,NULL,NULL,119000,77000,NULL,1,2
FROM products p WHERE p.slug='binh-nuoc-di-dao'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BAT_AN_CHAM-01','M','M',NULL,NULL,109000,71000,NULL,1,1
FROM products p WHERE p.slug='bat-an-cham'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BAT_AN_CHAM-02','L','L',NULL,NULL,139000,90000,NULL,1,2
FROM products p WHERE p.slug='bat-an-cham'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-THAM_LOT_BAT_AN-01','S','S',NULL,NULL,59000,38000,NULL,1,1
FROM products p WHERE p.slug='tham-lot-bat-an'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-THAM_LOT_BAT_AN-02','M','M',NULL,NULL,79000,51000,NULL,1,2
FROM products p WHERE p.slug='tham-lot-bat-an'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BONG_CHUONG_CHO_MEO-01','Bộ 3 quả',NULL,NULL,NULL,35000,23000,NULL,1,1
FROM products p WHERE p.slug='bong-chuong-cho-meo'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-CAN_CAU_LONG_VU-01','Tiêu chuẩn',NULL,NULL,NULL,39000,25000,NULL,1,1
FROM products p WHERE p.slug='can-cau-long-vu'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DO_CHOI_DAY_THUNG-01','S','S',NULL,NULL,59000,38000,NULL,1,1
FROM products p WHERE p.slug='do-choi-day-thung'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-DO_CHOI_DAY_THUNG-02','M','M',NULL,NULL,79000,51000,NULL,1,2
FROM products p WHERE p.slug='do-choi-day-thung'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BONG_CAO_SU_GAI-01','S','S',NULL,NULL,45000,29000,NULL,1,1
FROM products p WHERE p.slug='bong-cao-su-gai'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-BONG_CAO_SU_GAI-02','M','M',NULL,NULL,59000,38000,NULL,1,2
FROM products p WHERE p.slug='bong-cao-su-gai'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-LUOC_CHAI_LONG_KIM-01','Tiêu chuẩn',NULL,NULL,NULL,79000,51000,NULL,1,1
FROM products p WHERE p.slug='luoc-chai-long-kim'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

INSERT INTO product_variants (product_id,sku,variant_name,size_label,weight_value,weight_unit,price,cost_price,sale_price,is_active,sort_order)
SELECT p.id,'TV2-GANG_TAY_CHAI_LONG-01','Một cỡ',NULL,NULL,NULL,69000,45000,NULL,1,1
FROM products p WHERE p.slug='gang-tay-chai-long'
ON DUPLICATE KEY UPDATE variant_name = VALUES(variant_name);

COMMIT;

-- Kiem tra so luong (trong DB moi/chi co du lieu TV2 mong doi: 5,30,so SKU):
SELECT COUNT(*) AS so_nhom_hang FROM product_categories WHERE slug IN ('ve-sinh', 'di-dao', 'nghi-ngoi', 'an-uong', 'do-choi-cham-soc');
SELECT COUNT(*) AS so_san_pham FROM products WHERE slug IN ('cat-ve-sinh-dat-set-5kg', 'cat-ve-sinh-dat-set-10kg', 'cat-ve-sinh-dau-nanh-6l', 'cat-ve-sinh-go-thong-5kg', 'tam-lot-ve-sinh-cho', 'xeng-xuc-cat-ve-sinh', 'vong-co-vai-du', 'vong-co-phan-quang', 'day-dat-nylon', 'day-dat-tu-dong', 'yem-nguc-luoi-thoang', 'tui-dung-tui-ve-sinh', 'o-nam-tron-long-min', 'nem-nam-chong-truot', 'chan-long-mem', 'dem-lot-chuong', 'o-nam-vai-canvas', 'tham-mat-mua-he', 'bat-inox-chong-truot', 'bat-su-cho-meo', 'bat-doi-thu-cung', 'binh-nuoc-di-dao', 'bat-an-cham', 'tham-lot-bat-an', 'bong-chuong-cho-meo', 'can-cau-long-vu', 'do-choi-day-thung', 'bong-cao-su-gai', 'luoc-chai-long-kim', 'gang-tay-chai-long');
SELECT COUNT(*) AS so_bien_the FROM product_variants WHERE sku LIKE 'TV2-%';
