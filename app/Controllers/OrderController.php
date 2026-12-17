<?php
declare(strict_types=1);

final class OrderController {
    public function create(string $id): void {
        Auth::requireLogin();
        $s = db()->prepare("SELECT * FROM concerts WHERE id=:id AND status='published' AND event_at >= NOW()"); $s->execute(['id'=>(int)$id]); $concert=$s->fetch();
        if (!$concert) { Flash::set('error','Event tidak tersedia untuk dipesan.'); Response::redirect('/konser'); }
        View::render('orders/create', compact('concert'), 'Pesan tiket');
    }
    public function store(string $id): void {
        Auth::requireLogin(); Csrf::verify(); $quantity=(int)($_POST['quantity']??0); $name=trim($_POST['buyer_name']??''); $email=filter_var($_POST['buyer_email']??'',FILTER_VALIDATE_EMAIL); $phone=trim($_POST['phone']??'');
        if ($quantity<1 || $quantity>5 || mb_strlen($name)<3 || !$email || !preg_match('/^[0-9+\- ]{8,25}$/',$phone)) { Flash::set('error','Lengkapi data diri dan jumlah tiket dengan benar.'); Response::redirect('/konser/'.$id.'/pesan'); }
        $pdo=db(); $pdo->beginTransaction();
        try {
            $s=$pdo->prepare("SELECT * FROM concerts WHERE id=:id AND status='published' AND event_at>=NOW() FOR UPDATE"); $s->execute(['id'=>(int)$id]); $concert=$s->fetch();
            if (!$concert || $concert['quota']<$quantity) throw new RuntimeException('Kuota tiket tidak mencukupi.');
            $code='DHN-'.strtoupper(bin2hex(random_bytes(4))); $user=Auth::user();
            $pdo->prepare("INSERT INTO orders (code,user_id,concert_id,buyer_name,buyer_email,buyer_phone,quantity,unit_price,total_amount,status) VALUES (:code,:user_id,:concert_id,:buyer_name,:buyer_email,:buyer_phone,:quantity,:unit_price,:total_amount,'awaiting_payment')")->execute(['code'=>$code,'user_id'=>$user['id'],'concert_id'=>$concert['id'],'buyer_name'=>$name,'buyer_email'=>$email,'buyer_phone'=>$phone,'quantity'=>$quantity,'unit_price'=>$concert['base_price'],'total_amount'=>$concert['base_price']*$quantity]);
            $pdo->prepare('UPDATE concerts SET quota=quota-:quantity WHERE id=:id')->execute(['quantity'=>$quantity,'id'=>$concert['id']]); $pdo->commit();
        } catch (Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); Flash::set('error',$e instanceof RuntimeException?$e->getMessage():'Pesanan tidak dapat diproses.'); Response::redirect('/konser/'.$id.'/pesan'); }
        Response::redirect('/pesanan/'.$code.'/pembayaran');
    }
    public function payment(string $code): void {
        Auth::requireLogin(); $s=db()->prepare('SELECT o.*,c.title,c.event_at,c.venue FROM orders o JOIN concerts c ON c.id=o.concert_id WHERE o.code=:code AND o.user_id=:user_id'); $s->execute(['code'=>$code,'user_id'=>Auth::user()['id']]); $order=$s->fetch();
        if(!$order){http_response_code(404);View::render('home/404',[],'Pesanan tidak ditemukan');return;} $payment = db()->prepare('SELECT method,status FROM payments WHERE order_id=:id'); $payment->execute(['id'=>$order['id']]); View::render('orders/payment',['order'=>$order,'payment'=>$payment->fetch()],'Pembayaran');
    }
    public function pay(string $code): void {
        Auth::requireLogin(); Csrf::verify(); $method=$_POST['method']??''; if(!in_array($method,['qris','va_bca','va_bni','va_bri'],true)){Flash::set('error','Pilih metode pembayaran.');Response::redirect('/pesanan/'.$code.'/pembayaran');}
        $s=db()->prepare("SELECT id FROM orders WHERE code=:code AND user_id=:user_id AND status='awaiting_payment'");$s->execute(['code'=>$code,'user_id'=>Auth::user()['id']]);$id=$s->fetchColumn(); if(!$id){Flash::set('error','Pembayaran untuk pesanan ini sudah diproses.');Response::redirect('/riwayat-pembelian');}
        db()->prepare("INSERT INTO payments (order_id,method,proof_path,status) VALUES (:id,:method,'method-selected','submitted') ON DUPLICATE KEY UPDATE method=VALUES(method),proof_path='method-selected',status='submitted'")->execute(['id'=>$id,'method'=>$method]);
        Response::redirect('/pesanan/'.$code.'/pembayaran');
    }
    public function uploadProof(string $code): void {
        Auth::requireLogin(); Csrf::verify(); $s=db()->prepare("SELECT o.id,p.id AS payment_id FROM orders o JOIN payments p ON p.order_id=o.id WHERE o.code=:code AND o.user_id=:user_id AND o.status='awaiting_payment' AND (p.proof_path='method-selected' OR p.status='rejected')"); $s->execute(['code'=>$code,'user_id'=>Auth::user()['id']]); $row=$s->fetch();
        if(!$row){Flash::set('error','Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');Response::redirect('/riwayat-pembelian');}
        $file=$_FILES['proof']??null; $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']; $mime=$file&&is_uploaded_file($file['tmp_name'])?(new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']):'';
        if(!$file || $file['error']!==UPLOAD_ERR_OK || $file['size']>3*1024*1024 || !isset($allowed[$mime])){Flash::set('error','Unggah bukti JPG, PNG, atau WebP maksimal 3 MB.');Response::redirect('/pesanan/'.$code.'/pembayaran');}
        $dir=dirname(__DIR__,2).'/public/uploads/payments';if(!is_dir($dir))mkdir($dir,0755,true);$path='/uploads/payments/'.bin2hex(random_bytes(16)).'.'.$allowed[$mime];
        if(!move_uploaded_file($file['tmp_name'],dirname(__DIR__,2).'/public'.$path)){Flash::set('error','Bukti pembayaran gagal disimpan.');Response::redirect('/pesanan/'.$code.'/pembayaran');}
        $pdo = db();
        $pdo->beginTransaction();
        try {
            // Bukti yang berhasil diunggah langsung dicatat sebagai pembayaran terverifikasi.
            $pdo->prepare("UPDATE payments SET proof_path=:path,status='accepted',reviewed_by=NULL,reviewed_at=NOW(),review_note='Diverifikasi otomatis setelah bukti pembayaran diunggah.' WHERE id=:id")
                ->execute(['path'=>$path,'id'=>$row['payment_id']]);
            $pdo->prepare("UPDATE orders SET status='paid' WHERE id=:id")->execute(['id'=>$row['id']]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $filePath = dirname(__DIR__,2).'/public'.$path;
            if (is_file($filePath)) unlink($filePath);
            Flash::set('error','Pembayaran gagal dicatat. Silakan unggah bukti kembali.');
            Response::redirect('/pesanan/'.$code.'/pembayaran');
        }
        Flash::set('success','Bukti pembayaran berhasil diunggah dan pembayaran langsung terverifikasi.');
        Response::redirect('/riwayat-pembelian');
    }
}
