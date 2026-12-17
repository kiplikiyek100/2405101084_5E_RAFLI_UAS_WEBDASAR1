-- Ganti kata sandi seed ini di lingkungan selain demo.
INSERT INTO users (name,email,phone,password_hash,role)
VALUES ('Administrator','admin@dhone.test','081200000000','$2y$10$RzZWifaaZVH6TUfATzn3tOYAk32kFQjkRt0yLhmq8xpLJE2Wc08Ma','admin')
ON CONFLICT (email) DO NOTHING;
