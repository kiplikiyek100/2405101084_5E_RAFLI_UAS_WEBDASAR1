-- Jalankan setelah 001_create_schema_mysql.sql.
-- Password akun admin: password (ganti pada lingkungan non-demo).
INSERT INTO users (name, email, phone, password_hash, role) VALUES
('Administrator', 'admin@dhone.test', '081200000000', '$2y$10$BsAALPf3oUP9U8vT979PjOwkONJHmXiNGeXGyExAhUz5EpIB7Yvb2', 'admin')
ON DUPLICATE KEY UPDATE name = VALUES(name), role = VALUES(role), password_hash = VALUES(password_hash);

INSERT INTO concerts (title, city, event_at, venue, base_price, quota, description, lineup, status) VALUES
('Live at Night', 'Jakarta', '2027-12-20 19:00:00', 'Dhone Arena', 150000, 1000, 'Konser malam dengan penampilan musisi pilihan.', 'Dhone Artists', 'published'),
('Echo Festival', 'Bandung', '2027-01-11 16:00:00', 'Lapangan Harmoni', 125000, 1500, 'Festival musik lintas genre untuk semua penikmat musik.', 'Echo Collective', 'published'),
('Soundwave', 'Surabaya', '2027-01-24 18:30:00', 'Surabaya Convention Hall', 175000, 800, 'Malam musik dengan tata panggung imersif.', 'Soundwave Lineup', 'published');
