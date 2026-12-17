<?php
declare(strict_types=1);
final class HomeController {
    public function index(): void {
        $concerts = db()->query("SELECT * FROM concerts WHERE status = 'published' AND event_at >= NOW() ORDER BY event_at LIMIT 4")->fetchAll();
        View::render('home/index', compact('concerts'), 'Dhone — Temukan Konser Favoritmu');
    }
}
