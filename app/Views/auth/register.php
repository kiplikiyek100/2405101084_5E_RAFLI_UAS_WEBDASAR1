<section class="auth-wrap">
  <div class="auth-card">
    <h1>Buat akun</h1>
    <p>Akun dibutuhkan untuk memesan tiket dan memantau pembayaran.</p>
    <form method="post" class="form-stack">
      <?= Csrf::input() ?>
      <label>Nama lengkap<input required minlength="3" name="name" autocomplete="name" autofocus></label>
      <label>Email<input required type="email" name="email" autocomplete="email"></label>
      <label>Nomor telepon<input required type="tel" name="phone" inputmode="tel" autocomplete="tel" placeholder="081200000000"></label>
      <label>Kata sandi
        <span class="password-field"><input required minlength="8" type="password" name="password" autocomplete="new-password" id="password" aria-describedby="password-hint"><button class="password-toggle" type="button" data-toggle-password="password" aria-pressed="false">Tampilkan</button></span>
        <small id="password-hint">Minimal 8 karakter.</small>
      </label>
      <button class="button" type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="<?= e(url('/login')) ?>">Masuk</a></p>
  </div>
</section>
