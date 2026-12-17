<?php
$pageTitle = str_starts_with($title, 'Dhone') ? $title : $title . ' — Dhone';
$pageDescription = $description ?? 'Beli tiket konser, bayar lewat QRIS atau virtual account, dan minta jasa Event Organizer di satu tempat.';
$navItems = [['/', 'Beranda'], ['/konser', 'Event'], ['/permintaan-eo', 'Jasa EO']];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDescription) ?>">
<meta name="theme-color" content="#2a3bd1">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Dhone">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDescription) ?>">
<link rel="icon" href="<?= e(base_url('/favicon.svg')) ?>" type="image/svg+xml">
<script>try{var t=localStorage.getItem('dhone-theme');if(!t&&window.matchMedia('(prefers-color-scheme: dark)').matches)t='dark';if(t)document.documentElement.dataset.theme=t;}catch(e){}</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,600..900&family=Hanken+Grotesk:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('/assets/css/style.css')) ?>">
</head>
<body data-wa="<?= e(wa_number()) ?>" data-contact-url="<?= e(url('/permintaan-eo/kontak')) ?>">
<a class="skip-link" href="#konten">Lewati ke konten</a>
<header class="site-header">
  <nav class="navbar" aria-label="Navigasi utama">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="Dhone, ke beranda">Dhone<span>.</span></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="nav-links" data-label-open="Buka menu" data-label-close="Tutup menu">Menu</button>
    <div class="nav-links" id="nav-links">
      <?php foreach ($navItems as [$path, $label]): ?>
        <a href="<?= e(url($path)) ?>"<?= is_current($path) ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
      <?php endforeach; ?>
      <a href="#kontak">Kontak</a>
      <button class="theme-toggle" type="button" aria-pressed="false">Mode gelap</button>
      <?php if (Auth::check()): ?>
        <details class="account-menu">
          <summary><?= e(Auth::user()['name']) ?></summary>
          <div class="account-dropdown">
            <a href="<?= e(url('/profil')) ?>">Profil</a>
            <a href="<?= e(url('/riwayat-pembelian')) ?>">Riwayat pembelian</a>
            <?php if (Auth::user()['role'] === 'admin'): ?><a href="<?= e(url('/admin')) ?>">Dashboard admin</a><?php endif; ?>
            <form method="post" action="<?= e(url('/logout')) ?>"><?= Csrf::input() ?><button type="submit">Keluar</button></form>
          </div>
        </details>
      <?php else: ?>
        <a class="button button-small" href="<?= e(url('/login')) ?>">Masuk</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
<main id="konten">
<?php foreach (Flash::pull() as $flash): ?>
  <div class="flash flash-<?= e($flash['type']) ?>" role="<?= $flash['type'] === 'error' ? 'alert' : 'status' ?>"><?= e($flash['message']) ?></div>
<?php endforeach; ?>
