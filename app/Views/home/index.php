<?php $featured = $concerts[0] ?? null; $others = array_slice($concerts, 1); ?>
<section class="hero">
  <div class="hero-copy">
    <h1>Tiket konser favoritmu, dipesan dalam tiga langkah.</h1>
    <p class="lead">Pilih event, bayar lewat QRIS atau virtual account, lalu unggah bukti pembayaran. Status pesananmu bisa dipantau kapan saja.</p>
    <div class="hero-actions">
      <a class="button" href="<?= e(url('/konser')) ?>">Lihat semua event</a>
      <a class="button button-outline" href="<?= e(url('/permintaan-eo')) ?>">Butuh Event Organizer</a>
    </div>
    <ol class="how">
      <li><span><strong>Pilih event</strong> dan jumlah tiket, maksimal 5 per pesanan.</span></li>
      <li><span><strong>Bayar</strong> lewat QRIS atau virtual account BCA, BNI, BRI.</span></li>
      <li><span><strong>Unggah bukti</strong> lalu tunggu verifikasi admin.</span></li>
    </ol>
  </div>
  <div class="hero-ticket">
    <?php if ($featured): ?>
      <h2 class="hero-ticket-label">Event terdekat</h2>
      <?php View::partial('concert-card', ['concert' => $featured, 'level' => 'h3', 'featured' => true, 'showDescription' => false]); ?>
    <?php else: ?>
      <div class="empty-state"><p><strong>Belum ada event yang tayang.</strong></p><p>Event baru akan muncul di sini begitu dipublikasikan.</p></div>
    <?php endif; ?>
  </div>
</section>

<?php if ($others): ?>
<section class="section">
  <div class="section-heading">
    <h2>Event berikutnya</h2>
    <a class="text-link" href="<?= e(url('/konser')) ?>">Lihat semua event</a>
  </div>
  <div class="cards">
    <?php foreach ($others as $concert): View::partial('concert-card', ['concert' => $concert, 'level' => 'h3']); endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="band">
  <div class="band-inner">
    <h2>Punya acara sendiri? Kami bantu dari rencana sampai hari acara.</h2>
    <a class="button button-signal" href="<?= e(url('/permintaan-eo')) ?>">Konsultasi lewat WhatsApp</a>
  </div>
</section>
