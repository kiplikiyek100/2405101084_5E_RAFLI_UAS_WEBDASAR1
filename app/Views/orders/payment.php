<?php
$methodNames = ['qris' => 'QRIS', 'va_bca' => 'BCA Virtual Account', 'va_bni' => 'BNI Virtual Account', 'va_bri' => 'BRI Virtual Account'];
$status = $order['status'];
$rejected = $payment && ($payment['status'] ?? '') === 'rejected';
?>
<section class="page-header">
  <?= checkout_steps($payment ? 3 : 2) ?>
  <h1><?= !$payment ? 'Pilih metode pembayaran' : ($status === 'awaiting_payment' ? 'Bayar pesanan Anda' : 'Status pembayaran') ?></h1>
  <p>Pesanan <span class="code"><?= e($order['code']) ?></span></p>
</section>
<section class="section payment-layout">
  <aside class="payment-summary">
    <h2><?= e($order['title']) ?></h2>
    <p><?= e($order['quantity']) ?> tiket<br><?= e(tanggal_id($order['event_at'], true, true)) ?></p>
    <div><span>Total pembayaran</span><strong><?= e(rupiah($order['total_amount'])) ?></strong></div>
  </aside>

  <?php if (!$payment): ?>
    <form class="payment-form" method="post" action="<?= e(url('/pesanan/' . $order['code'] . '/pembayaran')) ?>">
      <?= Csrf::input() ?>
      <h2>Metode pembayaran</h2>
      <label class="payment-option"><input type="radio" name="method" value="qris" required><span><strong>QRIS</strong><small>Bayar dengan e-wallet atau mobile banking.</small></span></label>
      <fieldset>
        <legend>Virtual account</legend>
        <?php foreach (['va_bca' => 'BCA', 'va_bni' => 'BNI', 'va_bri' => 'BRI'] as $value => $bank): ?>
          <label class="payment-option"><input type="radio" name="method" value="<?= e($value) ?>"><span><strong><?= e($bank) ?> Virtual Account</strong><small>Transfer lewat ATM, mobile banking, atau internet banking <?= e($bank) ?>.</small></span></label>
        <?php endforeach; ?>
      </fieldset>
      <button class="button" type="submit">Lanjut ke instruksi bayar</button>
    </form>

  <?php elseif ($status === 'awaiting_payment'): ?>
    <div class="payment-instruction">
      <h2><?= e($methodNames[$payment['method']] ?? $payment['method']) ?></h2>
      <?php if ($rejected): ?><p class="notice notice-bad" role="alert">Bukti pembayaran sebelumnya ditolak admin. Pastikan nominal dan nama pengirim terlihat jelas, lalu unggah ulang.</p><?php endif; ?>
      <?php if ($payment['method'] === 'qris'): ?>
        <figure class="qris-code">
          <img src="<?= e(asset('/assets/images/qris-dhone.jpeg')) ?>" alt="Kode QRIS untuk pembayaran Dhone" width="874" height="1240">
          <figcaption>Pindai kode QRIS ini melalui aplikasi pembayaran Anda.</figcaption>
        </figure>
      <?php else: ?>
        <p class="va-number"><?= $payment['method'] === 'va_bca' ? '3901' : ($payment['method'] === 'va_bni' ? '8808' : '1234') ?><?= str_pad((string) $order['id'], 12, '0', STR_PAD_LEFT) ?></p>
        <p class="muted">Nomor virtual account (simulasi).</p>
      <?php endif; ?>
      <ol class="plain-steps">
        <li>Bayar tepat sebesar <strong><?= e(rupiah($order['total_amount'])) ?></strong>.</li>
        <li>Simpan bukti transfer atau tangkapan layar.</li>
        <li>Unggah bukti di bawah untuk langsung memverifikasi pembayaran.</li>
      </ol>
      <form method="post" enctype="multipart/form-data" action="<?= e(url('/pesanan/' . $order['code'] . '/bukti-pembayaran')) ?>">
        <?= Csrf::input() ?>
        <label class="proof-upload">Bukti pembayaran<input name="proof" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="proof-hint"><small id="proof-hint">Format JPG, PNG, atau WebP. Maksimal 3 MB.</small></label>
        <button class="button" type="submit">Unggah bukti pembayaran</button>
      </form>
    </div>

  <?php elseif ($status === 'awaiting_verification'): ?>
    <div class="payment-complete">
      <h2>Bukti diterima, menunggu verifikasi</h2>
      <p>Metode: <strong><?= e($methodNames[$payment['method']] ?? $payment['method']) ?></strong></p>
      <p class="muted">Bukti pembayaran sedang diproses.</p>
      <a class="button" href="<?= e(url('/riwayat-pembelian')) ?>">Lihat riwayat pembelian</a>
    </div>

  <?php elseif ($status === 'paid'): ?>
    <div class="payment-complete">
      <h2>Pembayaran lunas</h2>
      <p class="muted">Terima kasih. Bukti pembayaran sudah diverifikasi dan pesanan ini telah lunas.</p>
      <a class="button" href="<?= e(url('/riwayat-pembelian')) ?>">Lihat riwayat pembelian</a>
    </div>

  <?php else: ?>
    <div class="payment-complete">
      <h2>Pesanan <?= $status === 'cancelled' ? 'dibatalkan' : 'kedaluwarsa' ?></h2>
      <p class="muted">Pesanan ini tidak bisa dibayar lagi. Silakan pesan ulang dari halaman event.</p>
      <a class="button" href="<?= e(url('/konser')) ?>">Lihat event</a>
    </div>
  <?php endif; ?>
</section>
