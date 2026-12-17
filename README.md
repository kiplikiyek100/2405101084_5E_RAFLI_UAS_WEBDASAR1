# Dhone — Rancangan Ulang

Fondasi aplikasi tiket konser dan jasa Event Organizer berbasis **PHP 8.3 native** serta **PostgreSQL**, dibuat dari spesifikasi `PRD.md`.

## Menjalankan lokal

1. Salin `config/.env.example` menjadi `.env`, lalu sesuaikan kredensial PostgreSQL dan `APP_URL`.
2. Buat database sesuai `DB_NAME`.
3. Jalankan migrasi dan seed melalui pgAdmin atau `psql`:
   ```powershell
   psql -U postgres -d dhone_uts_v2 -f database/migrations/001_create_schema.sql
   psql -U postgres -d dhone_uts_v2 -f database/seeds/001_demo.sql
   ```
4. Arahkan Apache/Laragon document root ke folder `public/`, atau buka `http://localhost/PROJEK%20UAS/public/`.

## Yang tersedia

- Router/front controller dan layout terpusat (navbar, footer, flash message).
- Tampilan beranda, katalog, login, registrasi, profil, riwayat, EO, dan dashboard admin.
- CSRF untuk seluruh form POST yang aktif, session cookie aman, regenerasi session saat login, escape output, serta query login/register terparameterisasi.
- Skema migrasi PostgreSQL dengan status, constraint, foreign key, dan indeks sesuai PRD.
- Tema gelap, menu mobile, fokus keyboard, dan desain responsif.

## Tahap implementasi berikutnya

Controller, repository, dan service untuk katalog dari database, transaksi pesanan terkunci (`FOR UPDATE`), upload pembayaran, verifikasi admin, serta permintaan EO perlu dihubungkan sesuai Fase 2–3 PRD.
