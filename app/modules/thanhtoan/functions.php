<?php
// STUB (TV4): trả về id đơn hàng, 0 = chưa tạo
function create_order(array $data): int
{
    return 0;
}

// STUB (TV4): số lượng sản phẩm hiện có trong giỏ hàng (dùng cho badge header)
function cart_count(): int
{
    return 0;
}

// STUB (TV4): thêm biến thể sản phẩm vào giỏ (TV2 gọi ở trang chi tiết sản phẩm)
function add_to_cart(int $variantId, int $qty = 1): bool
{
    return false;
}
