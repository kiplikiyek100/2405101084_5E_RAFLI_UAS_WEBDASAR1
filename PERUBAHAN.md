# Perubahan tampilan dan aksesibilitas

**Desain baru:** kobalt (aksi), kuning sinyal (tanggal/sorotan), tinta navy (teks), kertas biru-abu (latar).
Motif utama: kartu event berbentuk tiket dengan sobekan perforasi. Font: Archivo (judul) dan Hanken Grotesk (isi),
dimuat dari Google Fonts, jadi perlu internet. Tanpa internet, browser memakai font sistem.

**Keterbacaan:** semua pasangan warna lulus WCAG AA (terang dan gelap), teks minimal 13 px, dark mode mencakup
seluruh komponen termasuk admin, tema dipasang di <head> sehingga tidak berkedip.

**Konten:** tanggal berbahasa Indonesia (`tanggal_id()`), format rupiah seragam (`rupiah()`), status pesanan lengkap
(Belum dibayar, Menunggu verifikasi, Lunas, Bukti ditolak, Dibatalkan, Kedaluwarsa), langkah pemesanan konsisten 1-3,
sisa kuota dan label "Habis terjual", jumlah hasil dan "Hapus filter" di pencarian, halaman detail event (`/konser/{id}`).

**Aksesibilitas:** dialog memakai <dialog> (Esc, fokus terkunci dan kembali), aria-current di menu, target sentuh 44 px,
tampilkan kata sandi, label pada semua field, `prefers-reduced-motion`.

**Perubahan perilaku (bukan hanya tampilan):**
1. Unggah bukti pembayaran sekarang mengubah pesanan ke "Menunggu verifikasi", bukan langsung Lunas. Admin
   menyetujui atau menolak lewat Admin > Pembayaran. Sebelumnya gambar apa pun langsung membuat pesanan Lunas.
2. Bukti yang ditolak bisa diunggah ulang.
3. Formulir konsultasi EO kini benar-benar menyimpan pesan ke `eo_inquiries` sebelum membuka WhatsApp
   (sebelumnya endpoint-nya tidak pernah dipanggil, dan formulir konsultasi di halaman EO tidak berfungsi).
4. Nomor WhatsApp diatur lewat `WHATSAPP_NUMBER` di `.env` (lihat `config/.env.example`).
5. Perbaikan bug: halaman tambah/edit di admin tidak mengirim `$adminPage` (peringatan PHP dan menu tidak menyala).

File `.env` dan log TIDAK disertakan. Pakai `.env` Anda sendiri.
