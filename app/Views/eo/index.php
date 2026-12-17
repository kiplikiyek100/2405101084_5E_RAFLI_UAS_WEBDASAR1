<?php $requestStatus = ['submitted' => 'Terkirim', 'in_review' => 'Sedang ditinjau', 'quoted' => 'Sudah ditawar', 'accepted' => 'Disetujui', 'rejected' => 'Ditolak']; ?>
<section class="page-header">
  <h1>Jasa Event Organizer</h1>
  <p>Pilih layanan yang cocok, lalu ceritakan kebutuhan acara Anda. Tim kami membalas lewat WhatsApp.</p>
</section>
<section class="section">
  <div class="section-heading"><h2>Layanan kami</h2></div>
  <?php if ($services): ?>
    <div class="cards">
      <?php foreach ($services as $service):
        $priceText = $service['price_from'] ? 'Mulai ' . rupiah($service['price_from']) : 'Sesuai kebutuhan'; ?>
        <article class="service-card">
          <?php if ($service['image_path']): ?>
            <img src="<?= e(base_url($service['image_path'])) ?>" alt="" width="640" height="400" loading="lazy">
          <?php else: ?>
            <div class="service-image-placeholder" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($service['name'], 0, 1))) ?></div>
          <?php endif; ?>
          <div class="service-body">
            <h3><?= e($service['name']) ?></h3>
            <p><?= e($service['short_description']) ?></p>
            <p class="service-price"><?= e($priceText) ?></p>
            <div class="card-actions">
              <button class="button button-outline button-small service-detail-trigger" type="button"
                data-name="<?= e($service['name']) ?>" data-service-id="<?= e($service['id']) ?>" data-summary="<?= e($service['short_description']) ?>"
                data-description="<?= e($service['description']) ?>" data-price="<?= e($priceText) ?>"
                data-image="<?= e($service['image_path'] ? base_url($service['image_path']) : '') ?>">Lihat detail<span class="sr-only"> <?= e($service['name']) ?></span></button>
              <button class="button button-small contact-trigger" type="button" data-product-type="Layanan EO" data-product-name="<?= e($service['name']) ?>" data-service-id="<?= e($service['id']) ?>">Pilih layanan<span class="sr-only"> <?= e($service['name']) ?></span></button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state"><p><strong>Layanan EO sedang disiapkan.</strong></p><p>Sementara itu, Anda bisa menulis kebutuhan acara lewat formulir konsultasi di bawah.</p></div>
  <?php endif; ?>
</section>

<?php if ($requests): ?>
<section class="section request-history">
  <h2>Permintaan saya</h2>
  <ul class="request-list">
    <?php foreach ($requests as $request): ?>
      <li><strong><?= e($request['event_type']) ?></strong><span><?= e(tanggal_id($request['event_date'])) ?>, <?= e($requestStatus[$request['status']] ?? $request['status']) ?></span></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php endif; ?>

<section class="section eo-chat-section" id="konsultasi">
  <div class="section-heading"><h2>Ceritakan acara Anda</h2></div>
  <p class="lead">Pesan Anda kami catat, lalu WhatsApp admin terbuka dengan pesan yang sudah terisi.</p>
  <form class="eo-chat-form form-stack" data-wa-form action="<?= e(url('/permintaan-eo/kontak')) ?>" method="post">
    <?= Csrf::input() ?>
    <input type="hidden" name="source" value="consultation"><input type="hidden" name="service_id" value="">
    <input type="hidden" name="product_type" value="Konsultasi"><input type="hidden" name="product_name" value="">
    <label>Nama<input name="name" required minlength="3" autocomplete="name"></label>
    <label>Nomor WhatsApp<input name="phone" type="tel" inputmode="tel" required pattern="[0-9+\- ]{8,25}" autocomplete="tel" placeholder="081200000000"></label>
    <label>Kebutuhan acara<textarea name="message" required minlength="3" rows="4" placeholder="Contoh: acara kampus untuk 500 peserta, awal Mei."></textarea></label>
    <p class="form-error" role="alert" hidden></p>
    <button class="button" type="submit">Lanjut ke WhatsApp</button>
  </form>
</section>
