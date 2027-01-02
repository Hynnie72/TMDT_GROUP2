<?php
/** TV2 - Admin sản phẩm / danh mục. Yêu cầu module tài khoản TV3. */
class ProductAdminController extends Controller
{
    private function db(): PDO { return Database::get(); }
    private function admin(): void { require_role('admin'); }
    private function postOnly(): void { $this->admin(); $this->requireCsrf(); }
    private function text(string $key, int $length = 255): string {
        return mb_substr(trim((string) (is_string($_POST[$key] ?? null) ? $_POST[$key] : '')), 0, $length);
    }
    private function slug(string $value): string {
        $v = str_replace(['đ','Đ'], ['d','D'], $value);
        if (class_exists('Normalizer')) $v = preg_replace('/\p{Mn}+/u', '', Normalizer::normalize($v, Normalizer::FORM_D) ?: $v) ?? $v;
        $v = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $v) ?: $v;
        return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($v)) ?? '', '-');
    }
    private function fail(Throwable $e, string $path): never {
        flash('error', $e instanceof PDOException && $e->getCode() === '23000' ? 'Tên đường dẫn / SKU bị trùng hoặc dữ liệu đang được sử dụng.' : 'Không lưu được: ' . $e->getMessage());
        $this->redirect($path);
    }
    public function products(): void {
        $this->admin();
        $id = max(0, (int)($_GET['edit'] ?? 0));
        $db = $this->db();
        $categories = $db->query('SELECT id,name,is_active FROM product_categories ORDER BY sort_order,name')->fetchAll();
        $products = $db->query('SELECT p.*, c.name AS category_name, (SELECT COUNT(*) FROM product_variants v WHERE v.product_id=p.id) AS variant_count FROM products p JOIN product_categories c ON c.id=p.category_id ORDER BY p.id DESC LIMIT 100')->fetchAll();
        $edit = null; $variants = [];
        if ($id > 0) {
            $s = $db->prepare('SELECT * FROM products WHERE id=?'); $s->execute([$id]); $edit = $s->fetch() ?: null;
            if ($edit) {
                $s=$db->prepare('SELECT v.*, i.on_hand, i.held FROM product_variants v LEFT JOIN inventory i ON i.variant_id=v.id WHERE v.product_id=? ORDER BY v.id');
                // Database thử nghiệm có inventory (TV5), không gây lỗi nếu kho chưa có bảng.
                try { $s->execute([$id]); $variants=$s->fetchAll(); }
                catch (PDOException $e) { $s=$db->prepare('SELECT v.* FROM product_variants v WHERE v.product_id=? ORDER BY v.id'); $s->execute([$id]); $variants=$s->fetchAll(); }
            }
        }
        $this->view('sanpham/admin-products', compact('products','categories','edit','variants')+['title'=>'Quản lý sản phẩm'], 'layout_admin');
    }
    public function saveProduct(): void {
        $this->postOnly();
        $id = max(0, (int)($_POST['id'] ?? 0));
        $name = $this->text('name'); $slug = $this->slug($this->text('slug') ?: $name);
        $categoryId=(int)($_POST['category_id'] ?? 0); $species=$this->text('species',10);
        $description=$this->text('description',10000); $short=$this->text('short_description',500);
        $image=$this->text('primary_image',500);
        if ($name==='' || $slug==='' || $categoryId<=0 || !in_array($species,['dog','cat','both'],true)) {
            flash('error','Cần nhập tên, nhóm hàng hợp lệ và đối tượng chó/mèo.'); $this->redirect('/admin/san-pham');
        }
        $search=$this->slug($name); $search=str_replace('-', ' ', $search);
        try {
            if ($id) {
                $s=$this->db()->prepare('UPDATE products SET name=?,slug=?,category_id=?,species=?,description=?,short_description=?,primary_image=?,search_text=? WHERE id=?');
                $s->execute([$name,$slug,$categoryId,$species,$description,$short,$image,$search,$id]);
            } else {
                $s=$this->db()->prepare('INSERT INTO products (category_id,name,slug,species,short_description,description,primary_image,search_text,is_active) VALUES (?,?,?,?,?,?,?,?,0)');
                $s->execute([$categoryId,$name,$slug,$species,$short,$description,$image,$search]);
                $id=(int)$this->db()->lastInsertId();
            }
            flash('success','Đã lưu sản phẩm. Sản phẩm mới mặc định ẩn; thêm biến thể rồi bật hiển thị.');
            $this->redirect('/admin/san-pham?edit='.$id);
        } catch (Throwable $e) { $this->fail($e,'/admin/san-pham'); }
    }
    public function toggleProduct(string $id): void {
        $this->postOnly();
        try {
            $s=$this->db()->prepare('UPDATE products SET is_active=1-is_active WHERE id=?'); $s->execute([(int)$id]);
            flash('success','Đã đổi trạng thái hiển thị sản phẩm.');
        } catch(Throwable $e) { $this->fail($e,'/admin/san-pham'); }
        $this->redirect('/admin/san-pham');
    }
    public function addVariant(string $id): void {
        $this->postOnly();
        $id=(int)$id; $sku=$this->text('sku',80); $size=$this->text('size_label',50);
        $price=filter_var($_POST['price'] ?? null,FILTER_VALIDATE_INT); $stock=filter_var($_POST['stock'] ?? null,FILTER_VALIDATE_INT);
        if($id<=0 || $sku==='' || $price===false || $price<0 || $stock===false || $stock<0) {
            flash('error','SKU, giá và số tồn phải hợp lệ.'); $this->redirect('/admin/san-pham?edit='.$id);
        }
        $db=$this->db();
        try {
            $db->beginTransaction();
            $s=$db->prepare('INSERT INTO product_variants (product_id,sku,variant_name,size_label,price,cost_price,is_active) VALUES (?,?,?,?,?,0,1)');
            $s->execute([$id,$sku,$size ?: 'Một cỡ',$size ?: null,$price]);
            $variantId=(int)$db->lastInsertId();
            // Nếu bảng inventory TV5 hiện diện, ghi tồn kho tương ứng.
            $exists=$db->query("SHOW TABLES LIKE 'inventory'")->fetchColumn();
            if ($exists) {
                $s=$db->prepare('INSERT INTO inventory (variant_id,on_hand,held) VALUES (?,?,0)'); $s->execute([$variantId,$stock]);
            }
            $db->commit(); flash('success','Đã thêm biến thể sản phẩm.');
        } catch(Throwable $e) { if($db->inTransaction()) $db->rollBack(); $this->fail($e,'/admin/san-pham?edit='.$id); }
        $this->redirect('/admin/san-pham?edit='.$id);
    }
    public function categories(): void {
        $this->admin(); $id=max(0,(int)($_GET['edit']??0));
        $categories=$this->db()->query('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) AS product_count FROM product_categories c ORDER BY c.sort_order,c.id')->fetchAll();
        $edit=null; foreach($categories as $item) if((int)$item['id']===$id) $edit=$item;
        $this->view('sanpham/admin-categories',compact('categories','edit')+['title'=>'Quản lý nhóm hàng'],'layout_admin');
    }
    public function saveCategory(): void {
        $this->postOnly(); $id=max(0,(int)($_POST['id']??0));
        $name=$this->text('name',150); $slug=$this->slug($this->text('slug',180) ?: $name);
        $description=$this->text('description',10000); $sizeGuide=$this->text('size_guide',10000);
        $order=max(0,(int)($_POST['sort_order']??0));
        if($name==='' || $slug==='') { flash('error','Tên nhóm hàng không được trống.'); $this->redirect('/admin/nhom-hang'); }
        try {
            if($id) {
                $s=$this->db()->prepare('UPDATE product_categories SET name=?,slug=?,description=?,size_guide=?,sort_order=? WHERE id=?');
                $s->execute([$name,$slug,$description,$sizeGuide,$order,$id]);
            } else {
                $s=$this->db()->prepare('INSERT INTO product_categories (name,slug,description,size_guide,sort_order,is_active) VALUES (?,?,?,?,?,0)');
                $s->execute([$name,$slug,$description,$sizeGuide,$order]);
            }
            flash('success','Đã lưu nhóm hàng (nhóm mới mặc định ẩn).');
        } catch(Throwable $e) { $this->fail($e,'/admin/nhom-hang'); }
        $this->redirect('/admin/nhom-hang');
    }
    public function toggleCategory(string $id): void {
        $this->postOnly();
        try { $s=$this->db()->prepare('UPDATE product_categories SET is_active=1-is_active WHERE id=?'); $s->execute([(int)$id]); flash('success','Đã đổi trạng thái nhóm hàng.'); }
        catch(Throwable $e) { $this->fail($e,'/admin/nhom-hang'); }
        $this->redirect('/admin/nhom-hang');
    }
}
