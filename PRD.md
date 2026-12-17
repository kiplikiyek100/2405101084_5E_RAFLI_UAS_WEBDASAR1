# PRD — Rancangan Ulang Dhone.com

**Status:** usulan rancangan ulang (belum diimplementasikan)  
**Teknologi tetap:** PHP 8.3 native, PostgreSQL, HTML, CSS, JavaScript vanilla  
**Tujuan:** menyederhanakan struktur kode, memperjelas alur bisnis tiket/EO, memperbaiki keamanan dasar, dan menjaga aplikasi mudah dikerjakan untuk proyek akademik.

---

## 1. Ringkasan Produk

Dhone.com adalah aplikasi web untuk:

1. melihat dan membeli tiket konser;
2. mengunggah bukti pembayaran dan menunggu verifikasi;
3. mengirim permintaan jasa Event Organizer (EO);
4. melihat profil dan riwayat pembelian;
5. mengelola konser serta memverifikasi pembayaran sebagai admin.

### Peran pengguna

| Peran | Hak akses |
|---|---|
| Pengunjung | Melihat beranda, konser, detail konser, jasa EO, kontak, masuk/daftar. |
| Pengguna | Seluruh akses pengunjung, membuat pesanan, pembayaran, profil, riwayat pembelian, dan permintaan EO. |
| Admin | Dashboard, manajemen konser, verifikasi pembayaran, daftar permintaan EO, dan laporan ringkas. |

---

## 2. Hasil Analisis Sistem Saat Ini

### 2.1 Frontend

**Yang sudah ada**

- PHP merender halaman secara server-side.
- Satu stylesheet utama: `assets/css/style.css`.
- Navbar terpusat pada fungsi `site_nav()` di `fungsi.php`.
- JavaScript navbar (`assets/js/navbar.js`) mengelola dark mode, hamburger, dan penutupan dropdown akun.
- Halaman utama mencakup katalog konser, detail, login/daftar, profil, riwayat, pembayaran, jasa EO, dan admin.

**Masalah / utang teknis**

1. Banyak halaman masih ditulis satu baris sangat panjang, khususnya `konser.php` dan `riwayat.php`. Ini sulit dirawat dan direview.
2. Template UI berulang di sejumlah halaman (head, footer, notifikasi, navbar lama). Navbar sudah mulai dipusatkan, tetapi footer dan layout belum.
3. `assets/js/main.js` berisi alur aplikasi lama berbasis `localStorage` (login, pesanan, data konser) sementara aplikasi aktif memakai PHP dan PostgreSQL. File tersebut menimbulkan kebingungan dan perlu dihapus setelah dipastikan tidak dipakai.
4. `style.css` mencampur tema ungu lama dengan perubahan hijau terbaru. Ada duplikasi deklarasi `.logo`, serta aturan dark mode belum mencakup semua komponen seperti tabel, input, pembayaran, dan footer.
5. Pada `style.css` terdapat tanda `}` ekstra setelah aturan `.portfolio-info` (sekitar baris 727). CSS setelahnya masih dapat dibaca browser, tetapi perlu dibersihkan agar struktur stylesheet valid dan mudah dipelihara.
6. Link `Kontak Kami` diarahkan ke `jasa-eo.php#kontak`; ini adalah solusi sementara. Kontak idealnya menjadi section/layout global atau halaman tersendiri.

### 2.2 Backend PHP

**Yang sudah baik**

- Akses database parameterized memakai `pg_query_params()`, sehingga risiko SQL injection pada query utama berkurang.
- Password menggunakan `password_hash()` / `password_verify()`.
- Autentikasi dan otorisasi dasar sudah ada: `require_login()` serta `require_admin()`.
- Pemesanan memakai transaksi dan `SELECT ... FOR UPDATE`, yang tepat untuk mengunci kuota konser saat pesanan dibuat.
- Validasi MIME upload bukti pembayaran menggunakan `finfo` dan daftar ekstensi yang diizinkan.

**Masalah / risiko**

1. `koneksi.php` menyimpan host, nama database, user, dan password PostgreSQL langsung di source code. Kredensial harus dipindahkan ke `.env`/konfigurasi lokal yang tidak di-commit.
2. Tidak ada token CSRF untuk semua form POST (login, daftar, order, upload, aksi admin). Ini harus ditambahkan.
3. Session tidak diregenerasi setelah login; perlu `session_regenerate_id(true)` untuk mengurangi risiko session fixation.
4. Redirect menerima nilai `redirect` dari request tanpa validasi URL lokal. Harus dibatasi hanya ke path/halaman internal yang diizinkan agar tidak terjadi open redirect.
5. Endpoint `proses-admin.php` melakukan banyak aksi berdasarkan string `action` dalam satu file, tanpa pemisahan service dan validasi yang rapi. Lebih baik dipisah menurut resource/fitur.
6. Penghapusan konser belum menjelaskan penanganan pesanan terkait. Pada skema saat ini foreign key `orders.concert_id` tidak memiliki kebijakan `ON DELETE`; penghapusan akan gagal bila konser sudah dipesan. UI perlu menolak dengan pesan yang jelas atau menggunakan status `archived`.
7. Upload bukti pembayaran disimpan di folder yang dapat diakses publik. Untuk aplikasi nyata, file perlu disimpan di luar web root atau dilayani melalui endpoint dengan cek otorisasi.
8. Belum ada penanganan error database yang konsisten, logging aplikasi, rate limiting login, validasi tanggal, dan validasi format nomor telepon.
9. Admin bawaan dengan kata sandi yang diketahui publik cocok hanya untuk demo. Akun seed harus diganti saat deploy dan tidak ditulis sebagai kredensial produksi di dokumentasi publik.

### 2.3 Database PostgreSQL

**Tabel aktif**

| Tabel | Fungsi |
|---|---|
| `users` | Akun dan peran pengguna. |
| `concerts` | Data konser dan kuota. |
| `orders` | Pesanan tiket. |
| `payments` | Bukti serta status pembayaran satu pesanan. |
| `eo_requests` | Permintaan layanan EO. |

**Masalah / peluang perbaikan**

1. `orders` mencampur data transaksi dan data tiket. Untuk versi sederhana boleh, tetapi e-ticket/QR di README belum memiliki tabel dan belum diimplementasikan.
2. `payments` tidak menyimpan `metode_pembayaran`, walaupun form pembayaran mengirim nilai metode. Data tersebut perlu disimpan.
3. Status disimpan sebagai `VARCHAR`; lebih konsisten jika menggunakan `CHECK` yang lengkap atau PostgreSQL `ENUM`.
4. Belum ada `updated_at`, audit status, indeks untuk query dashboard/riwayat, atau histori verifikasi.
5. Tabel tidak menggunakan skema migrasi versi. `database.sql` hanya cocok untuk instalasi awal.
6. Seed konser memakai `ON CONFLICT DO NOTHING` tanpa unique key bisnis; perilakunya bergantung pada konflik apa pun yang kebetulan terjadi.

---

## 3. Sasaran Rancangan Ulang

### Sasaran utama

- Struktur PHP modular, mudah dipahami mahasiswa, tanpa framework wajib.
- Satu sumber kebenaran untuk layout, validasi, otorisasi, dan akses data.
- Alur pembelian aman: kuota tidak oversell, status pesanan jelas, bukti pembayaran terhubung dengan pesanan.
- UI konsisten, responsif, dan accessible untuk keyboard.
- Database memiliki constraint dan indeks yang mendukung use case aplikasi.

### Di luar cakupan fase pertama

- Payment gateway otomatis.
- QR scanner/e-ticket produksi.
- Email/WhatsApp provider sungguhan.
- Multi-vendor EO, refund otomatis, dan analitik lanjutan.

---

## 4. Struktur Folder Target

```text
PROJEK UTS/
├── app/
│   ├── Config/
│   │   └── database.php
│   ├── Core/
│   │   ├── Auth.php
│   │   ├── Csrf.php
│   │   ├── Flash.php
│   │   ├── Response.php
│   │   ├── Validator.php
│   │   └── View.php
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── ConcertController.php
│   │   ├── OrderController.php
│   │   ├── PaymentController.php
│   │   ├── ProfileController.php
│   │   ├── EoRequestController.php
│   │   └── AdminController.php
│   ├── Repositories/
│   │   ├── UserRepository.php
│   │   ├── ConcertRepository.php
│   │   ├── OrderRepository.php
│   │   ├── PaymentRepository.php
│   │   └── EoRequestRepository.php
│   ├── Services/
│   │   ├── OrderService.php
│   │   ├── PaymentService.php
│   │   └── UploadService.php
│   └── Views/
│       ├── layouts/        # head, navbar, footer, flash
│       ├── auth/
│       ├── concerts/
│       ├── orders/
│       ├── profile/
│       ├── eo/
│       └── admin/
├── config/
│   └── .env.example
├── database/
│   ├── migrations/
│   └── seeds/
├── public/
│   ├── index.php           # front controller/router sederhana
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   └── uploads/            # idealnya tidak public pada deployment produksi
├── routes/
│   └── web.php
├── storage/
│   └── logs/
├── tests/
└── README.md
```

Untuk kompatibilitas XAMPP sederhana, `public/` dapat menjadi document root. Bila belum bisa mengubah document root, file entry tetap dapat berada di root tetapi modul `app/` dan `database/` tetap dipakai.

---

## 5. Rancangan Arsitektur PHP

### 5.1 Alur request

```text
Browser → public/index.php → Router → Controller → Service → Repository → PostgreSQL
                                     ↓
                                  View/Layout → HTML
```

### 5.2 Tanggung jawab komponen

| Komponen | Tanggung jawab |
|---|---|
| Router | Memetakan HTTP method + URL ke controller. |
| Controller | Mengambil input, memanggil service, memilih response/view. Tidak menulis SQL. |
| Service | Aturan bisnis dan transaksi: pesan tiket, unggah pembayaran, verifikasi admin. |
| Repository | Seluruh query PostgreSQL parameterized. |
| View | HTML/PHP tampilan saja, memakai layout partial. |
| Core | Auth, CSRF, validasi, flash message, redirect, escaping, logging. |

### 5.3 Route inti

| Method | URL | Aksi | Akses |
|---|---|---|---|
| GET | `/` | Beranda | Publik |
| GET | `/konser` | Katalog konser | Publik |
| GET | `/konser/{id}` | Detail konser | Publik |
| GET/POST | `/login` | Form/proses login | Publik |
| GET/POST | `/register` | Form/proses registrasi | Publik |
| POST | `/logout` | Logout dengan CSRF | Login |
| GET | `/profil` | Profil | Login |
| GET | `/riwayat-pembelian` | Riwayat pesanan | Login |
| POST | `/konser/{id}/pesan` | Buat pesanan | Login |
| GET/POST | `/pesanan/{kode}/pembayaran` | Halaman/proses bukti bayar | Pemilik pesanan |
| GET/POST | `/permintaan-eo` | Daftar/buat permintaan EO | Login |
| GET | `/admin` | Dashboard | Admin |
| POST | `/admin/konser` | Buat konser | Admin |
| POST | `/admin/konser/{id}/arsipkan` | Arsipkan konser | Admin |
| POST | `/admin/pembayaran/{id}/verifikasi` | Verifikasi pembayaran | Admin |

---

## 6. Rancangan Database Target

### 6.1 Prinsip

- Gunakan migrasi bernomor, misalnya `001_create_users.sql`, bukan satu file SQL besar saja.
- Semua nominal memakai `NUMERIC(12,2)`.
- Semua tanggal pencatatan memakai `TIMESTAMPTZ`.
- Jangan menghapus konser yang memiliki pesanan; gunakan `status = 'draft' | 'published' | 'archived'`.
- Simpan status dengan `CHECK` constraint yang eksplisit.

### 6.2 Tabel inti yang disarankan

#### `users`

```sql
CREATE TABLE users (
  id BIGSERIAL PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  phone VARCHAR(25) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'customer'
    CHECK (role IN ('customer', 'admin')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
```

#### `concerts`

```sql
CREATE TABLE concerts (
  id BIGSERIAL PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  city VARCHAR(80) NOT NULL,
  event_at TIMESTAMPTZ NOT NULL,
  venue VARCHAR(150),
  base_price NUMERIC(12,2) NOT NULL CHECK (base_price >= 0),
  quota INTEGER NOT NULL CHECK (quota >= 0),
  image_path VARCHAR(255),
  description TEXT NOT NULL,
  lineup TEXT,
  status VARCHAR(20) NOT NULL DEFAULT 'draft'
    CHECK (status IN ('draft', 'published', 'archived')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_concerts_status_event_at ON concerts(status, event_at);
```

#### `orders`

```sql
CREATE TABLE orders (
  id BIGSERIAL PRIMARY KEY,
  code VARCHAR(32) NOT NULL UNIQUE,
  user_id BIGINT NOT NULL REFERENCES users(id),
  concert_id BIGINT NOT NULL REFERENCES concerts(id),
  buyer_name VARCHAR(100) NOT NULL,
  buyer_email VARCHAR(120) NOT NULL,
  buyer_phone VARCHAR(25) NOT NULL,
  quantity SMALLINT NOT NULL CHECK (quantity BETWEEN 1 AND 5),
  unit_price NUMERIC(12,2) NOT NULL CHECK (unit_price >= 0),
  total_amount NUMERIC(12,2) NOT NULL CHECK (total_amount >= 0),
  status VARCHAR(30) NOT NULL DEFAULT 'awaiting_payment'
    CHECK (status IN ('awaiting_payment', 'awaiting_verification', 'paid', 'cancelled', 'expired')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_orders_user_created ON orders(user_id, created_at DESC);
CREATE INDEX idx_orders_status_created ON orders(status, created_at DESC);
```

#### `payments`

```sql
CREATE TABLE payments (
  id BIGSERIAL PRIMARY KEY,
  order_id BIGINT NOT NULL UNIQUE REFERENCES orders(id) ON DELETE CASCADE,
  method VARCHAR(30) NOT NULL CHECK (method IN ('bca_transfer', 'bri_transfer', 'dana')),
  proof_path VARCHAR(255) NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'submitted'
    CHECK (status IN ('submitted', 'accepted', 'rejected')),
  reviewed_by BIGINT REFERENCES users(id),
  reviewed_at TIMESTAMPTZ,
  review_note TEXT,
  created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_payments_status_created ON payments(status, created_at DESC);
```

#### `eo_requests`

```sql
CREATE TABLE eo_requests (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT REFERENCES users(id) ON DELETE SET NULL,
  contact_name VARCHAR(100) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  event_type VARCHAR(100) NOT NULL,
  event_date DATE NOT NULL,
  detail TEXT NOT NULL,
  status VARCHAR(30) NOT NULL DEFAULT 'submitted'
    CHECK (status IN ('submitted', 'in_review', 'quoted', 'accepted', 'rejected')),
  admin_note TEXT,
  created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_eo_requests_status_created ON eo_requests(status, created_at DESC);
```

### 6.3 Transaksi pemesanan

1. Mulai transaksi.
2. Baca konser `FOR UPDATE` dan pastikan status `published`.
3. Validasi kuota dan jumlah tiket.
4. Buat `orders` dengan snapshot `unit_price` dan data pembeli.
5. Kurangi kuota dengan kondisi aman (`UPDATE ... WHERE quota >= :quantity`).
6. Commit. Jika salah satu langkah gagal, rollback.

### 6.4 Migrasi dari database saat ini

1. Backup database `dhone_uts` melalui pgAdmin sebelum perubahan.
2. Buat database baru untuk pengembangan, misalnya `dhone_uts_v2`.
3. Jalankan migrasi target dan seed data konser/admin lokal.
4. Migrasikan data lama dengan pemetaan: `nama → name`, `harga → base_price`, `tanggal → event_at`, `jumlah → quantity`, `total → total_amount`.
5. Uji registrasi, login, pemesanan, upload, verifikasi, profil, dan permintaan EO.
6. Baru arahkan konfigurasi environment ke database baru.

---

## 7. Kebutuhan Fungsional

### 7.1 Autentikasi dan profil

- Pengunjung dapat daftar dan login sebagai customer.
- Admin hanya dibuat lewat seed/admin management, bukan dari form register.
- Setelah login, session ID diregenerasi.
- Navbar login menampilkan profil dan dropdown berisi Profil, Riwayat Pembelian, serta Logout.
- Logout menggunakan method POST dan token CSRF.
- Profil menampilkan data dasar serta jumlah pesanan.

### 7.2 Konser dan pesanan

- Katalog hanya menampilkan konser `published` dan dapat difilter berdasarkan kota/tanggal/kata kunci.
- Detail menampilkan harga, kuota, waktu, lokasi, poster, dan lineup.
- Pengguna hanya dapat memesan 1–5 tiket per transaksi.
- Riwayat menampilkan kode, konser, kuantitas, total, status, waktu pesanan, dan aksi bayar ulang jika masih menunggu.

### 7.3 Pembayaran

- Pengguna hanya boleh mengunggah bukti untuk pesanan miliknya.
- Upload menerima JPEG, PNG, WEBP; batas ukuran dikonfigurasi, misalnya 2 MB.
- File diberi nama acak dan path disimpan di DB.
- Admin menerima daftar bukti berstatus `submitted`, dapat menerima atau menolak dengan catatan.
- Status `orders` dan `payments` harus selalu berubah dalam satu transaksi.

### 7.4 EO

- Pengguna dapat mengirim permintaan EO.
- Pengguna dapat melihat daftar permintaan miliknya dan statusnya.
- Admin dapat memperbarui status dan menambahkan catatan.

### 7.5 Admin

- Dashboard ringkas: konser aktif, pesanan per status, pembayaran menunggu, permintaan EO menunggu, omzet pembayaran diterima.
- Konser dapat dibuat, diubah, dan diarsipkan.
- Tidak ada delete permanen untuk data yang telah terkait transaksi.

---

## 8. Kebutuhan Nonfungsional dan Keamanan

| Area | Ketentuan minimum |
|---|---|
| Konfigurasi | `.env` lokal untuk DB; `.env.example` tanpa password; `.env` masuk `.gitignore`. |
| SQL | Hanya prepared/parameterized query. |
| XSS | Escape seluruh output dinamis dengan helper `e()`. |
| CSRF | Token untuk seluruh request yang mengubah data. |
| Session | Cookie `HttpOnly`, `SameSite=Lax`; regenerate saat login; destroy saat logout. |
| Upload | Validasi error, ukuran, MIME, ekstensi; nama random; jangan percaya nama file user. |
| Otorisasi | Cek pemilik resource untuk pesanan, pembayaran, dan request EO. |
| Error | Pesan user aman; detail teknis dicatat ke log. |
| Aksesibilitas | Tombol punya label, menu bisa keyboard, focus terlihat, kontras cukup. |
| Responsif | Breakpoint mobile; menu hamburger; tabel dapat scroll horizontal. |

---

## 9. Rancangan UI/Frontend

### Design system

- Tetapkan satu palet warna utama. Jika menggunakan hijau navbar (`#0F9D58`), ubah warna tombol, focus state, status, dan hover secara konsisten; jangan campur aksen ungu lama tanpa alasan.
- Gunakan CSS custom properties untuk warna, radius, spacing, shadow, dan typography.
- Pecah CSS menjadi: `base.css`, `layout.css`, `components.css`, `pages.css`, `themes.css` (atau tetap satu file tetapi dengan section yang tegas).
- Gunakan partial `layout/header.php`, `layout/navbar.php`, `layout/footer.php`, `layout/flash.php`.

### Navbar target

- Desktop: logo, Beranda, Event, Jasa EO, Kontak, pengubah tema, dan menu akun.
- Mobile: tombol hamburger, menu vertikal, tombol tema, profil/menu akun.
- Dropdown akun: fokus keyboard benar, tutup saat klik luar atau `Escape`, item per baris, dan tautan aktif.
- Hindari menyisipkan `<script>` berulang dari fungsi view; layout utama sebaiknya memuat JS sekali di akhir `<body>`.

---

## 10. Rencana Implementasi Bertahap

### Fase 0 — Stabilkan proyek saat ini

1. Backup DB dan source code.
2. Bersihkan CSS: tanda kurung ekstra, duplikasi warna/selector, tema dark mode.
3. Hapus atau pisahkan `assets/js/main.js` setelah memastikan tidak ada halaman yang menggunakannya.
4. Pisahkan HTML yang satu baris menjadi format rapi.
5. Pindahkan navbar/footer ke partial view.

### Fase 1 — Fondasi aplikasi

1. Tambahkan `.env`, loader konfigurasi, dan `.gitignore`.
2. Buat router sederhana, base controller, helper response/view/flash/auth/CSRF.
3. Pindahkan query dari halaman/proses ke repository.
4. Pindahkan aturan bisnis pesanan dan pembayaran ke service.

### Fase 2 — Database dan alur inti

1. Buat migrasi tabel target dan indeks.
2. Implementasikan order transaction yang robust.
3. Simpan metode pembayaran, status review, dan data admin reviewer.
4. Tambahkan status konser (draft/published/archived).

### Fase 3 — Fitur pengguna dan admin

1. Profil editable dan riwayat pembelian yang lengkap.
2. Status/riwayat request EO untuk pengguna serta admin.
3. CRUD konser yang aman dengan arsip, bukan delete.
4. Dashboard admin dan laporan ringkas.

### Fase 4 — Kualitas

1. Test manual end-to-end dan minimal test PHP untuk service penting.
2. Uji responsif browser mobile/desktop.
3. Uji semua role dan negative cases (kuota habis, upload invalid, akses tanpa login, akses admin oleh user).
4. Dokumentasikan instalasi dan kredensial demo secara aman.

---

## 11. Kriteria Penerimaan

Rancangan ulang dianggap selesai jika:

- [ ] Konfigurasi database tidak lagi menyimpan password di source code yang di-commit.
- [ ] Semua form POST memakai CSRF dan semua aksi sensitif mengecek otorisasi.
- [ ] Semua halaman memakai layout/navbar/footer terpusat.
- [ ] Tidak ada lagi alur aktif berbasis `localStorage` yang bersaing dengan database.
- [ ] Pesanan tidak dapat melampaui kuota saat dua request terjadi bersamaan.
- [ ] Pembayaran menyimpan metode, bukti, status, reviewer, dan waktu review.
- [ ] Pengguna hanya melihat data pesanan/EO miliknya.
- [ ] Admin dapat mengelola konser tanpa menghapus transaksi historis.
- [ ] Tampilan navbar, dropdown profil, dark mode, dan mobile menu berfungsi di desktop maupun ponsel.
- [ ] Semua halaman penting diuji: register, login, logout, order, upload, verifikasi, profil, riwayat, EO, admin.

---

## 12. Catatan Prioritas

Untuk tugas UTS, implementasi paling bernilai dan realistis adalah: **rapikan struktur PHP, perbaiki keamanan dasar (CSRF/session/config), rapikan database status + indeks, dan selesaikan alur order/pembayaran/admin**. QR ticketing, scanner, payment gateway, dan notifikasi eksternal sebaiknya menjadi fase lanjutan setelah inti tersebut stabil.
