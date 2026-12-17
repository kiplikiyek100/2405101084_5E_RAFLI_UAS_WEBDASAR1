<?php $soldOut = (int) $concert['quota'] <= 0; ?>
<section class="product-detail">
  <a class="detail-back" href="<?= e(url('/konser')) ?>">Kembali ke semua event</a>
  <div class="product-detail-grid">
    <div class="detail-media">
      <?php if ($concert['image_path']): ?>
        <img src="<?= e(base_url($concert['image_path'])) ?>" alt="Poster <?= e($concert['title']) ?>" width="800" height="900">
      <?php else: ?>
        <span class="poster poster-<?= (int) $concert['id'] % 3 ?>"><?= e($concert['title']) ?></span>
      <?php endif; ?>
    </div>
    <div class="detail-copy">
      <h1><?= e($concert['title']) ?></h1>
      <dl class="event-facts">
        <div><dt>Tanggal</dt><dd><?= e(tanggal_id($concert['event_at'], true, true)) ?></dd></div>
        <div><dt>Lokasi</dt><dd><?= e($concert['venue'] ?: 'Lokasi menyusul') ?>, <?= e($concert['city']) ?></dd></div>
        <?php if ($concert['lineup']): ?><div><dt>Lineup</dt><dd><?= e($concert['lineup']) ?></dd></div><?php endif; ?>
        <div><dt>Tiket</dt><dd><?= $soldOut ? 'Habis terjual' : 'Tersedia ' . (int) $concert['quota'] ?></dd></div>
      </dl>
      <p class="prose"><?= nl2br(e($concert['description'])) ?></p>
      <div class="purchase-panel">
        <div><span>Mulai dari</span><strong><?= e(rupiah($concert['base_price'])) ?></strong></div>
        <?php if ($soldOut): ?>
          <span class="badge badge-mute">Habis terjual</span>
        <?php else: ?>
          <a class="button" href="<?= e(url('/konser/' . $concert['id'] . '/pesan')) ?>">Pesan tiket</a>
        <?php endif; ?>
      </div>
      <button class="button button-outline contact-trigger" type="button" data-product-type="Event" data-product-name="<?= e($concert['title']) ?>">Tanya admin lewat WhatsApp</button>
    </div>
  </div>
</section>
