<?php
declare(strict_types=1);

final class AdminController {
    private function guard(): void { Auth::requireAdmin(); }
    private function uploadImage(string $field, ?string $current = null): ?string {
        if (empty($_FILES[$field]['tmp_name']) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $current;
        $file = $_FILES[$field];
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 3 * 1024 * 1024) throw new RuntimeException('Gambar gagal diunggah atau ukurannya melebihi 3 MB.');
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($extensions[$mime])) throw new RuntimeException('Gunakan gambar JPG, PNG, atau WebP.');
        $directory = dirname(__DIR__, 2) . '/public/uploads/products';
        if (!is_dir($directory)) mkdir($directory, 0755, true);
        $name = bin2hex(random_bytes(16)) . '.' . $extensions[$mime]; $target = $directory . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $target)) throw new RuntimeException('Gambar tidak dapat disimpan.');
        if ($current && str_starts_with($current, '/uploads/products/')) { $old = dirname(__DIR__, 2) . '/public' . $current; if (is_file($old)) unlink($old); }
        return '/uploads/products/' . $name;
    }
    public function index(string $page = 'dashboard'): void {
        $this->guard();
        $allowed = ['dashboard', 'event', 'layanan-eo', 'pesanan', 'pembayaran', 'pengguna', 'permintaan-eo'];
        if (!in_array($page, $allowed, true)) { http_response_code(404); View::render('home/404', [], 'Halaman tidak ditemukan'); return; }
        $stats = db()->query("SELECT (SELECT COUNT(*) FROM concerts WHERE status='published') concerts, (SELECT COUNT(*) FROM orders WHERE status IN ('awaiting_payment','awaiting_verification')) pending_orders, (SELECT COUNT(*) FROM payments WHERE status='accepted' AND proof_path <> 'method-selected') payments, (SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status='paid') revenue")->fetch();
        $data = [
            'stats' => $stats,
            'concerts' => db()->query('SELECT * FROM concerts ORDER BY event_at DESC')->fetchAll(),
            'users' => db()->query('SELECT id,name,email,phone,role,created_at FROM users ORDER BY created_at DESC')->fetchAll(),
            'orders' => db()->query('SELECT o.id,o.code,o.quantity,o.total_amount,o.status,u.name AS user_name,c.title FROM orders o JOIN users u ON u.id=o.user_id JOIN concerts c ON c.id=o.concert_id ORDER BY o.created_at DESC')->fetchAll(),
            'payments' => db()->query("SELECT p.id,p.status,p.method,p.proof_path,p.created_at,p.reviewed_at,o.code,o.total_amount,o.buyer_name,o.buyer_email,o.buyer_phone,c.title FROM payments p JOIN orders o ON o.id=p.order_id JOIN concerts c ON c.id=o.concert_id WHERE p.proof_path <> 'method-selected' ORDER BY p.created_at DESC")->fetchAll(),
            'requests' => db()->query('SELECT r.*,u.name AS user_name FROM eo_requests r LEFT JOIN users u ON u.id=r.user_id ORDER BY r.created_at DESC')->fetchAll(),
            'services' => db()->query('SELECT * FROM eo_services ORDER BY name')->fetchAll(), 'adminPage' => $page,
        ];
        View::renderAdmin('admin/index', $data, ucfirst(str_replace('-', ' ', $page)));
    }
    public function form(string $resource, ?string $id = null): void {
        $this->guard();
        if (!in_array($resource, ['event', 'layanan-eo'], true)) { http_response_code(404); View::render('home/404', [], 'Halaman tidak ditemukan'); return; }
        $item = null;
        if ($id !== null) {
            $table = $resource === 'event' ? 'concerts' : 'eo_services';
            $statement = db()->prepare("SELECT * FROM {$table} WHERE id = :id"); $statement->execute(['id' => (int)$id]); $item = $statement->fetch();
            if (!$item) { http_response_code(404); View::render('home/404', [], 'Data tidak ditemukan'); return; }
        }
        $adminPage = $resource; View::renderAdmin('admin/form', compact('resource', 'item', 'adminPage'), $id === null ? 'Tambah data' : 'Edit data');
    }
    public function saveConcert(): void {
        $this->guard(); Csrf::verify();
        $id = (int)($_POST['id'] ?? 0); $current = trim($_POST['current_image'] ?? ''); $data = ['title'=>trim($_POST['title'] ?? ''),'city'=>trim($_POST['city'] ?? ''),'event_at'=>$_POST['event_at'] ?? '','venue'=>trim($_POST['venue'] ?? ''),'base_price'=>(float)($_POST['base_price'] ?? 0),'quota'=>(int)($_POST['quota'] ?? 0),'description'=>trim($_POST['description'] ?? ''),'lineup'=>trim($_POST['lineup'] ?? ''),'image_path'=>$this->uploadImage('image', $current),'status'=>$_POST['status'] ?? 'draft'];
        if (!$data['title'] || !$data['city'] || !$data['event_at'] || !$data['description'] || $data['base_price'] < 0 || $data['quota'] < 0 || !in_array($data['status'], ['draft','published','archived'], true)) { Flash::set('error','Data konser tidak lengkap atau tidak valid.'); Response::redirect('/admin'); }
        if ($id) { $data['id']=$id; db()->prepare('UPDATE concerts SET title=:title,city=:city,event_at=:event_at,venue=:venue,base_price=:base_price,quota=:quota,description=:description,lineup=:lineup,image_path=:image_path,status=:status WHERE id=:id')->execute($data); } else db()->prepare('INSERT INTO concerts (title,city,event_at,venue,base_price,quota,description,lineup,image_path,status) VALUES (:title,:city,:event_at,:venue,:base_price,:quota,:description,:lineup,:image_path,:status)')->execute($data);
        Flash::set('success','Data konser disimpan.'); Response::redirect('/admin');
    }
    public function saveService(): void {
        $this->guard(); Csrf::verify(); $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $short=trim($_POST['short_description']??''); $description=trim($_POST['description']??''); $image=$this->uploadImage('image', trim($_POST['current_image'] ?? '')); $price=$_POST['price_from']!==''?(float)$_POST['price_from']:null; $status=$_POST['status']??'draft';
        if (!$name || !$short || !$description || !in_array($status,['draft','published','archived'],true)) { Flash::set('error','Data layanan EO belum lengkap.'); Response::redirect('/admin#layanan-eo'); }
        $data=['name'=>$name,'slug'=>strtolower(trim(preg_replace('/[^a-z0-9]+/i','-', $name),'-')),'short_description'=>$short,'description'=>$description,'image_path'=>$image,'price_from'=>$price,'status'=>$status];
        if ($id) { $data['id']=$id; db()->prepare('UPDATE eo_services SET name=:name,slug=:slug,short_description=:short_description,description=:description,image_path=:image_path,price_from=:price_from,status=:status WHERE id=:id')->execute($data); } else db()->prepare('INSERT INTO eo_services (name,slug,short_description,description,image_path,price_from,status) VALUES (:name,:slug,:short_description,:description,:image_path,:price_from,:status)')->execute($data);
        Flash::set('success','Layanan EO disimpan.'); Response::redirect('/admin#layanan-eo');
    }
    public function update(): void {
        $this->guard(); Csrf::verify(); $type=$_POST['type'] ?? ''; $id=(int)($_POST['id'] ?? 0); $status=$_POST['status'] ?? '';
        $map=['order'=>['orders',['awaiting_payment','awaiting_verification','paid','cancelled','expired']],'payment'=>['payments',['submitted','accepted','rejected']],'request'=>['eo_requests',['submitted','in_review','quoted','accepted','rejected']]];
        if (!isset($map[$type]) || !$id || !in_array($status,$map[$type][1],true)) { Flash::set('error','Pembaruan data tidak valid.'); Response::redirect('/admin'); }
        db()->prepare("UPDATE {$map[$type][0]} SET status=:status WHERE id=:id")->execute(compact('status','id'));
        if ($type === 'payment') { $order = db()->prepare('SELECT order_id FROM payments WHERE id=:id'); $order->execute(['id'=>$id]); $orderId=$order->fetchColumn(); if ($orderId) { $orderStatus = $status === 'accepted' ? 'paid' : ($status === 'rejected' ? 'awaiting_payment' : 'awaiting_verification'); db()->prepare('UPDATE orders SET status=:status WHERE id=:id')->execute(['status'=>$orderStatus,'id'=>$orderId]); } }
        Flash::set('success','Status diperbarui.'); Response::redirect('/admin');
    }
    public function updateUser(): void { $this->guard(); Csrf::verify(); $id=(int)($_POST['id']??0); $role=$_POST['role']??''; if (!$id || !in_array($role,['customer','admin'],true)) { Flash::set('error','Peran pengguna tidak valid.'); Response::redirect('/admin'); } db()->prepare('UPDATE users SET role=:role WHERE id=:id')->execute(compact('id','role')); Flash::set('success','Peran pengguna diperbarui.'); Response::redirect('/admin'); }
    public function delete(): void {
        $this->guard(); Csrf::verify(); $type = $_POST['type'] ?? ''; $id = (int)($_POST['id'] ?? 0);
        $tables = ['concert' => 'concerts', 'service' => 'eo_services', 'user' => 'users', 'order' => 'orders', 'payment' => 'payments', 'request' => 'eo_requests'];
        if (!$id || !isset($tables[$type])) { Flash::set('error', 'Data tidak valid.'); Response::redirect('/admin'); }
        if ($type === 'user' && $id === (int) Auth::user()['id']) { Flash::set('error', 'Akun yang sedang digunakan tidak dapat dihapus.'); Response::redirect('/admin'); }
        try { $image = in_array($type, ['concert','service'], true) ? db()->prepare("SELECT image_path FROM {$tables[$type]} WHERE id=:id") : null; if ($image) { $image->execute(['id'=>$id]); $path=$image->fetchColumn(); if ($path && str_starts_with($path,'/uploads/products/')) { $file=dirname(__DIR__,2).'/public'.$path; if(is_file($file)) unlink($file); } } db()->prepare("DELETE FROM {$tables[$type]} WHERE id = :id")->execute(['id' => $id]); Flash::set('success', 'Data berhasil dihapus.'); }
        catch (PDOException) { Flash::set('error', 'Data tidak dapat dihapus karena masih dipakai oleh data lain. Arsipkan konser atau hapus data terkait terlebih dahulu.'); }
        Response::redirect('/admin');
    }
}
