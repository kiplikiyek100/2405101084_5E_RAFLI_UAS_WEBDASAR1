<?php
$home = new HomeController(); $auth = new AuthController(); $page = new PageController(); $eo = new EoController(); $admin = new AdminController(); $order = new OrderController();
$router->get('/', [$home, 'index']);
$router->get('/konser', [$page, 'concerts']);
$router->get('/konser/{id}', [$page, 'concertDetail']); $router->get('/konser/{id}/pesan', [$order, 'create']); $router->post('/konser/{id}/pesan', [$order, 'store']);
$router->get('/pesanan/{code}/pembayaran', [$order, 'payment']); $router->post('/pesanan/{code}/pembayaran', [$order, 'pay']);
$router->post('/pesanan/{code}/bukti-pembayaran', [$order, 'uploadProof']);
$router->get('/login', [$auth, 'loginForm']); $router->post('/login', [$auth, 'login']);
$router->get('/register', [$auth, 'registerForm']); $router->post('/register', [$auth, 'register']);
$router->post('/logout', [$auth, 'logout']);
$router->get('/profil', [$page, 'profile']); $router->get('/riwayat-pembelian', [$page, 'history']);
$router->get('/permintaan-eo', [$eo, 'index']); $router->post('/permintaan-eo', [$eo, 'store']); $router->post('/permintaan-eo/kontak', [$eo, 'contact']); $router->get('/admin', [$admin, 'index']); $router->get('/admin/event/tambah', fn() => $admin->form('event')); $router->get('/admin/layanan-eo/tambah', fn() => $admin->form('layanan-eo')); $router->get('/admin/event/{id}/edit', fn($id) => $admin->form('event', $id)); $router->get('/admin/layanan-eo/{id}/edit', fn($id) => $admin->form('layanan-eo', $id)); $router->get('/admin/{page}', [$admin, 'index']); $router->post('/admin/konser', [$admin, 'saveConcert']); $router->post('/admin/layanan-eo', [$admin, 'saveService']); $router->post('/admin/status', [$admin, 'update']); $router->post('/admin/pengguna', [$admin, 'updateUser']); $router->post('/admin/hapus', [$admin, 'delete']);
