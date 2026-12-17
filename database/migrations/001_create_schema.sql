CREATE TABLE users (
 id BIGSERIAL PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(120) NOT NULL UNIQUE,
 phone VARCHAR(25) NOT NULL, password_hash VARCHAR(255) NOT NULL,
 role VARCHAR(20) NOT NULL DEFAULT 'customer' CHECK (role IN ('customer','admin')),
 created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE concerts (
 id BIGSERIAL PRIMARY KEY, title VARCHAR(150) NOT NULL, city VARCHAR(80) NOT NULL, event_at TIMESTAMPTZ NOT NULL,
 venue VARCHAR(150), base_price NUMERIC(12,2) NOT NULL CHECK (base_price >= 0), quota INTEGER NOT NULL CHECK (quota >= 0),
 image_path VARCHAR(255), description TEXT NOT NULL, lineup TEXT,
 status VARCHAR(20) NOT NULL DEFAULT 'draft' CHECK (status IN ('draft','published','archived')),
 created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE orders (
 id BIGSERIAL PRIMARY KEY, code VARCHAR(32) NOT NULL UNIQUE, user_id BIGINT NOT NULL REFERENCES users(id), concert_id BIGINT NOT NULL REFERENCES concerts(id),
 buyer_name VARCHAR(100) NOT NULL, buyer_email VARCHAR(120) NOT NULL, buyer_phone VARCHAR(25) NOT NULL,
 quantity SMALLINT NOT NULL CHECK (quantity BETWEEN 1 AND 5), unit_price NUMERIC(12,2) NOT NULL CHECK (unit_price >= 0), total_amount NUMERIC(12,2) NOT NULL CHECK (total_amount >= 0),
 status VARCHAR(30) NOT NULL DEFAULT 'awaiting_payment' CHECK (status IN ('awaiting_payment','awaiting_verification','paid','cancelled','expired')),
 created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE payments (
 id BIGSERIAL PRIMARY KEY, order_id BIGINT NOT NULL UNIQUE REFERENCES orders(id) ON DELETE CASCADE,
 method VARCHAR(30) NOT NULL CHECK (method IN ('bca_transfer','bri_transfer','dana')), proof_path VARCHAR(255) NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'submitted' CHECK (status IN ('submitted','accepted','rejected')),
 reviewed_by BIGINT REFERENCES users(id), reviewed_at TIMESTAMPTZ, review_note TEXT,
 created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE eo_requests (
 id BIGSERIAL PRIMARY KEY, user_id BIGINT REFERENCES users(id) ON DELETE SET NULL, contact_name VARCHAR(100) NOT NULL,
 phone VARCHAR(25) NOT NULL, event_type VARCHAR(100) NOT NULL, event_date DATE NOT NULL, detail TEXT NOT NULL,
 status VARCHAR(30) NOT NULL DEFAULT 'submitted' CHECK (status IN ('submitted','in_review','quoted','accepted','rejected')),
 admin_note TEXT, created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);
CREATE INDEX idx_concerts_status_event_at ON concerts(status,event_at);
CREATE INDEX idx_orders_user_created ON orders(user_id,created_at DESC);
CREATE INDEX idx_orders_status_created ON orders(status,created_at DESC);
CREATE INDEX idx_payments_status_created ON payments(status,created_at DESC);
CREATE INDEX idx_eo_requests_status_created ON eo_requests(status,created_at DESC);
