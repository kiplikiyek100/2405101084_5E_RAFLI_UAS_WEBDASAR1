/* Dhone: navigasi, tema, dialog, dan formulir WhatsApp. Tanpa dependensi. */
(function () {
  'use strict';

  var root = document.documentElement;

  /* ---------- Tema (preferensi awal sudah dipasang di <head>) ---------- */
  var themeButton = document.querySelector('.theme-toggle');
  function syncThemeButton() {
    if (!themeButton) return;
    var dark = root.dataset.theme === 'dark';
    themeButton.setAttribute('aria-pressed', String(dark));
  }
  syncThemeButton();
  if (themeButton) {
    themeButton.addEventListener('click', function () {
      var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = next;
      try { localStorage.setItem('dhone-theme', next); } catch (e) { /* penyimpanan diblokir */ }
      syncThemeButton();
    });
  }

  /* ---------- Menu navigasi (situs dan admin) ---------- */
  function bindMenu(button, panel) {
    if (!button || !panel) return;
    function set(open) {
      panel.classList.toggle('open', open);
      button.setAttribute('aria-expanded', String(open));
      button.textContent = open ? 'Tutup' : 'Menu';
      button.setAttribute('aria-label', open ? button.dataset.labelClose : button.dataset.labelOpen);
    }
    button.setAttribute('aria-label', button.dataset.labelOpen);
    button.addEventListener('click', function () { set(!panel.classList.contains('open')); });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && panel.classList.contains('open')) { set(false); button.focus(); }
    });
    document.addEventListener('click', function (e) {
      if (panel.classList.contains('open') && !panel.contains(e.target) && !button.contains(e.target)) set(false);
    });
  }
  bindMenu(document.querySelector('.menu-toggle'), document.querySelector('.nav-links'));
  bindMenu(document.querySelector('.admin-menu-toggle'), document.querySelector('.admin-sidebar'));

  /* ---------- Menu akun: tutup dengan Esc atau klik di luar ---------- */
  document.addEventListener('keydown', function (e) {
    if (e.key !== 'Escape') return;
    var open = document.querySelector('.account-menu[open]');
    if (open) { open.removeAttribute('open'); open.querySelector('summary').focus(); }
  });
  document.addEventListener('click', function (e) {
    var open = document.querySelector('.account-menu[open]');
    if (open && !open.contains(e.target)) open.removeAttribute('open');
  });

  /* ---------- Tampilkan/sembunyikan kata sandi ---------- */
  document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.textContent = show ? 'Sembunyikan' : 'Tampilkan';
      btn.setAttribute('aria-pressed', String(show));
    });
  });

  /* ---------- Konfirmasi hapus di admin ---------- */
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.dataset.confirm)) e.preventDefault();
    });
  });

  /* ---------- Admin: tombol Edit membuka halaman edit ---------- */
  document.querySelectorAll('.admin-edit[data-edit-url]').forEach(function (item) {
    var summary = item.querySelector('summary');
    if (summary) summary.addEventListener('click', function (e) { e.preventDefault(); window.location.href = item.dataset.editUrl; });
  });

  /* ---------- Dialog bawaan browser (Esc, fokus, dan latar sudah ditangani) ---------- */
  var lastTrigger = null;
  function openDialog(dialog, trigger) {
    if (!dialog) return;
    lastTrigger = trigger || document.activeElement;
    if (typeof dialog.showModal === 'function') dialog.showModal(); else dialog.setAttribute('open', '');
  }
  document.querySelectorAll('dialog.dialog').forEach(function (dialog) {
    dialog.addEventListener('click', function (e) {
      if (e.target === dialog || e.target.closest('[data-close]')) dialog.close();
    });
    dialog.addEventListener('close', function () {
      if (lastTrigger && document.contains(lastTrigger)) lastTrigger.focus();
    });
  });

  var contactDialog = document.getElementById('contact-dialog');
  var serviceDialog = document.getElementById('service-dialog');
  var serviceName = '';
  var serviceId = '';

  function openContact(trigger, type, name, id) {
    if (!contactDialog) return;
    var form = contactDialog.querySelector('form');
    form.elements.product_type.value = type || 'Produk';
    form.elements.product_name.value = name || '';
    form.elements.service_id.value = id || '';
    form.elements.source.value = type === 'Layanan EO' ? 'service' : 'consultation';
    contactDialog.querySelector('#contact-dialog-label').textContent = name ? (type + ': ' + name) : '';
    openDialog(contactDialog, trigger);
    var first = form.elements.name;
    if (first) first.focus();
  }

  document.addEventListener('click', function (e) {
    var detail = e.target.closest('.service-detail-trigger');
    if (detail && serviceDialog) {
      serviceName = detail.dataset.name || '';
      serviceId = detail.dataset.serviceId || '';
      function setText(id, value) { var el = serviceDialog.querySelector(id); if (el) el.textContent = value || ''; }
      setText('#service-dialog-title', detail.dataset.name);
      setText('#service-dialog-summary', detail.dataset.summary);
      setText('#service-dialog-description', detail.dataset.description);
      setText('#service-dialog-price', detail.dataset.price);
      var img = serviceDialog.querySelector('#service-dialog-image');
      if (detail.dataset.image) { img.src = detail.dataset.image; img.hidden = false; } else { img.hidden = true; }
      openDialog(serviceDialog, detail);
      return;
    }
    var choose = e.target.closest('.contact-trigger');
    if (choose) {
      openContact(choose, choose.dataset.productType, choose.dataset.productName, choose.dataset.serviceId);
      return;
    }
    if (e.target.closest('#service-dialog-select')) {
      var opener = lastTrigger;
      serviceDialog.close();
      openContact(opener, 'Layanan EO', serviceName, serviceId);
    }
  });

  /* ---------- Formulir WhatsApp: catat ke server, lalu buka WhatsApp ---------- */
  document.querySelectorAll('form[data-wa-form]').forEach(function (form) {
    var errorBox = form.querySelector('.form-error');
    var submit = form.querySelector('button[type="submit"]');
    function showError(text) { if (!errorBox) return; errorBox.textContent = text; errorBox.hidden = !text; }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      showError('');
      var number = document.body.dataset.wa;
      var data = new FormData(form);
      var product = [data.get('product_type'), data.get('product_name')].filter(Boolean).join(': ');
      var lines = ['Halo Admin Dhone, saya ingin berkonsultasi.'];
      if (data.get('product_name')) lines.push('Topik: ' + product);
      lines.push('Nama: ' + data.get('name'), 'No. WhatsApp: ' + data.get('phone'), 'Pesan: ' + data.get('message'));
      var waUrl = 'https://wa.me/' + number + '?text=' + encodeURIComponent(lines.join('\n'));

      // Buka tab dulu (masih di dalam klik pengguna) supaya tidak diblokir browser.
      var tab = window.open('', '_blank');
      if (tab) tab.opener = null;
      function go() {
        if (tab) tab.location.href = waUrl; else window.location.href = waUrl;
        var dialog = form.closest('dialog');
        if (dialog) dialog.close();
        form.reset();
      }
      function fail(text) { if (tab) tab.close(); showError(text); if (submit) submit.disabled = false; }

      if (submit) submit.disabled = true;
      if (product) data.set('message', '[' + product + '] ' + data.get('message'));
      fetch(form.action, { method: 'POST', body: data, headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
        .then(function (res) {
          if (res.status === 422) return res.json().then(function (j) { fail(j.message || 'Data belum lengkap. Periksa nama, nomor, dan pesan.'); });
          if (res.status === 419) return fail('Sesi habis. Muat ulang halaman lalu coba lagi.');
          if (submit) submit.disabled = false;
          go(); // pesan tetap diteruskan ke WhatsApp walau server sedang bermasalah
        })
        .catch(function () { if (submit) submit.disabled = false; go(); });
    });
  });
})();
