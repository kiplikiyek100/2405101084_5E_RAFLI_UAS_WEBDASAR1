<?php $quota = (int) $concert['quota']; $max = min(5, $quota); ?>
<section class="page-header">
  <?= checkout_steps(1) ?>
  <h1>Pesan tiket</h1>
  <p><?= e($concert['title']) ?>, <?= e($concert['city']) ?></p>
</section>
<section class="section checkout-layout">
  <article class="checkout-summary">
    <?php if ($concert['image_path']): ?><img src="<?= e(base_url($concert['image_path'])) ?>" alt="" width="640" height="400"><?php endif; ?>
    <h2><?= e($concert['title']) ?></h2>
    <dl class="event-facts">
      <div><dt>Tanggal</dt><dd><?= e(tanggal_id($concert['event_at'], true, true)) ?></dd></div>
      <div><dt>Lokasi</dt><dd><?= e($concert['venue'] ?: 'Lokasi menyusul') ?></dd></div>
      <?php if ($concert['lineup']): ?><div><dt>Lineup</dt><dd><?= e($concert['lineup']) ?></dd></div><?php endif; ?>
    </dl>
    <p class="prose"><?= nl2br(e($concert['description'])) ?></p>
    <div class="ticket-price"><span>Harga per tiket</span><strong><?= e(rupiah($concert['base_price'])) ?></strong></div>
  </article>

  <?php if ($max < 1): ?>
    <div class="empty-state">
      <p><strong>Tiket event ini sudah habis.</strong></p>
      <p>Lihat event lain yang masih tersedia.</p>
      <a class="button" href="<?= e(url('/konser')) ?>">Lihat event lain</a>
    </div>
  <?php else: ?>
    <form class="form-stack checkout-form" method="post" action="<?= e(url('/konser/' . $concert['id'] . '/pesan')) ?>">
      <?= Csrf::input() ?>
      <h2>Data pemesan</h2>
      <label>Nama lengkap<input name="buyer_name" required minlength="3" autocomplete="name" value="<?= e(Auth::user()['name']) ?>"></label>
      <label>Email<input name="buyer_email" type="email" required autocomplete="email" value="<?= e(Auth::user()['email']) ?>"></label>
      <label>Nomor telepon<input name="phone" type="tel" inputmode="tel" required pattern="[0-9+\- ]{8,25}" autocomplete="tel" placeholder="081200000000"><small>Hanya angka, spasi, tanda + dan -.</small></label>
      <label>Jumlah tiket
        <select name="quantity">
          <?php for ($i = 1; $i <= $max; $i++): ?><option value="<?= $i ?>"><?= $i ?> tiket, <?= e(rupiah((float) $concert['base_price'] * $i)) ?></option><?php endfor; ?>
        </select>
        <small>Maksimal 5 tiket per pesanan.</small>
      </label>
      <button class="button" type="submit">Lanjut pilih metode bayar</button>
      <a class="text-link" href="<?= e(url('/konser')) ?>">Kembali ke daftar event</a>
    </form>
  <?php endif; ?>
</section>
