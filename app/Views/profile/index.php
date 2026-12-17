<section class="page-header"><h1>Profil</h1></section>
<section class="section">
  <div class="info-panel">
    <h2><?= e($profile['name']) ?></h2>
    <dl class="event-facts">
      <div><dt>Email</dt><dd><?= e($profile['email']) ?></dd></div>
      <div><dt>Telepon</dt><dd><?= e($profile['phone']) ?></dd></div>
      <div><dt>Peran</dt><dd><?= $profile['role'] === 'admin' ? 'Admin' : 'Pembeli' ?></dd></div>
      <div><dt>Bergabung</dt><dd><?= e(tanggal_id($profile['created_at'])) ?></dd></div>
    </dl>
    <a class="button button-outline" href="<?= e(url('/riwayat-pembelian')) ?>">Lihat riwayat pembelian</a>
  </div>
</section>
