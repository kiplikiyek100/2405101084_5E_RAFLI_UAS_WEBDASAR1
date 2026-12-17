</main>
<footer id="kontak" class="site-footer" aria-label="Informasi situs">
  <div class="footer-content">
    <section class="footer-intro" aria-labelledby="footer-brand">
      <a id="footer-brand" class="brand" href="<?= e(url('/')) ?>" aria-label="Dhone, ke beranda">Dhone<span>.</span></a>
      <p>Tiket konser dan jasa Event Organizer dalam satu tempat.</p>
    </section>
    <nav class="footer-section" aria-label="Navigasi footer">
      <h2>Jelajahi</h2>
      <ul>
        <li><a href="<?= e(url('/')) ?>">Beranda</a></li>
        <li><a href="<?= e(url('/konser')) ?>">Event</a></li>
        <li><a href="<?= e(url('/permintaan-eo')) ?>">Jasa Event Organizer</a></li>
      </ul>
    </nav>
    <section class="footer-section" aria-labelledby="footer-contact-title">
      <h2 id="footer-contact-title">Hubungi kami</h2>
      <address>
        <a href="mailto:hello@dhone.com">hello@dhone.com</a>
        <a href="https://wa.me/<?= e(wa_number()) ?>" rel="noopener"><?= e(wa_display()) ?> (WhatsApp)</a>
      </address>
    </section>
  </div>
  <div class="footer-bottom"><p>© <?= date('Y') ?> Dhone. Seluruh hak cipta dilindungi.</p></div>
</footer>
<?php require __DIR__ . '/dialogs.php'; ?>
<script src="<?= e(asset('/assets/js/app.js')) ?>" defer></script>
</body>
</html>
