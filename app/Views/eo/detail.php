<section class="product-detail">
  <a class="detail-back" href="<?= e(url('/permintaan-eo')) ?>">Kembali ke semua layanan</a>
  <div class="product-detail-grid">
    <div class="detail-media">
      <?php if ($service['image_path']): ?><img src="<?= e(base_url($service['image_path'])) ?>" alt="<?= e($service['name']) ?>" width="800" height="900"><?php else: ?><div class="service-image-placeholder" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($service['name'], 0, 1))) ?></div><?php endif; ?>
    </div>
    <div class="detail-copy">
      <h1><?= e($service['name']) ?></h1>
      <p class="lead"><?= e($service['short_description']) ?></p>
      <p class="prose"><?= nl2br(e($service['description'])) ?></p>
      <div class="purchase-panel">
        <div><span><?= $service['price_from'] ? 'Mulai dari' : 'Harga' ?></span><strong><?= $service['price_from'] ? e(rupiah($service['price_from'])) : 'Sesuai kebutuhan' ?></strong></div>
        <a class="button" href="<?= e(url('/permintaan-eo')) ?>#konsultasi">Konsultasi layanan ini</a>
      </div>
    </div>
  </div>
</section>
