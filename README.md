# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- **Nama:** Rafli Akbar Bahtiyar
- **NIM:** 2405101084
- **Kelas:** 5E
- **Program Studi:** TEKNIK INFORMATIKA
- **Mata Kuliah:** Pemrograman Web Dasar
- **Tahun Akademik:** 2025/2026

> Ganti seluruh teks dalam tanda kurung siku (`[ ... ]`) dengan identitas mahasiswa sebelum repository dikumpulkan.

## Deskripsi Aplikasi

**Dhone** adalah aplikasi web pemesanan tiket konser dan layanan Event Organizer (EO). Pengunjung dapat melihat katalog dan detail event, sedangkan pengguna yang telah membuat akun dapat memesan tiket, memilih metode pembayaran, mengunggah bukti pembayaran, melihat riwayat pesanan, serta mengirim permintaan layanan EO.

Aplikasi juga menyediakan halaman admin untuk mengelola data event, layanan EO, pengguna, pesanan, pembayaran, dan permintaan EO. Sistem menjaga kuota tiket saat pemesanan dengan transaksi database agar kuota tidak berkurang secara tidak konsisten.

## Teknologi yang Digunakan

- **Frontend:** HTML5, CSS3, JavaScript vanilla
- **Backend:** PHP Native 8.3+
- **Database:** MySQL / MariaDB
- **Akses database:** PHP PDO dengan prepared statement
- **Tools:** Visual Studio Code, Laragon, phpMyAdmin atau MySQL CLI
- **Web server:** Apache (melalui Laragon)

## Fitur yang Diimplementasikan

1. **Autentikasi pengguna** — registrasi, login, logout, session, dan pembatasan akses admin.
2. **Katalog event konser** — daftar event, pencarian berdasarkan judul/lineup, filter kota, dan halaman detail event.
3. **Pemesanan tiket** — validasi data pembeli, pembatasan maksimal lima tiket, pengecekan kuota, serta pembuatan kode pesanan unik.
4. **Pembayaran tiket** — pilihan QRIS, BCA Virtual Account, BNI Virtual Account, dan BRI Virtual Account; termasuk tampilan kode QRIS serta unggah bukti pembayaran.
5. **Riwayat dan status pesanan** — pengguna dapat melihat status pembayaran dan riwayat pembelian tiketnya.
6. **Layanan Event Organizer** — katalog layanan EO, formulir permintaan layanan, dan formulir konsultasi.
7. **Dashboard admin** — pengelolaan event, layanan EO, pengguna, pesanan, pembayaran, dan permintaan EO.
8. **Keamanan dasar** — token CSRF pada form POST, validasi input, password hashing, validasi tipe/ukuran unggahan gambar, output escaping, dan query terparameterisasi.
9. **Antarmuka responsif** — tampilan dapat digunakan pada layar desktop maupun perangkat seluler.

## Struktur Folder

```text
dhone/
├── app/
│   ├── Config/
│   │   └── database.php             # Konfigurasi koneksi PDO dan pembaca .env
│   ├── Controllers/                 # Controller autentikasi, pesanan, EO, dan admin
│   ├── Core/                        # Router, Auth, CSRF, View, Flash, Response, helper
│   └── Views/                       # File tampilan PHP
│       ├── admin/
│       ├── auth/
│       ├── concerts/
│       ├── eo/
│       ├── home/
│       ├── layouts/
│       ├── orders/
│       └── profile/
├── config/
│   └── .env.example                 # Contoh konfigurasi environment
├── database/
│   ├── migrations/                  # Struktur tabel dan perubahan skema MySQL
│   └── seeds/                       # Data awal/demo
├── public/
│   ├── assets/
│   │   ├── css/style.css
│   │   ├── images/qris-dhone.jpeg
│   │   └── js/app.js
│   ├── uploads/                     # Gambar event dan bukti pembayaran
│   └── index.php                    # Front controller aplikasi
├── routes/
│   └── web.php                      # Definisi route
├── storage/
│   └── logs/                        # Log aplikasi
├── .env                             # Konfigurasi lokal (tidak di-commit)
├── .htaccess                        # Rewrite URL Apache
└── README.md
```

## Cara Instalasi dan Menjalankan Aplikasi

### Prasyarat

- PHP 8.3 atau lebih baru dengan ekstensi `pdo_mysql` aktif.
- MySQL 8+ atau MariaDB.
- Apache dengan modul `mod_rewrite` aktif.
- Laragon direkomendasikan untuk lingkungan lokal Windows.

### Langkah instalasi

1. Clone atau unduh repository ini.

   ```bash
   git clone [URL_REPOSITORY_GITHUB] dhone
   ```

2. Pindahkan folder proyek ke direktori web server. Untuk Laragon, gunakan:

   ```text
   C:\laragon\www\dhone
   ```

3. Salin file konfigurasi contoh menjadi `.env` pada root proyek.

   **PowerShell:**

   ```powershell
   Copy-Item config\.env.example .env
   ```

4. Buka `.env`, lalu sesuaikan koneksi database. Contoh konfigurasi Laragon dengan akun `root` tanpa password:

   ```env
   APP_ENV=local
   APP_URL=http://localhost
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=dhone_db
   DB_USER=root
   DB_PASSWORD=
   WHATSAPP_NUMBER=6289525260404
   ```

5. Jalankan Apache dan MySQL melalui Laragon.

6. Buat database baru bernama `dhone_db` melalui phpMyAdmin atau MySQL CLI.

   ```sql
   CREATE DATABASE dhone_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

7. Import file database secara berurutan. Pada MySQL CLI dari folder root proyek, jalankan:

   ```powershell
   mysql -u root -p dhone_db < database\migrations\001_create_schema_mysql.sql
   mysql -u root -p dhone_db < database\migrations\003_payment_methods_mysql.sql
   mysql -u root -p dhone_db < database\migrations\004_eo_inquiries_mysql.sql
   mysql -u root -p dhone_db < database\seeds\002_demo_mysql.sql
   ```

   Jika akun MySQL tidak memakai password, hapus opsi `-p`. File `002_eo_services_mysql.sql` bersifat opsional karena tabel `eo_services` sudah tersedia pada skema awal dan file tersebut menggunakan `CREATE TABLE IF NOT EXISTS`.

8. Akses aplikasi melalui browser:

   ```text
   http://localhost/
   ```

   Jika virtual host Laragon diarahkan ke folder `public`, sesuaikan `APP_URL` dan buka domain virtual host tersebut, misalnya `http://dhone.test`.

### Akun Demo

Setelah menjalankan seed MySQL, akun admin demo adalah:

| Keterangan | Nilai |
|---|---|
| Email | `admin@dhone.test` |
| Password | `admin123` |
| Peran | Admin |

> Akun ini hanya untuk kebutuhan demo/pengujian lokal. Ganti kredensial tersebut apabila aplikasi digunakan di luar lingkungan lokal.

## Database

- **DBMS:** MySQL / MariaDB
- **Versi yang diuji:** MySQL 8.4.3 (Laragon)
- **Nama database:** `dhone_db`
- **File skema utama:** `database/migrations/001_create_schema_mysql.sql`
- **File perubahan skema:**
  - `database/migrations/003_payment_methods_mysql.sql`
  - `database/migrations/004_eo_inquiries_mysql.sql`
- **File data awal:** `database/seeds/002_demo_mysql.sql`

Tabel utama pada aplikasi meliputi `users`, `concerts`, `orders`, `payments`, `eo_requests`, `eo_services`, dan `eo_inquiries`.

## Screenshot Hasil Implementasi

Simpan screenshot hasil implementasi pada folder `screenshots/` sebelum pengumpulan, misalnya:

1. Halaman beranda dan katalog event.
2. Halaman registrasi atau login.
3. Form pemesanan tiket.
4. Halaman pembayaran QRIS.
5. Riwayat pembelian pengguna.
6. Halaman layanan EO.
7. Dashboard admin.

## Referensi

- [Dokumentasi PHP — PDO](https://www.php.net/manual/en/book.pdo.php)
- [Dokumentasi PHP — Password Hashing](https://www.php.net/manual/en/book.password.php)
- [Dokumentasi MySQL 8.4](https://dev.mysql.com/doc/)
- [OWASP Cross-Site Request Forgery Prevention Cheat Sheet](https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html)
- Aset kode QRIS pada halaman pembayaran berasal dari dokumen QRIS yang diberikan untuk kebutuhan aplikasi ini.
