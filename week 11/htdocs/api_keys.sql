-- Run this in phpMyAdmin (SQL tab) with wst_demo selected.
USE wst_demo;

CREATE TABLE IF NOT EXISTS api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_key CHAR(64) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    revoked_at DATETIME NULL DEFAULT NULL   -- must stay empty until you revoke the key
);
-- No key is inserted here on purpose. Generate yours with:  php make-key.php
