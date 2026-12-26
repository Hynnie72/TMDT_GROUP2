<?php
// php app/modules/donhang/cron.php  (tự hoàn tất đơn đã giao quá 7 ngày)
require dirname(__DIR__, 2) . '/core/bootstrap.php';
echo (new DonHang())->autoComplete(), " đơn đã hoàn tất\n";
