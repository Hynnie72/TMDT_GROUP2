# TV6 – Sau bán & nội dung | PawHome

## File nộp ngày 26/12
`app/modules/sauban/database.sql` — chạy theo importer của nhóm.
3 bảng: `return_requests` (đổi trả), `reviews` (đánh giá), `articles` (cẩm nang và FAQ).

- Theo `CONVENTIONS.md`: CREATE TABLE IF NOT EXISTS, InnoDB, utf8mb4_unicode_ci; chỉ thêm module TV6, không ghi đè module khác.
- `return_requests` dùng đúng tên bảng mà TV5 yêu cầu trong `docs/README_TV5.md` (nhánh tv5-orders-inventory fc6d930), có status pending cho dashboard.
- Đã đối chiếu `orders.id`, `order_items.id` và `orders.order_status`, `delivered_at` từ dev bd1e5c2; user_id từ pawhome.sql của TV3.
- FK vật lý tới users, orders và order_items. `reviews.product_id` là FK logic theo TV4 vì TV2 feature/tv2-sanpham daef977 hiện thiếu phần cuối CREATE TABLE products, chưa thể chốt FK vật lý. Bản TV2 cũ dùng BIGINT UNSIGNED, bản mới đang chuyển về INT UNSIGNED. Sau khi TV2 hoàn thiện cần xác nhận products.id rồi thêm FK.
- Tại PHP service: kiểm tra chủ đơn, đúng dòng đơn/sản phẩm, đã giao/hoàn tất, thời gian nhận ≤ 7 ngày, số lượng, ảnh, hàng được phép đổi trả, phân quyền staff/admin; chỉ admin hoàn tiền. Một khách chỉ đánh giá một lần trên một sản phẩm đã nhận; staff/admin ẩn đánh giá, admin quản lý cẩm nang/FAQ; chỉ bài published đã đến thời điểm xuất bản được công khai.

## Kiểm thử
1. Khi tất cả schema nhóm đã hợp nhất, sao lưu, chạy `php database/import.php --no-seed` bằng PHP/XAMPP; không dùng --fresh trên CSDL thật.
2. Dùng CSDL thử để kiểm tra 3 bảng; nhập dữ liệu thử có users/orders/order_items hợp lệ, rồi kiểm tra lỗi với user/dòng đơn không tồn tại, rating 0/6, đánh giá trùng, yêu cầu số lượng 0/ảnh rỗng, bài published thiếu published_at.
3. Kiểm thử PHP cho điều kiện liên bảng và phân quyền.

Trạng thái: đã kiểm tra tĩnh tệp SQL với cấu trúc nhóm; chưa chạy import MariaDB hoặc PHP. Cần hoàn thiện TV2 và hợp nhất các schema để kiểm thử toàn nhóm. Không chứa dữ liệu cá nhân, token, mật khẩu, hay lệnh xóa bảng.
