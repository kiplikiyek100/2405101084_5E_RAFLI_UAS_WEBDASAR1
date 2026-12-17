<?php
declare(strict_types=1);
final class PageController {
    public function concerts(): void {
        $search = trim($_GET['q'] ?? ''); $city = trim($_GET['city'] ?? '');
        $cities = db()->query("SELECT DISTINCT city FROM concerts WHERE status = 'published' ORDER BY city")->fetchAll(PDO::FETCH_COLUMN);
        $sql = "SELECT * FROM concerts WHERE status = 'published' AND event_at >= NOW()"; $params = [];
        if ($search !== '') { $sql .= ' AND (title LIKE :search OR lineup LIKE :search)'; $params['search'] = "%$search%"; }
        if ($city !== '') { $sql .= ' AND city = :city'; $params['city'] = $city; }
        $sql .= ' ORDER BY event_at'; $statement = db()->prepare($sql); $statement->execute($params);
        View::render('concerts/index', ['concerts' => $statement->fetchAll(), 'cities' => $cities, 'search' => $search, 'city' => $city], 'Event Konser');
    }
    public function concertDetail(string $id): void {
        $statement = db()->prepare("SELECT * FROM concerts WHERE id = :id AND status = 'published'");
        $statement->execute(['id' => (int)$id]); $concert = $statement->fetch();
        if (!$concert) { http_response_code(404); View::render('home/404', [], 'Event tidak ditemukan'); return; }
        View::render('concerts/detail', compact('concert'), $concert['title']);
    }
    public function profile(): void { Auth::requireLogin(); $s = db()->prepare('SELECT name,email,phone,role,created_at FROM users WHERE id = :id'); $s->execute(['id' => Auth::user()['id']]); View::render('profile/index', ['profile' => $s->fetch()], 'Profil Saya'); }
    public function history(): void { Auth::requireLogin(); $s = db()->prepare('SELECT o.*, c.title, c.event_at, c.city, c.venue, p.status AS payment_status, p.method, p.proof_path, p.created_at AS paid_at FROM orders o JOIN concerts c ON c.id=o.concert_id LEFT JOIN payments p ON p.order_id=o.id WHERE o.user_id=:id ORDER BY o.created_at DESC'); $s->execute(['id' => Auth::user()['id']]); View::render('orders/index', ['orders' => $s->fetchAll()], 'Riwayat Pembelian'); }
    public function admin(): void { Auth::requireAdmin(); $stats = db()->query("SELECT (SELECT COUNT(*) FROM concerts WHERE status='published') concerts, (SELECT COUNT(*) FROM orders WHERE status IN ('awaiting_payment','awaiting_verification')) pending_orders, (SELECT COUNT(*) FROM payments WHERE status='accepted' AND proof_path <> 'method-selected') payments, (SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE status='paid') revenue")->fetch(); View::render('admin/index', compact('stats'), 'Dashboard Admin'); }
}
