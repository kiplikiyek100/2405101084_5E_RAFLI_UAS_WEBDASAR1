<?php
declare(strict_types=1);

final class EoController {
    public function index(): void {
        $services = db()->query("SELECT * FROM eo_services WHERE status = 'published' ORDER BY name")->fetchAll();
        $requests = [];
        if (Auth::check()) { $statement = db()->prepare('SELECT * FROM eo_requests WHERE user_id = :user_id ORDER BY created_at DESC'); $statement->execute(['user_id' => Auth::user()['id']]); $requests = $statement->fetchAll(); }
        View::render('eo/index', compact('requests', 'services'), 'Jasa Event Organizer');
    }

    public function store(): void {
        Auth::requireLogin(); Csrf::verify();
        $contact = trim($_POST['contact_name'] ?? ''); $phone = trim($_POST['phone'] ?? '');
        $serviceId = (int)($_POST['service_id'] ?? 0); $type = trim($_POST['event_type'] ?? ''); $date = $_POST['event_date'] ?? ''; $detail = trim($_POST['detail'] ?? '');
        if ($serviceId) { $s = db()->prepare("SELECT name FROM eo_services WHERE id=:id AND status='published'"); $s->execute(['id'=>$serviceId]); $type = $s->fetchColumn() ?: $type; }
        if (mb_strlen($contact) < 3 || !preg_match('/^[0-9+\- ]{8,25}$/', $phone) || mb_strlen($type) < 3 || !$date || mb_strlen($detail) < 10) {
            Flash::set('error', 'Lengkapi data permintaan dengan benar.'); Response::redirect('/permintaan-eo');
        }
        db()->prepare('INSERT INTO eo_requests (user_id,contact_name,phone,event_type,event_date,detail) VALUES (:user_id,:contact_name,:phone,:event_type,:event_date,:detail)')->execute([
            'user_id' => Auth::user()['id'], 'contact_name' => $contact, 'phone' => $phone, 'event_type' => $type, 'event_date' => $date, 'detail' => $detail,
        ]);
        Flash::set('success', 'Permintaan EO berhasil dikirim.'); Response::redirect('/permintaan-eo');
    }
    public function detail(string $id): void {
        $statement = db()->prepare("SELECT * FROM eo_services WHERE id = :id AND status = 'published'");
        $statement->execute(['id' => (int)$id]); $service = $statement->fetch();
        if (!$service) { http_response_code(404); View::render('home/404', [], 'Layanan tidak ditemukan'); return; }
        View::render('eo/detail', compact('service'), $service['name']);
    }
    public function contact(): void {
        Csrf::verify();
        $name=trim($_POST['name']??''); $phone=trim($_POST['phone']??''); $message=trim($_POST['message']??''); $serviceId=(int)($_POST['service_id']??0); $source=$_POST['source']??'service';
        if(mb_strlen($name)<3 || !preg_match('/^[0-9+\- ]{8,25}$/',$phone) || mb_strlen($message)<3 || !in_array($source,['service','consultation'],true)){http_response_code(422);echo json_encode(['ok'=>false,'message'=>'Data konsultasi belum lengkap.']);return;}
        if($serviceId){$s=db()->prepare("SELECT id,name FROM eo_services WHERE id=:id AND status='published'");$s->execute(['id'=>$serviceId]);$service=$s->fetch();if(!$service){$serviceId=0;}}
        db()->prepare('INSERT INTO eo_inquiries (service_id,contact_name,phone,message,source) VALUES (:service_id,:name,:phone,:message,:source)')->execute(['service_id'=>$serviceId?:null,'name'=>$name,'phone'=>$phone,'message'=>$message,'source'=>$source]);
        header('Content-Type: application/json');echo json_encode(['ok'=>true]);
    }
}
