<?php
// STUB (TV6): chỉ ghi log, chưa gửi email thật
function send_mail(string $to, string $subject, string $html): bool
{
    error_log("[send_mail] $to | $subject");
    return true;
}

// STUB (TV6): gửi email thông báo khi đơn hàng đổi trạng thái (TV5 gọi ở Tuần 3)
function notify_order_status(int $orderId, string $status): bool
{
    error_log("[notify_order_status] order=$orderId | status=$status");
    return true;
}
