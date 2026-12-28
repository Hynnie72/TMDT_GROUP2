# TV6 – Sau bán & nội dung | PawHome

## Cập nhật 27/12/2026 theo góp ý nhóm

File `app/modules/sauban/database.sql` (PR #2, base `dev`) gồm 4 bảng: `return_requests`, `reviews`, `articles`, `restock_alerts`. Giữ cấu trúc InnoDB, utf8mb4_unicode_ci, CREATE TABLE IF NOT EXISTS theo CONVENTIONS.md. Không sửa module khác.

- **Đánh giá:** `images JSON DEFAULT NULL`, chỉ nhận mảng JSON đường dẫn ảnh đã xác thực. `UNIQUE(order_item_id)` thay cho UNIQUE(user_id, product_id): một dòng hàng trong đơn chỉ đánh giá một lần; mua lại ở đơn khác vẫn được đánh giá. PHP kiểm tra chủ đơn, sản phẩm đúng với dòng đơn và đơn đã delivered/completed; rating 1–5; staff/admin ẩn đánh giá.
- **Đổi trả:** thêm ba cột nullable `refund_bank_name`, `refund_account_no`, `refund_account_name` để lưu thông tin tài khoản do khách cung cấp khi hoàn tiền qua chuyển khoản. Giữ số tài khoản dạng VARCHAR (không làm mất số 0 đầu). PHP yêu cầu đủ ba trường nếu khách chọn phương thức chuyển khoản, xác thực và giới hạn quyền xem/sửa; chỉ admin thực hiện hoàn tiền. Không đưa số TK vào log, email công khai, dữ liệu mẫu hay Git. Giữ quy tắc chủ đơn, sản phẩm, số lượng, ảnh, thời hạn 7 ngày, trạng thái đơn và phân quyền.
- **Báo có hàng lại:** `restock_alerts` theo `variant_id` vì TV5 quản lý inventory/stock_receipts theo biến thể; `user_id` tới users, lấy email từ tài khoản. `UNIQUE(user_id,variant_id)` tránh đăng ký trùng. Trạng thái `pending`, `notified`, `cancelled`. Chỉ chuyển notified và ghi notified_at khi gửi email thành công; thất bại để pending để xử lý lại. Khi đăng ký lại đưa trạng thái về pending, requested_at về thời điểm hiện tại và notified_at về NULL. Không chuyển tự động sang cancelled sau khi gửi. Phạm vi hiện tại là khách có tài khoản.
- **FAQ/Cẩm nang:** giữ FULLTEXT(title,content). PHP dùng MATCH…AGAINST kết hợp LIKE với tham số PDO (đặc biệt từ ngắn, ví dụ “bé”, “mũ”, hoặc stopword), lọc bài published và published_at <= NOW(). Escape wildcard %/_ khi tìm văn bản literal; bind riêng tham số mỗi vị trí để tránh lỗi PDO native. Chưa triển khai UI/tìm kiếm trong PR schema.
- **Email Brevo (hạn 30/12):** giữ chữ ký `send_mail(string $to,string $subject,string $html):bool`; API key lấy từ env, tuyệt đối không ghi vào Git. Test cURL nếu có, fallback HTTPS stream_context khi PHP thiếu extension cURL, bật xác thực TLS và timeout; chỉ trả true với phản hồi API thành công, kiểm thử email nhận thực tế ở hộp thử được phép. Chưa triển khai hàm ở PR schema này.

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

## Khóa ngoại tới TV2: trạng thái ngày 27/12

TV2 đã hoàn chỉnh schema tại commit `2b0180e` và đã merge **main** `4d613a3`. `products.id` và `product_variants.id` đều INT UNSIGNED, PK, InnoDB. Nhưng **dev** `bd1e5c2` chưa chứa file `app/modules/sanpham/database.sql`. PR #2 vẫn target dev. Vì vậy tạm giữ khóa ngoại logic cho reviews.product_id và restock_alerts.variant_id, kiểm tra tồn tại và đúng quan hệ trong PHP. Không tự đưa mã TV2 vào PR TV6.

Sau khi TV2 được tích hợp vào dev, xác minh schema thật qua SHOW CREATE TABLE rồi thêm hai constraint vào CREATE TABLE tương ứng trong database.sql để lần import mới có FK. Với database đã tạo bảng, kiểm tra bản ghi mồ côi trước khi ALTER, chỉ thực thi khi không còn mồ côi và constraint chưa tồn tại:

```sql
SELECT r.id FROM reviews r LEFT JOIN products p ON p.id = r.product_id WHERE p.id IS NULL;
SELECT a.id FROM restock_alerts a LEFT JOIN product_variants v ON v.id = a.variant_id WHERE v.id IS NULL;
ALTER TABLE reviews ADD CONSTRAINT fk_tv6_reviews_product
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT;
ALTER TABLE restock_alerts ADD CONSTRAINT fk_tv6_restock_variant
  FOREIGN KEY (variant_id) REFERENCES product_variants(id) ON DELETE RESTRICT;
```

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
5. Khi TV2 vào dev, thử FK với product/variant không tồn tại (phải bị từ chối), kiểm tra toàn bộ schema và test entrypoint từ XAMPP.

**Trạng thái:** đã đối chiếu tệp SQL thực tế trong PR #2 và schema TV2/TV4/TV5 bằng Git, kiểm tra tĩnh cấu trúc. Chưa chạy MariaDB/PHP trên máy thử (không có runtime); chưa xác nhận hoàn tất import, chức năng FAQ hay Brevo. Không chứa dữ liệu khách hoặc bí mật.

Tham khảo: [MariaDB JSON](https://mariadb.com/docs/server/reference/data-types/string-data-types/json), [MariaDB ALTER TABLE](https://mariadb.com/docs/server/reference/sql-statements/data-definition/alter/alter-table), [Brevo transactional email](https://developers.brevo.com/reference/send-transac-email).
