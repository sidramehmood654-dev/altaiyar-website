-- AL TAIYAR UPVC & ALUMINIUM — Database Schema
-- Import this file in phpMyAdmin (or via mysql CLI) on your hosting account.
-- Charset/collation set for compatibility with standard shared hosting (cPanel/MySQL 5.7+/8).

SET NAMES utf8mb4;
SET time_zone = '+05:00';

-- ---------------------------------------------------------
-- Admin users (for the /admin dashboard login)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(100) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Login attempts (admin brute-force protection — see includes/functions.php).
-- For an existing database, database/migration_phase3.sql adds this table.
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS login_attempts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  success TINYINT(1) DEFAULT 0,
  INDEX idx_login_attempts_lookup (username, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Product categories (fixed set from the business discovery doc,
-- but kept as a table so an admin can rename/reorder without a code change)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (name, slug, sort_order) VALUES
  ('UPVC Windows', 'upvc-windows', 1),
  ('UPVC Doors', 'upvc-doors', 2),
  ('Aluminium Windows', 'aluminium-windows', 3),
  ('Aluminium Doors', 'aluminium-doors', 4),
  ('Sliding Systems', 'sliding-systems', 5),
  ('Glass Work', 'glass-work', 6)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- ---------------------------------------------------------
-- Products (no public pricing — "Request a Quote" only)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  profile_system VARCHAR(100) DEFAULT NULL, -- e.g. "Buraq Profiles" — only set when confirmed
  image VARCHAR(255) DEFAULT NULL,          -- path under /uploads/products/
  is_featured TINYINT(1) DEFAULT 0,
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  -- RESTRICT (not CASCADE): deleting a category must never silently delete its products
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Gallery ("Our Work") — grouped by category, no invented project names
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS gallery (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED DEFAULT NULL,   -- nullable: some photos are general/residential
  label VARCHAR(150) DEFAULT NULL,         -- optional short caption, no fabricated project details
  image VARCHAR(255) NOT NULL,             -- path under /uploads/gallery/ or /assets/images/gallery/
  is_active TINYINT(1) DEFAULT 1,
  sort_order INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Quote requests submitted from the public Contact / Get a Quote form
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS quote_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  email VARCHAR(150) DEFAULT NULL,
  city VARCHAR(100) DEFAULT NULL,
  category_id INT UNSIGNED DEFAULT NULL,
  message TEXT,
  status ENUM('new','contacted','quoted','closed') DEFAULT 'new',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Testimonials — table exists for future use but ships EMPTY.
-- Do not seed with placeholder/fake reviews.
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(150) NOT NULL,
  review TEXT NOT NULL,
  rating TINYINT DEFAULT 5,
  is_active TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------
-- Site settings (simple key/value store editable from the admin panel)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS settings (
  setting_key VARCHAR(100) PRIMARY KEY,
  setting_value TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO settings (setting_key, setting_value) VALUES
  ('site_name', 'AL TAIYAR UPVC & ALUMINIUM'),
  ('tagline', 'Quality. Craftsmanship. Built to Last.'),
  ('key_message', 'Quality that Protects. Design that Shines.'),
  ('phone_1', '0328-5124710'),
  ('phone_2', '0314-5532636'),
  ('phone_3', '0344-2493787'),
  ('whatsapp', '923285124710'),
  ('email', 'altaiyar03@gmail.com'),
  ('address', 'Japan Road, Near Gate #5, Naval Anchorage, Islamabad'),
  ('areas_served', 'Islamabad, Rawalpindi, and nearby areas'),
  ('google_maps_link', 'https://www.google.com/maps?q=33.5632233,73.2006849&z=17&hl=en'),
  ('year_established', '2026')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- ---------------------------------------------------------
-- Admin account - created LOCKED.
-- No usable password ships with this file. The placeholder below is not a valid
-- password hash, so nobody can log in until you set your own password.
-- After importing, follow "Set your admin password" in README.md: generate a
-- bcrypt hash on your own computer and run the one-line UPDATE shown there.
-- (Re-importing this file never changes an admin password that is already set.)
-- ---------------------------------------------------------
INSERT INTO admin_users (username, password_hash, full_name) VALUES
  ('admin', '!LOCKED-set-your-password-see-README', 'Hammad Nawab')
ON DUPLICATE KEY UPDATE username = VALUES(username);
