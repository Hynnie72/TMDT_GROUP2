<?php
/** TV2 - Các truy vấn chỉ-đọc cho trang chủ và danh mục. */
class ProductCatalog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::get();
    }

    public function categories(): array
    {
        $sql = "SELECT c.id, c.name, c.slug, c.description, c.image,
                       (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id AND p.is_active = 1) AS product_count
                FROM product_categories c WHERE c.is_active = 1
                ORDER BY c.sort_order ASC, c.name ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function categoryBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, slug, description FROM product_categories WHERE slug = :slug AND is_active = 1 LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }

    /** Giá thấp nhất của biến thể đang kích hoạt; chưa phải dữ liệu tồn kho của TV5. */
    private function priceSql(): string
    {
        return "(SELECT MIN(CASE
                       WHEN v.sale_price IS NOT NULL
                        AND (v.sale_start_at IS NULL OR v.sale_start_at <= NOW())
                        AND (v.sale_end_at IS NULL OR v.sale_end_at >= NOW())
                       THEN v.sale_price ELSE v.price END)
                    FROM product_variants v
                    WHERE v.product_id = p.id AND v.is_active = 1)";
    }

    public function listing(array $filters, int $page = 1, int $perPage = 12): array
    {
        $where = ['p.is_active = 1', 'c.is_active = 1',
                  'EXISTS (SELECT 1 FROM product_variants av WHERE av.product_id = p.id AND av.is_active = 1)'];
        $params = [];
        if (!empty($filters['category_id'])) {
            $where[] = 'p.category_id = :category_id';
            $params['category_id'] = (int)$filters['category_id'];
        }
        if (in_array($filters['species'] ?? '', ['dog', 'cat'], true)) {
            $where[] = '(p.species = :species OR p.species = \'both\')';
            $params['species'] = $filters['species'];
        }
        $query = trim((string)($filters['q'] ?? ''));
        if ($query !== '') {
            $escaped = addcslashes(mb_substr($query, 0, 100), '\\%_');
            $where[] = "(p.search_text LIKE :search_term ESCAPE '\\\\' OR p.name LIKE :name_term ESCAPE '\\\\')";
            $params['search_term'] = '%' . $escaped . '%';
            $params['name_term'] = '%' . $escaped . '%';
        }
        $size = trim((string)($filters['size'] ?? ''));
        if ($size !== '') {
            $where[] = 'EXISTS (SELECT 1 FROM product_variants sv WHERE sv.product_id = p.id AND sv.is_active = 1 AND sv.size_label = :size_label)';
            $params['size_label'] = mb_substr($size, 0, 50);
        }
        if (!empty($filters['in_stock'])) {
            $where[] = 'EXISTS (SELECT 1 FROM product_variants iv JOIN inventory inv ON inv.variant_id = iv.id WHERE iv.product_id = p.id AND iv.is_active = 1 AND (inv.on_hand - inv.held) > 0)';
        }
        $priceSql = $this->priceSql();
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $where[] = "$priceSql >= :min_price";
            $params['min_price'] = max(0, (int)$filters['min_price']);
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $where[] = "$priceSql <= :max_price";
            $params['max_price'] = max(0, (int)$filters['max_price']);
        }
        $from = ' FROM products p JOIN product_categories c ON c.id = p.category_id WHERE ' . implode(' AND ', $where);
        $countStmt = $this->db->prepare('SELECT COUNT(*)' . $from);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $pages = max(1, (int)ceil($total / $perPage));
        $page = min(max(1, $page), $pages);
        $offset = ($page - 1) * $perPage;
        $sort = match ($filters['sort'] ?? 'newest') {
            'price_asc' => 'min_price ASC, p.id DESC',
            'price_desc' => 'min_price DESC, p.id DESC',
            'name' => 'p.name ASC, p.id ASC',
            default => 'p.created_at DESC, p.id DESC',
        };
        $sql = 'SELECT p.id, p.name, p.slug, p.short_description, p.primary_image, p.species,
                       c.name AS category_name, c.slug AS category_slug, ' . $priceSql . ' AS min_price'
                . $from . ' ORDER BY ' . $sort . ' LIMIT :limit OFFSET :offset';
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return ['products' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages];
    }
}
