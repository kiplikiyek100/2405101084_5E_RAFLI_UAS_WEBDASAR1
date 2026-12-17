<?php $methodNames = ['qris' => 'QRIS', 'va_bca' => 'BCA Virtual Account', 'va_bni' => 'BNI Virtual Account', 'va_bri' => 'BRI Virtual Account']; ?>
<section class="page-header">
  <h1>Riwayat pembelian</h1>
  <p>Pantau pembayaran dan detail tiket Anda di sini.</p>
</section>
<section class="section transaction-list">
  <?php if ($orders): foreach ($orders as $order): [$label, $tone] = order_status($order); ?>
    <article class="transaction-card">
      <div class="transaction-head">
        <div>
          <span class="code"><?= e($order['code']) ?></span>
          <h2><?= e($order['title']) ?></h2>
          <p><?= e($order['city']) ?>, <?= e(tanggal_id($order['event_at'], true)) ?></p>
        </div>
        <span class="badge badge-<?= e($tone) ?>"><?= e($label) ?></span>
      </div>
      <dl class="transaction-body">
        <div><dt>Jumlah tiket</dt><dd><?= e($order['quantity']) ?> tiket</dd></div>
        <div><dt>Total</dt><dd><?= e(rupiah($order['total_amount'])) ?></dd></div>
        <div><dt>Metode</dt><dd><?= $order['method'] ? e($methodNames[$order['method']] ?? $order['method']) : 'Belum dipilih' ?></dd></div>
        <div><dt>Lokasi</dt><dd><?= e($order['venue'] ?: 'Menyusul') ?></dd></div>
      </dl>
      <div class="transaction-actions">
        <?php if ($order['status'] === 'awaiting_payment'): ?>
          <a class="button button-small" href="<?= e(url('/pesanan/' . $order['code'] . '/pembayaran')) ?>"><?= ($order['payment_status'] ?? '') === 'rejected' ? 'Unggah ulang bukti' : 'Lanjutkan pembayaran' ?></a>
        <?php elseif ($order['status'] === 'awaiting_verification'): ?>
          <span class="muted">Bukti pembayaran sedang diproses.</span>
        <?php elseif ($order['status'] === 'paid'): ?>
          <span class="paid-note">Pembayaran tercatat <?= $order['paid_at'] ? e(tanggal_id($order['paid_at'], true)) : '' ?></span>
        <?php endif; ?>
        <?php if ($order['proof_path'] && $order['proof_path'] !== 'method-selected'): ?>
          <a class="text-link" target="_blank" rel="noopener" href="<?= e(base_url($order['proof_path'])) ?>">Lihat bukti pembayaran<span class="sr-only"> (tab baru)</span></a>
        <?php endif; ?>
      </div>
    </article>
  <?php endforeach; else: ?>
    <div class="empty-state">
      <p><strong>Belum ada pesanan.</strong></p>
      <p>Pilih event yang Anda suka, lalu pesan tiketnya.</p>
      <a class="button" href="<?= e(url('/konser')) ?>">Lihat event</a>
    </div>
  <?php endif; ?>
</section>
