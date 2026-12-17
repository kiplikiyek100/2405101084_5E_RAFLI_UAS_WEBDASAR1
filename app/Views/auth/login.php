<section class="auth-wrap">
  <div class="auth-card">
    <h1>Masuk</h1>
    <p>Lihat tiket, riwayat pesanan, dan permintaan EO Anda.</p>
    <form method="post" class="form-stack">
      <?= Csrf::input() ?>
      <label>Email<input required type="email" name="email" autocomplete="email" autofocus></label>
      <label>Kata sandi
        <span class="password-field"><input required type="password" name="password" autocomplete="current-password" id="password"><button class="password-toggle" type="button" data-toggle-password="password" aria-pressed="false">Tampilkan</button></span>
      </label>
      <button class="button" type="submit">Masuk</button>
    </form>
    <p>Belum punya akun? <a href="<?= e(url('/register')) ?>">Daftar sekarang</a></p>
    <p class="muted">Lupa kata sandi? Hubungi admin lewat WhatsApp di bagian bawah halaman.</p>
  </div>
</section>
