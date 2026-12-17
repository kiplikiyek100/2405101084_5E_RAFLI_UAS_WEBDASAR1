<dialog class="dialog" id="service-dialog" aria-labelledby="service-dialog-title">
  <div class="dialog-inner">
    <button class="dialog-close" type="button" data-close aria-label="Tutup">×</button>
    <img id="service-dialog-image" alt="" hidden>
    <h2 id="service-dialog-title"></h2>
    <p id="service-dialog-summary" class="lead"></p>
    <p id="service-dialog-description" class="pre-line"></p>
    <div class="dialog-bottom">
      <strong id="service-dialog-price"></strong>
      <button id="service-dialog-select" class="button" type="button">Pilih layanan ini</button>
    </div>
  </div>
</dialog>

<dialog class="dialog" id="contact-dialog" aria-labelledby="contact-dialog-title">
  <div class="dialog-inner">
    <button class="dialog-close" type="button" data-close aria-label="Tutup">×</button>
    <h2 id="contact-dialog-title">Kirim pesan ke admin</h2>
    <p class="muted" id="contact-dialog-label"></p>
    <form class="form-stack" data-wa-form action="<?= e(url('/permintaan-eo/kontak')) ?>" method="post">
      <input type="hidden" name="product_type"><input type="hidden" name="product_name"><input type="hidden" name="service_id">
      <input type="hidden" name="source" value="service">
      <?= Csrf::input() ?>
      <label>Nama Anda<input name="name" required minlength="3" autocomplete="name"></label>
      <label>Nomor WhatsApp<input name="phone" type="tel" inputmode="tel" required pattern="[0-9+\- ]{8,25}" autocomplete="tel" placeholder="081200000000"><small>Hanya angka, spasi, tanda + dan -.</small></label>
      <label>Kebutuhan Anda<textarea name="message" required minlength="3" rows="4" placeholder="Contoh: acara kampus 500 peserta, awal Mei."></textarea></label>
      <p class="form-error" role="alert" hidden></p>
      <button class="button" type="submit">Lanjut ke WhatsApp</button>
    </form>
  </div>
</dialog>
