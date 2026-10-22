-- AL TAIYAR — Phase 3 security hardening migration
--
-- SAFE TO RUN ON AN EXISTING DATABASE, AND SAFE TO RUN MORE THAN ONCE: this
-- script only adds a new table and adjusts one foreign key constraint. It does
-- NOT delete, truncate, or modify any existing rows in any table. If you are
-- setting up a brand new database from database/schema.sql, you do not need
-- this file — schema.sql already includes these changes.
--
-- Run it in phpMyAdmin (SQL tab) or with the mysql CLI against your existing
-- database.

SET NAMES utf8mb4;

-- ---------------------------------------------------------
-- 1. Login attempts (admin brute-force protection)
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
-- 2. products.category_id — change ON DELETE CASCADE to RESTRICT, so deleting
--    a category can never silently delete all of its products. (There is no
--    category-delete screen today; this closes a future footgun and changes no
--    existing data.) The other two foreign keys to categories (gallery and
--    quote_requests) are ON DELETE SET NULL and are intentionally left alone.
-- ---------------------------------------------------------
SET @has_new_fk = (
  SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'products'
    AND CONSTRAINT_NAME = 'fk_products_category'
);

SET @old_fk = (
  SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'products'
    AND COLUMN_NAME = 'category_id'
    AND REFERENCED_TABLE_NAME = 'categories'
    AND CONSTRAINT_NAME <> 'fk_products_category'
  LIMIT 1
);

-- Drop the old (auto-named) foreign key, if it is still there
SET @drop_sql = IF(@old_fk IS NOT NULL,
  CONCAT('ALTER TABLE products DROP FOREIGN KEY `', @old_fk, '`'),
  'SELECT 1');
PREPARE stmt FROM @drop_sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Add it back as a named RESTRICT constraint (skipped if already applied)
SET @add_sql = IF(@has_new_fk = 0,
  'ALTER TABLE products ADD CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT',
  'SELECT 1');
PREPARE stmt2 FROM @add_sql;
EXECUTE stmt2;
DEALLOCATE PREPARE stmt2;

-- ---------------------------------------------------------
-- Note on timezone: no schema change is needed. includes/db.php sets the
-- MySQL session timezone to Asia/Karachi (+05:00) on every connection, so new
-- timestamps are recorded in Pakistan time. Existing rows are not rewritten.
-- ---------------------------------------------------------
