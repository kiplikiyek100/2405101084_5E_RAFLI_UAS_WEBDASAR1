<?php
declare(strict_types=1);
final class Router {
    private array $routes = [];
    public function get(string $path, callable|array $action): void { $this->add('GET', $path, $action); }
    public function post(string $path, callable|array $action): void { $this->add('POST', $path, $action); }
    private function add(string $method, string $path, callable|array $action): void { $this->routes[] = compact('method', 'path', 'action'); }
    public function dispatch(string $method, string $uri): void {
        $path = '/' . trim(parse_url($uri, PHP_URL_PATH) ?? '/', '/');
        $base = app_base_path();
        if ($base && str_starts_with($path, $base)) $path = substr($path, strlen($base)) ?: '/';
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            $pattern = '#^' . preg_replace('#\{[a-z_]+\}#', '([^/]+)', $route['path']) . '$#';
            if (preg_match($pattern, $path, $matches)) { array_shift($matches); call_user_func_array($route['action'], $matches); return; }
        }
        http_response_code(404); View::render('home/404', [], 'Halaman tidak ditemukan');
    }
}
