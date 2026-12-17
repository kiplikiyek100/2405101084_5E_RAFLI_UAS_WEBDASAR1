<?php
declare(strict_types=1);
final class View {
    public static function render(string $view, array $data = [], string $title = 'Dhone'): void {
        extract($data, EXTR_SKIP); $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';
        require dirname(__DIR__) . '/Views/layouts/header.php'; require $viewFile; require dirname(__DIR__) . '/Views/layouts/footer.php';
    }
    public static function renderAdmin(string $view, array $data = [], string $title = 'Admin'): void {
        extract($data, EXTR_SKIP); $viewFile = dirname(__DIR__) . '/Views/' . $view . '.php';
        require dirname(__DIR__) . '/Views/layouts/admin-header.php'; require $viewFile; require dirname(__DIR__) . '/Views/layouts/admin-footer.php';
    }
    public static function partial(string $name, array $data = []): void {
        extract($data, EXTR_SKIP); require dirname(__DIR__) . '/Views/partials/' . $name . '.php';
    }
}
