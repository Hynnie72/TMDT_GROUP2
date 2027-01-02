<?php
class CatalogController extends Controller
{
    public function home(): void
    {
        $catalog = new ProductCatalog();
        $this->view('sanpham/home', [
            'title' => 'PawHome – Phụ kiện và đồ dùng chó mèo TP.HCM',
            'meta_description' => 'Khám phá phụ kiện, đồ dùng chăm sóc chó mèo, chọn đúng cỡ và giao hàng nội thành TP.HCM.',
            'categories' => $catalog->categories(),
            'featured' => $catalog->listing([], 1, 8)['products'],
            'section_nav' => [
                ['id' => 'dau-trang', 'label' => 'Trang chủ'],
                ['id' => 'nhom-hang', 'label' => 'Nhóm hàng'],
                ['id' => 'san-pham-moi', 'label' => 'Sản phẩm mới'],
                ['id' => 'cam-ket', 'label' => 'Cam kết PawHome'],
                ['id' => 'chan-trang', 'label' => 'Liên hệ & Chân trang'],
            ],
        ]);
    }

    public function index(?string $slug = null): void
    {
        $catalog = new ProductCatalog();
        $category = null;
        if ($slug !== null) {
            $category = $catalog->categoryBySlug($slug);
            if ($category === null) {
                http_response_code(404);
                $this->view('404', ['title' => 'Không tìm thấy danh mục']);
                return;
            }
        }
        $input = $_GET;
        $filters = [
            'category_id' => $category['id'] ?? null,
            'species' => $input['species'] ?? '',
            'size' => $input['size'] ?? '',
            'q' => $input['q'] ?? '',
            'sort' => $input['sort'] ?? 'newest',
            'min_price' => $input['min_price'] ?? '',
            'max_price' => $input['max_price'] ?? '',
            'in_stock' => !empty($input['in_stock']) ? '1' : '',
        ];
        $page = max(1, (int)($input['page'] ?? 1));
        $result = $catalog->listing($filters, $page);
        $this->view('sanpham/category', [
            'title' => ($category['name'] ?? 'Danh mục sản phẩm') . ' – PawHome',
            'meta_description' => $category['description'] ?? 'Danh mục phụ kiện và đồ dùng dành cho chó mèo.',
            'breadcrumbs' => [['label' => 'Trang chủ', 'url' => '/'], ['label' => $category['name'] ?? 'Danh mục']],
            'category' => $category,
            'categories' => $catalog->categories(),
            'filters' => $filters,
            'result' => $result,
        ]);
    }
    /** Trang chi tiết sản phẩm, dùng biến thể và tồn kho TV5. */
    public function detail(string $slug): void
    {
        $catalog = new ProductCatalog();
        $product = $catalog->productBySlug($slug);
        if ($product === null) {
            http_response_code(404);
            $this->view('404', ['title' => 'Không tìm thấy sản phẩm']);
            return;
        }
        $variants = $catalog->variantsForProduct((int)$product['id']);
        $this->view('sanpham/detail', [
            'title' => ($product['meta_title'] ?: $product['name']) . ' – PawHome',
            'meta_description' => $product['meta_description'] ?: ($product['short_description'] ?? ''),
            'og_image' => $product['og_image'] ?? '',
            'breadcrumbs' => [
                ['label' => 'Trang chủ', 'url' => '/'],
                ['label' => 'Danh mục', 'url' => '/danh-muc'],
                ['label' => $product['category_name'], 'url' => '/danh-muc/' . $product['category_slug']],
                ['label' => $product['name']],
            ],
            'product' => $product,
            'variants' => $variants,
            'images' => $catalog->imagesForProduct((int)$product['id']),
        ]);
    }

    /** Gợi ý tìm kiếm cho header và bộ lọc danh mục. */
    public function suggest(): void
    {
        $query = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($query) > 100) $query = mb_substr($query, 0, 100);
        $items = (new ProductCatalog())->suggestions($query);
        $this->json(['items' => $items]);
    }
}
