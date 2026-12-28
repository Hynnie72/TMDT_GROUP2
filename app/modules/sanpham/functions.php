<?php
// TV2: dùng chung cho menu/footer trong layout của TV1.
function get_product_categories(): array
{
    try {
        return (new ProductCatalog())->categories();
    } catch (PDOException $ex) {
        // Nếu vừa cài source mà chưa import SQL, layout vẫn hiển thị được.
        error_log('[PawHome TV2] get_product_categories: ' . $ex->getMessage());
        return [];
    }
}
