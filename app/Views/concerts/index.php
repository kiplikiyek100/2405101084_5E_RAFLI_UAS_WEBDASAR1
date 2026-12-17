<section class="page-header">
  <h1>Event konser</h1>
  <p>Cari berdasarkan nama konser, artis, atau kota.</p>
</section>
<section class="section">
  <form class="filters" method="get" role="search">
    <label>Nama konser atau artis<input type="search" name="q" value="<?= e($search) ?>" placeholder="Contoh: Jazz"></label>
    <label>Kota
      <select name="city">
        <option value="">Semua kota</option>
        <?php foreach ($cities as $option): ?><option value="<?= e($option) ?>" <?= $city === $option ? 'selected' : '' ?>><?= e($option) ?></option><?php endforeach; ?>
      </select>
    </label>
    <button class="button" type="submit">Cari event</button>
    <?php if ($search !== '' || $city !== ''): ?><a class="text-link" href="<?= e(url('/konser')) ?>">Hapus filter</a><?php endif; ?>
  </form>
  <p class="result-count" role="status"><?= count($concerts) ?> event ditemukan<?= $city !== '' ? ' di ' . e($city) : '' ?><?= $search !== '' ? ' untuk “' . e($search) . '”' : '' ?></p>
  <?php if ($concerts): ?>
    <div class="cards">
      <?php foreach ($concerts as $concert): View::partial('concert-card', ['concert' => $concert, 'level' => 'h2', 'showDescription' => true]); endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <p><strong>Belum ada event yang cocok.</strong></p>
      <p>Coba kata kunci lain atau pilih “Semua kota”.</p>
      <a class="button button-outline" href="<?= e(url('/konser')) ?>">Tampilkan semua event</a>
    </div>
  <?php endif; ?>
</section>
