# TV6 – Sau bán & nội dung | PawHome

## Bản cập nhật chính thức 29/12/2026

File `app/modules/sauban/database.sql` dựa trên main/dev `982c978`, gồm 4 bảng: `return_requests`, `reviews`, `articles`, `restock_alerts`. Giữ cấu trúc InnoDB, utf8mb4_unicode_ci, CREATE TABLE IF NOT EXISTS theo CONVENTIONS.md. Không sửa module khác.

- **Đánh giá:** `images JSON DEFAULT NULL`, chỉ nhận mảng JSON đường dẫn ảnh đã xác thực. `UNIQUE(order_item_id)` thay cho UNIQUE(user_id, product_id): một dòng hàng trong đơn chỉ đánh giá một lần; mua lại ở đơn khác vẫn được đánh giá. PHP kiểm tra chủ đơn, sản phẩm đúng với dòng đơn và đơn đã delivered/completed; rating 1–5; staff/admin ẩn đánh giá.
- **Đổi trả:** thêm ba cột nullable `refund_bank_name`, `refund_account_no`, `refund_account_name` để lưu thông tin tài khoản do khách cung cấp khi hoàn tiền qua chuyển khoản. Giữ số tài khoản dạng VARCHAR (không làm mất số 0 đầu). PHP yêu cầu đủ ba trường nếu khách chọn phương thức chuyển khoản, xác thực và giới hạn quyền xem/sửa; chỉ admin thực hiện hoàn tiền. Không đưa số TK vào log, email công khai, dữ liệu mẫu hay Git. Giữ quy tắc chủ đơn, sản phẩm, số lượng, ảnh, thời hạn 7 ngày, trạng thái đơn và phân quyền.
- **Báo có hàng lại:** `restock_alerts` theo `variant_id` vì TV5 quản lý inventory/stock_receipts theo biến thể; `user_id` tới users, lấy email từ tài khoản. `UNIQUE(user_id,variant_id)` tránh đăng ký trùng. Trạng thái `pending`, `notified`, `cancelled`. Chỉ chuyển notified và ghi notified_at khi gửi email thành công; thất bại để pending để xử lý lại. Khi đăng ký lại đưa trạng thái về pending, requested_at về thời điểm hiện tại và notified_at về NULL. Không chuyển tự động sang cancelled sau khi gửi. Phạm vi hiện tại là khách có tài khoản.
- **FAQ/Cẩm nang:** giữ FULLTEXT(title,content). PHP dùng MATCH…AGAINST kết hợp LIKE với tham số PDO (đặc biệt từ ngắn, ví dụ “bé”, “mũ”, hoặc stopword), lọc bài published và published_at <= NOW(). Escape wildcard %/_ khi tìm văn bản literal; bind riêng tham số mỗi vị trí để tránh lỗi PDO native. Chưa triển khai UI/tìm kiếm trong PR schema.
- **Email Brevo (hạn 30/12):** `send_mail(string $to,string $subject,string $html):bool` đã triển khai trong `functions.php`, nhận cấu hình `BREVO_API_KEY`, `MAIL_FROM`, `MAIL_FROM_NAME` từ `env()`. Dùng cURL nếu có, HTTPS stream fallback nếu thiếu cURL. HTTP 201 + messageId là Brevo chấp nhận thư, không phải xác nhận đã vào Inbox. Không log token, email, API key, HTML; không tự POST lại khi timeout.
- TV3: gọi chữ ký hiện tại cho xác minh email và quên mật khẩu. TV3 cần kiểm tra giá trị false và giữ phản hồi công khai nhất quán (không lộ tài khoản có tồn tại); cấu hình `APP_URL` phải đúng để link xác minh/reset mở được.
- `notify_order_status()` vẫn thuộc phạm vi tuần 3, chưa được triển khai gửi thông báo đơn hàng.

## Hợp đồng tích hợp cho TV5 và TV1

TV5 bản nhánh `tv5` c938230 dùng inventory(variant_id,on_hand,held) và stock_receipts(variant_id,quantity,...). Sau khi nhập kho thành công và COMMIT giao dịch, kiểm tra tồn khả dụng (on_hand - held > 0) rồi gọi luồng thông báo TV6 cho đúng variant_id. Không gửi email khi transaction nhập kho chưa commit; kiểm tra lại tồn và khóa/claim từng bản ghi khi xử lý đồng thời để tránh gửi trùng. Tích hợp PHP ở tuần 3, thống nhất cơ chế retry với TV5.

TV1 Dashboard có thể đếm:
```sql
SELECT COUNT(*) AS pending_returns FROM return_requests WHERE status = 'pending';
SELECT COUNT(*) AS pending_restock FROM restock_alerts WHERE status = 'pending';
SELECT variant_id, COUNT(*) AS waiting_customers
FROM restock_alerts WHERE status = 'pending' GROUP BY variant_id;
```
Công việc “Phiếu PDF, báo có hàng lại” hạn 11/01 (phụ thuộc phiếu nhập TV5).

## Khóa ngoại tới TV2: đã hoàn tất 29/12

Tại commit main/dev `982c978`, cả `products.id` và `product_variants.id` đều INT UNSIGNED, PK, InnoDB. Hai FK vật lý đã có trong database.sql: `fk_tv6_reviews_product` và `fk_tv6_restock_variant` (ON DELETE RESTRICT). Ghi chú "FK logic" cũ đã sửa và bổ sung mô tả của 4 bảng.

**Quan trọng:** CREATE TABLE IF NOT EXISTS không tự nâng cấp cấu trúc bảng đã tồn tại. Trên DB hiện dùng, chạy `check_schema.sql` để xem cột, index và FK (chỉ đọc thông tin schema). Nếu thiếu, sao lưu, kiểm tra orphan/trùng, phối hợp TV1 nâng cấp từng bước theo mục dưới; không dùng --fresh trên dữ liệu thật.

## Nâng cấp CSDL từ bản ngày 26/12

CREATE TABLE IF NOT EXISTS không tự thêm cột hoặc đổi UNIQUE cho bảng đã tồn tại. Nếu CSDL mới/test chưa có bảng TV6 thì chỉ dùng bản database.sql mới và importer nhóm. Nếu đã import bản cũ, sao lưu rồi chạy đúng phần migration một lần trên **CSDL thử**. Kiểm tra SHOW CREATE TABLE/SHOW INDEX trước khi áp dụng; không chạy --fresh trên dữ liệu thật. Không xóa dữ liệu tự động để giải quyết trùng lặp.

```sql
SELECT order_item_id, COUNT(*) AS cnt FROM reviews
GROUP BY order_item_id HAVING COUNT(*) > 1;
-- Nếu có kết quả, dừng và đối chiếu bản ghi; không tự xóa.
ALTER TABLE return_requests
  ADD COLUMN refund_bank_name VARCHAR(150) DEFAULT NULL,
  ADD COLUMN refund_account_no VARCHAR(50) DEFAULT NULL,
  ADD COLUMN refund_account_name VARCHAR(150) DEFAULT NULL;

ALTER TABLE reviews
  ADD COLUMN images JSON DEFAULT NULL,
  ADD CONSTRAINT ck_tv6_reviews_images CHECK (images IS NULL OR JSON_TYPE(images) = 'ARRAY'),
  ADD KEY idx_reviews_user (user_id),
  ADD UNIQUE KEY uq_reviews_order_item (order_item_id);
-- Đã có index user_id thay thế cho FK và UNIQUE mới, mới bỏ UNIQUE cũ.
ALTER TABLE reviews DROP INDEX uq_reviews_user_product;
```
Sau đó dùng importer `php database/import.php --no-seed` để tạo bảng restock_alerts nếu chưa có. Có thể giữ index order_item cũ trên DB nâng cấp; không cần drop index chỉ để đồng nhất tên. Dùng SHOW CREATE TABLE để xác minh đủ cột, UNIQUE mới và bảng mới.

## Kiểm thử nghiệm thu

1. Trên schema thử có users, orders, order_items hợp lệ, import theo thứ tự nhóm. Kiểm tra JSON đánh giá NULL/mảng hợp lệ và từ chối object/JSON lỗi; rating 0/6 bị từ chối; hai lượt đánh giá cùng order_item bị chặn, hai order_item khác của cùng user/product được phép.
2. Kiểm tra return_requests lưu được ba trường ngân hàng nullable và số tài khoản giữ số 0 đầu; kiểm tra quyền truy cập tại PHP, thời hạn đổi trả, ảnh bắt buộc.
3. Thêm hai đăng ký cùng customer/variant bị chặn; pending/new variant được đếm đúng; notified bắt buộc notified_at, failed gửi email vẫn pending; đăng ký lại reset timestamp; TV5 nhập kho đúng variant.
4. FAQ thử từ ngắn và từ dài; Brevo kiểm thử riêng cả cURL và stream fallback, xác nhận thư tới hộp thử.
5. Thử FK với product/variant không tồn tại (phải bị từ chối); kiểm tra SHOW CREATE TABLE và nhập SQL trên DB thử.

**Trạng thái:** thiết kế CSDL giữ nguyên cấu trúc main/dev đã tích hợp, đổi comment rõ nghĩa; không thay đổi module khác. MariaDB 10.11.18: import đủ database.sql của các module theo đúng thứ tự (bootstrap trên DB thử cô lập), xác minh 4 bảng/12 FK, 6 test constraint âm đều chặn đúng; seed demo nạp 2 lần không trùng. Migration từ schema feature ngày 27/12 chạy 2 lần, đủ 12 FK. Bộ test offline PHP 8.2.32: 23/23 PASS với cURL, 23/23 PASS khi vô hiệu curl_init (stream fallback). Không có API key thật trong repo; chưa xác nhận thư thực tế đến hộp thư. Không đưa dữ liệu khách/bí mật vào Git.

## Cấu hình gửi mail hợp lệ
Đặt API key của nhóm và sender đã xác minh vào file .env riêng (không commit), dùng các biến đã có trong .env.example. Không sử dụng địa chỉ mặc định no-reply@pawhome.vn nếu nhóm chưa xác nhận quyền gửi địa chỉ đó. Sender không phải email khách hàng.
- `php -l app/modules/sauban/functions.php`
- `php tests/test_brevo_offline.php curl`
- `php -d disable_functions=curl_init tests/test_brevo_offline.php stream`
Test này mô phỏng HTTP response và kiểm lựa chọn transport, không gửi email thật. Khi nhóm cấp API key/sender đã xác minh, chạy `php tests/test_brevo_live.php --send <email-test-duoc-phep>` (gửi đúng 1 thư test) và xác nhận Inbox/Spam; không chia sẻ token reset trong log hoặc ảnh. Có thể thử lại bằng `php -d disable_functions=curl_init tests/test_brevo_live.php --send <email-test-duoc-phep>` để xác nhận fallback thật, chỉ khi nhóm cho phép.

Bộ kiểm tra riêng: `check_schema.sql` chỉ đọc; `migrate_tv6_27_to_29.sql` dành riêng bản 27/12, kiểm orphan và backup trước; không chạy tự động. `tests/demo_seed_tv6.sql` chỉ cho DB demo/test đã có seed của nhóm, không phải dữ liệu nghiệp vụ thật. Không đưa file demo vào seed mặc định.

Tham khảo: [MariaDB JSON](https://mariadb.com/docs/server/reference/data-types/string-data-types/json), [MariaDB ALTER TABLE](https://mariadb.com/docs/server/reference/sql-statements/data-definition/alter/alter-table), [Brevo transactional email](https://developers.brevo.com/reference/send-transac-email).
