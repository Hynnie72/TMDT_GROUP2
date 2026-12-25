# Quy ước lập trình dùng chung – PawHome

> Tài liệu hướng dẫn nhanh cho cả 7 thành viên khi làm việc trên khung MVC PawHome.

## 1. Cấu trúc module
Mỗi module `app/modules/<mảng>/` gồm:
- `routes.php`: tự nạp route (`$router->get(...)`, `$router->post(...)`).
- `menu.php`: tự nạp menu, trả về mảng các mục.
- `functions.php`: tự nạp các hàm dùng chung giữa các module.
- `database.sql`: tạo bảng (`CREATE TABLE IF NOT EXISTS ...`).
- `seed.sql` *(tùy chọn)*: dữ liệu mẫu riêng của mảng.
- `controllers/`, `models/`: tên file trùng tên class (không đặt trùng giữa các module).
- `views/`: gọi qua `$this->view('<mảng>/<tên>', $data)`.

## 2. Khai báo route & menu
```php
// routes.php
$router->get('/san-pham', [ProductController::class, 'index']);
$router->get('/san-pham/{id}', [ProductController::class, 'show']);
$router->post('/gio-hang/them', [CartController::class, 'add']);
```
```php
// menu.php — phân nhóm để không trộn menu khách và menu quản trị
return [
    ['label' => 'Sản phẩm', 'url' => '/san-pham', 'order' => 10, 'group' => 'header'],
    ['label' => 'Đơn hàng', 'url' => '/admin/don-hang', 'order' => 20, 'group' => 'staff'],
    ['label' => 'Người dùng', 'url' => '/admin/nguoi-dung', 'order' => 30, 'group' => 'admin'],
    ['label' => 'Chính sách đổi trả', 'url' => '/chinh-sach/doi-tra', 'order' => 10, 'group' => 'footer'],
];
```
Nếu không ghi `'group'`, mặc định là `'header'`. Biến `$menu` trong view giữ nguyên chỉ chứa nhóm `'header'`; `$menus` chứa đủ các nhóm.

## 3. Các helper có sẵn (`app/core/helpers.php` & `public/assets/js/app.js`)
- **URL & tài nguyên:** `url('/duong-dan')`, `asset('css/app.css')`, `current_path()`, `is_active('/san-pham')`
- **Bảo mật:**
  - `e($str)` — luôn dùng khi in dữ liệu ra view.
  - `sanitize_html($html)` — dùng khi in nội dung soạn thảo (cẩm nang, hỏi đáp, mô tả dài).
  - `csrf_field()` — đặt trong mọi `<form method="post">`.
  - `verify_csrf()` hoặc `$this->requireCsrf()` — kiểm tra CSRF ở đầu action POST.
  - Truy vấn MySQL **bắt buộc** dùng PDO Prepared Statements qua `Database::get()`.
- **Thông báo & form:** `flash('success'|'error'|'warning'|'info', 'Nội dung')`, `set_old($_POST)`, `old('ten_truong')`.
- **Frontend JS:** `pawToast(type, msg)`, `pawAlert(type, title, text)`, `pawConfirm(title, text, confirmText)`, `pawFetch(url, options)` (tự gắn `X-CSRF-TOKEN`).
- **Khác:** `env('KEY')`, `config('store.hotline')`, `format_money(120000)` → `120.000₫`, `is_post()`, `is_ajax()`.

## 4. Layout & Giao diện mẫu
- **Layout khách hàng (mặc định):** `$this->view('module/view', ['title' => '...', 'meta_description' => '...', 'og_image' => '...', 'breadcrumbs' => [...]])`
- **Ẩn thanh menu đáy trên điện thoại** (dùng cho trang chi tiết sản phẩm của TV2 để ghim nút *Thêm vào giỏ*): truyền `'hide_bottom_nav' => true`.
- **Layout nhân viên / admin:** `$this->view('module/view', $data, 'layout_admin')`
- **Render partial (không bọc layout, dùng cho Fetch API/PDF):** `$this->view('module/partial', $data, '')`
- **Trả JSON:** `$this->json(['ok' => true, 'data' => ...], 200)`
- **Xem mẫu giao diện:** mở `/mau-giao-dien` và `/mau-giao-dien/admin`.

## 5. Hàm stub dùng chung
- `taikhoan/functions.php` (TV3): `current_user()`, `is_logged_in()`, `current_role()`, `require_role()`, `log_action()`
- `sanpham/functions.php` (TV2): `get_product_categories()`
- `thanhtoan/functions.php` (TV4): `create_order()`, `cart_count()`, `add_to_cart()`
- `donhang/functions.php` (TV5): `hold_stock()`, `release_stock()`, `deduct_stock()`
- `sauban/functions.php` (TV6): `send_mail()`, `notify_order_status()`
- `dinhky/functions.php` (TV7): `add_points()`

## 6. Cơ sở dữ liệu & script nhập SQL
- Mỗi mảng đặt `database.sql` (và `seed.sql` nếu có) trong `app/modules/<mảng>/`.
- Khuyến nghị: `ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci`.
- **Thứ tự tự động nạp:** `taikhoan` → `sanpham` → `thanhtoan` → `donhang` → `sauban` → `dinhky` → `nentang` (chạy hết `database.sql` rồi mới chạy `seed.sql`).
- **Cách chạy:**
  - **Windows:** bấm đúp `database/import.bat` (chọn bình thường / `--fresh` / `--no-seed`).
  - **CLI:** `php database/import.php` (hoặc `--fresh`, `--no-seed`).
  - **Trình duyệt:** mở `http://localhost/pawhome/database/install.php` (chỉ hoạt động trên `localhost` khi `APP_DEBUG=true`).
