# PawHome

Website bán phụ kiện và đồ dùng cho chó mèo (nội thành TP.HCM) — PHP thuần MVC + MySQL (PDO) + Tailwind CSS + Alpine.js + SweetAlert2.

## Cài đặt (XAMPP khuyến nghị PHP 8.2 / 8.3)
1. Đặt hoặc tạo Junction thư mục dự án vào `C:\xampp\htdocs\pawhome`.
2. Copy `.env.example` thành `.env` và kiểm tra `DB_HOST`, `DB_PORT` (`3306` mặc định hoặc `3307` nếu đổi cổng), `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Bật **Apache** & **MySQL** trong XAMPP.
4. Nhập cơ sở dữ liệu bằng 1 trong 2 cách:
   - Bấm đúp `database/import.bat` (hoặc chạy `php database/import.php`), **hoặc**
   - Mở `http://localhost/pawhome/database/install.php` trên trình duyệt.
5. Mở http://localhost/pawhome/ (xem mẫu giao diện tại `/mau-giao-dien`, `/mau-giao-dien/admin`).

## Tài khoản mẫu (sau khi nhập `seed.sql`)
Mật khẩu chung: **`PawHome@123`**
- Admin: `admin@pawhome.test`
- Nhân viên: `staff@pawhome.test`
- Khách hàng: `khach@pawhome.test`

*(Ghi chú TV3 – Tài khoản: đăng nhập Google cần khóa `GOOGLE_CLIENT_ID` / `GOOGLE_CLIENT_SECRET` trong `.env`; xác minh email & quên mật khẩu chờ `send_mail()` của TV6.)*

## Cấu trúc thư mục
Mỗi thành viên chỉ sửa trong thư mục module của mình `app/modules/<mảng>/`:
- `nentang` (TV1 – Nền tảng)
- `sanpham` (TV2 – Sản phẩm)
- `taikhoan` (TV3 – Tài khoản)
- `thanhtoan` (TV4 – Thanh toán)
- `donhang` (TV5 – Đơn & kho)
- `sauban` (TV6 – Sau bán & nội dung)
- `dinhky` (TV7 – Định kỳ & điểm)

Các file nền tảng (`app/core/`, `app/views/`, `public/assets/`, `database/`) do TV1 quản lý. Xem quy ước chi tiết tại [CONVENTIONS.md](CONVENTIONS.md).

## Cơ sở dữ liệu hiện tại
- **30 bảng** `InnoDB`, collation `utf8mb4_unicode_ci`, **39 khóa ngoại vật lý**.
- Thứ tự tự nạp: `taikhoan` → `sanpham` → `thanhtoan` → `donhang` → `sauban` → `dinhky` → `nentang` (`database.sql` trước, `seed.sql` sau).

## Git
Tạo nhánh từ `dev`, mở Pull Request vào `dev`. Cuối tuần trưởng nhóm gộp `dev` vào `main`.
**Không commit file `.env` lên Git.**
