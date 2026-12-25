<?php
class HealthModel
{
    public function status(): string
    {
        try {
            Database::get()->query('SELECT 1');
            return 'Đã kết nối MySQL';
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            return 'Chưa kết nối được MySQL, hãy kiểm tra file .env';
        }
    }
}
