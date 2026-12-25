# PawHome

Website bán phụ kiện và đồ dùng cho chó mèo (nội thành TP.HCM) — PHP thuần MVC + MySQL (PDO) + Tailwind CSS + Alpine.js + SweetAlert2.

## Cài đặt (XAMPP, PHP 8.1+)
1. Chép hoặc clone thư mục này vào `C:\xampp\htdocs\pawhome`.
2. Copy `.env.example` thành `.env` và kiểm tra thông tin MySQL.
3. Bật Apache & MySQL.
4. Nhập cơ sở dữ liệu bằng 1 trong 2 cách:
   - Bấm đúp `database/import.bat` (hoặc chạy `php database/import.php`), **hoặc**
   - Mở `http://localhost/pawhome/database/install.php` trên trình duyệt.
5. Mở http://localhost/pawhome/ (và xem mẫu giao diện tại `/mau-giao-dien`, `/mau-giao-dien/admin`).

## Cấu trúc thư mục
Mỗi thành viên chỉ sửa trong thư mục module của mình `app/modules/<mảng>/`:
- `nentang` (TV1 – Nền tảng)
- `sanpham` (TV2 – Sản phẩm)
- `taikhoan` (TV3 – Tài khoản)
- `thanhtoan` (TV4 – Thanh toán)
- `donhang` (TV5 – Đơn & kho)
- `sauban` (TV6 – Sau bán & nội dung)
- `dinhky` (TV7 – Định kỳ & điểm)

Các file nền tảng (`app/core/`, `app/views/`, `public/assets/`, `database/`) do TV1 quản lý. Xem chi tiết tại [CONVENTIONS.md](CONVENTIONS.md).

## Git
Tạo nhánh từ `dev`, mở Pull Request vào `dev`. Cuối tuần trưởng nhóm gộp `dev` vào `main`.
