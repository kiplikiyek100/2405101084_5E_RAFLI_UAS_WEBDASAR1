<?php
declare(strict_types=1);
session_name('dhone_session');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')]);
session_start();
require dirname(__DIR__) . '/app/Config/database.php';
require dirname(__DIR__) . '/app/Core/helpers.php';
foreach (glob(dirname(__DIR__) . '/app/Core/*.php') as $file) if (!str_ends_with($file, 'helpers.php')) require_once $file;
foreach (glob(dirname(__DIR__) . '/app/Controllers/*.php') as $file) require_once $file;
$router = new Router(); require dirname(__DIR__) . '/routes/web.php';
try { $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']); }
catch (Throwable $e) { logger($e->__toString()); http_response_code(500); View::render('home/500', [], 'Terjadi kesalahan'); }
