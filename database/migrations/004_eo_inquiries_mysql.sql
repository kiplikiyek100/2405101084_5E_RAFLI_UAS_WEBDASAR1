CREATE TABLE IF NOT EXISTS eo_inquiries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id BIGINT UNSIGNED NULL,
  contact_name VARCHAR(100) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  message TEXT NOT NULL,
  source ENUM('service','consultation') NOT NULL DEFAULT 'service',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_eo_inquiries_service FOREIGN KEY (service_id) REFERENCES eo_services(id) ON DELETE SET NULL,
  INDEX idx_eo_inquiries_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
