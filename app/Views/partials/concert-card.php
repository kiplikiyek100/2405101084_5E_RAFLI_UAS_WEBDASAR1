<?php
/** Kartu tiket event. Variabel: $concert, optional $level (h2/h3), $featured, $showDescription */
$level = $level ?? 'h3';
$featured = $featured ?? false;
$showDescription = $showDescription ?? false;
$left = (int) $concert['quota'];
$soldOut = $left <= 0;
$detailUrl = url('/konser/' . $concert['id']);
$posterClass = 'poster-' . ((int) $concert['id'] % 3);
?>
<article class="ticket<?= $featured ? ' ticket-featured' : '' ?>">
  <a class="ticket-media" href="<?= e($detailUrl) ?>" tabindex="-1" aria-hidden="true">
    <?php if (!empty($concert['image_path'])): ?>
      <img src="<?= e(base_url($concert['image_path'])) ?>" alt="" width="640" height="400" loading="<?= $featured ? 'eager' : 'lazy' ?>">
    <?php else: ?>
      <span class="poster <?= e($posterClass) ?>"><?= e($concert['title']) ?></span>
    <?php endif; ?>
    <span class="date-chip"><b><?= e(date('j', strtotime($concert['event_at']))) ?></b><?= e(bulan_singkat($concert['event_at'])) ?></span>
  </a>
  <div class="ticket-body">
    <p class="ticket-city"><?= e($concert['city']) ?></p>
    <<?= $level ?> class="ticket-title"><a href="<?= e($detailUrl) ?>"><?= e($concert['title']) ?></a></<?= $level ?>>
    <p class="ticket-when"><?= e(tanggal_id($concert['event_at'], true, true)) ?></p>
    <p class="ticket-where"><?= e($concert['venue'] ?: 'Lokasi menyusul') ?></p>
    <?php if ($showDescription && $concert['description']): ?><p class="ticket-desc"><?= e(mb_strimwidth($concert['description'], 0, 120, '…')) ?></p><?php endif; ?>
  </div>
  <div class="ticket-stub">
    <div class="stub-price">
      <span>Mulai dari</span>
      <strong><?= e(rupiah($concert['base_price'])) ?></strong>
      <?php if (!$soldOut && $left <= 20): ?><small class="stub-note">Sisa <?= $left ?> tiket</small><?php endif; ?>
    </div>
    <?php if ($soldOut): ?>
      <span class="badge badge-mute">Habis terjual</span>
    <?php else: ?>
      <a class="button button-small" href="<?= e(url('/konser/' . $concert['id'] . '/pesan')) ?>">Pesan tiket<span class="sr-only">: <?= e($concert['title']) ?></span></a>
    <?php endif; ?>
  </div>
</article>
