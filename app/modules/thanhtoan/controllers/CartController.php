<?php
/**
 * TV4 – Thanh toán: điều khiển giỏ hàng.
 *  GET  /gio-hang          : trang giỏ hàng (trả JSON nếu gọi bằng pawFetch)
 *  POST /gio-hang/them     : thêm sản phẩm   (variant_id, quantity)
 *  POST /gio-hang/cap-nhat : sửa số lượng    (variant_id, quantity; quantity = 0 → xóa)
 *  POST /gio-hang/xoa      : xóa 1 sản phẩm  (variant_id)
 *  POST /gio-hang/xoa-het  : xóa toàn bộ giỏ
 *
 * Mọi action POST nhận cả form HTML thường (csrf_field()) lẫn JSON qua pawFetch().
 */
class CartController extends Controller
{
    // GET /gio-hang
    public function index(): void
    {
        $cart = new CartService();
        $snapshot = $cart->snapshot();
        $suggestions = $cart->suggestions(8);

        if (is_ajax()) {
            $this->json([
                'ok'          => true,
                'cart'        => $snapshot,
                'suggestions' => $suggestions,
                'cart_count'  => cart_count(),
            ]);
        }

        foreach ($snapshot['notices'] as $notice) {
            flash('warning', $notice);
        }

        $this->view('thanhtoan/cart', [
            'title'            => 'Giỏ hàng – PawHome',
            'meta_description' => 'Xem lại sản phẩm, số lượng, phí giao hàng và tổng tiền trước khi thanh toán.',
            'breadcrumbs'      => [
                ['label' => 'Trang chủ', 'url' => '/'],
                ['label' => 'Giỏ hàng'],
            ],
            'cart'             => $snapshot,
            'suggestions'      => $suggestions,
            'checkout_ready'   => class_exists('CheckoutController'),
        ]);
    }

    // POST /gio-hang/them
    public function add(): void
    {
        $this->requireCsrf();
        $in = $this->input();
        $cart = new CartService();
        $result = $cart->add((int) ($in['variant_id'] ?? 0), (int) ($in['quantity'] ?? 1));

        // Form "Mua ngay" ở trang sản phẩm: chuyển thẳng tới giỏ hàng
        $redirect = !empty($in['buy_now']) && $result['ok'] ? '/gio-hang' : null;
        $this->respond($result, $cart, $redirect);
    }

    // POST /gio-hang/cap-nhat
    public function update(): void
    {
        $this->requireCsrf();
        $in = $this->input();
        $cart = new CartService();
        $result = $cart->update((int) ($in['variant_id'] ?? 0), (int) ($in['quantity'] ?? 0));
        $this->respond($result, $cart, '/gio-hang');
    }

    // POST /gio-hang/xoa
    public function remove(): void
    {
        $this->requireCsrf();
        $in = $this->input();
        $cart = new CartService();
        $result = $cart->remove((int) ($in['variant_id'] ?? 0));
        $this->respond($result, $cart, '/gio-hang');
    }

    // POST /gio-hang/xoa-het
    public function clear(): void
    {
        $this->requireCsrf();
        $cart = new CartService();
        $this->respond($cart->clear(), $cart, '/gio-hang');
    }

    /**
     * Trả kết quả: JSON (kèm trạng thái giỏ & gợi ý mới) cho Fetch API,
     * hoặc flash + chuyển trang cho form HTML thường.
     */
    private function respond(array $result, CartService $cart, ?string $redirect = null): never
    {
        if (is_ajax()) {
            $this->json([
                'ok'          => $result['ok'],
                'level'       => $result['level'],
                'message'     => $result['message'],
                'cart'        => $cart->snapshot(),
                'suggestions' => $cart->suggestions(8),
                'cart_count'  => cart_count(),
            ], $result['ok'] ? 200 : 422);
        }

        flash($result['level'], $result['message']);
        if ($redirect !== null) {
            $this->redirect($redirect);
        }
        $this->back('/gio-hang');
    }

    /** Gộp dữ liệu form ($_POST) và JSON body (pawFetch gửi application/json). */
    private function input(): array
    {
        $data = $_POST;
        $contentType = strtolower($_SERVER['CONTENT_TYPE'] ?? '');
        if (str_contains($contentType, 'application/json')) {
            $json = json_decode(file_get_contents('php://input') ?: '', true);
            if (is_array($json)) {
                $data = $json + $data;
            }
        }
        return $data;
    }
}
