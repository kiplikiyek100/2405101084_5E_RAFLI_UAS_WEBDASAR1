<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($title) ?> — Dhone Admin</title>
<link rel="icon" href="<?= e(base_url('/favicon.svg')) ?>" type="image/svg+xml">
<script>try{var t=localStorage.getItem('dhone-theme');if(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)t='dark';if(t)document.documentElement.dataset.theme=t;}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,600..900&family=Hanken+Grotesk:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('/assets/css/style.css')) ?>">
</head>
<body data-wa="<?= e(wa_number()) ?>" class="admin-body admin-page-<?= e($adminPage) ?>"><div class="admin-shell"><aside class="admin-sidebar" id="admin-sidebar"><a class="admin-logo" href="<?= e(url('/admin')) ?>">Dhone<span>.</span><small>Admin</small></a><p class="admin-nav-label">Operasional</p><nav aria-label="Navigasi administrasi"><a class="<?= $adminPage==='dashboard'?'is-active':'' ?>" href="<?= e(url('/admin')) ?>">Ikhtisar</a><a class="<?= $adminPage==='event'?'is-active':'' ?>" href="<?= e(url('/admin/event')) ?>">Event</a><a class="<?= $adminPage==='layanan-eo'?'is-active':'' ?>" href="<?= e(url('/admin/layanan-eo')) ?>">Layanan EO</a><p class="admin-nav-label">Transaksi</p><a class="<?= $adminPage==='pesanan'?'is-active':'' ?>" href="<?= e(url('/admin/pesanan')) ?>">Pesanan</a><a class="<?= $adminPage==='pembayaran'?'is-active':'' ?>" href="<?= e(url('/admin/pembayaran')) ?>">Pembayaran</a><p class="admin-nav-label">Kontak</p><a class="<?= $adminPage==='pengguna'?'is-active':'' ?>" href="<?= e(url('/admin/pengguna')) ?>">Pengguna</a><a class="<?= $adminPage==='permintaan-eo'?'is-active':'' ?>" href="<?= e(url('/admin/permintaan-eo')) ?>">Permintaan EO</a></nav><div class="admin-sidebar-bottom"><a href="<?= e(url('/')) ?>">Lihat situs publik</a><form method="post" action="<?= e(url('/logout')) ?>"><?= Csrf::input() ?><button type="submit">Keluar</button></form></div></aside><div class="admin-main"><header class="admin-topbar"><button class="admin-menu-toggle" type="button" aria-expanded="false" aria-controls="admin-sidebar" data-label-open="Buka navigasi" data-label-close="Tutup navigasi">Menu</button><div><p>Panel administrasi</p><strong><?= e(Auth::user()['name']) ?></strong></div><a href="<?= e(url('/profil')) ?>" class="admin-avatar" aria-label="Profil saya"><?= e(mb_strtoupper(mb_substr(Auth::user()['name'],0,1))) ?></a></header><main id="konten" class="admin-content"><?php foreach (Flash::pull() as $flash): ?><div class="flash flash-<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($flash['message']) ?></div><?php endforeach; ?>

