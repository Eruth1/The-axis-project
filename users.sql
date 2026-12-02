USE `axis_project`;

-- Safe to re-run: it never drops the table, so existing accounts are kept.
CREATE TABLE IF NOT EXISTS `users` (
  `user_id`         INT AUTO_INCREMENT PRIMARY KEY,
  `username`        VARCHAR(30)  NOT NULL UNIQUE,
  `password_hash`   VARCHAR(255) NOT NULL,
  `failed_attempts` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `locked_until`    DATETIME NULL DEFAULT NULL,
  `created_at`      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default manager account. Username: manager   Password: Axis@2026
-- The password is stored only as a bcrypt hash made by PHP-compatible password_hash().
INSERT IGNORE INTO `users` (`username`, `password_hash`)
VALUES ('manager', '$2y$12$S322WAEY78y/rk/pkahV7uczuJxlz0ZCCSUuvKpTkPSL8b8wj6d5S');
