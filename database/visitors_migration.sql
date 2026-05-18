USE emeya_db;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS visitor_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_hash CHAR(64) NOT NULL,
    ip_hash CHAR(64) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    page_url VARCHAR(255) DEFAULT NULL,
    visited_at DATETIME NOT NULL,
    INDEX idx_visited_at (visited_at),
    INDEX idx_session_hash (session_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
