-- Blood Donation Management System
-- Import this once: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS blood_donation CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE blood_donation;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(150) NOT NULL,
    district VARCHAR(60) NOT NULL,
    blood_group VARCHAR(3) NOT NULL,
    age INT NULL,
    photo VARCHAR(255) NULL,
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    donation_count INT NOT NULL DEFAULT 0,
    last_donation_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_search (blood_group, district, status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    donation_date DATE NOT NULL,
    location VARCHAR(150) NOT NULL,
    certificate_no VARCHAR(30) NOT NULL UNIQUE,
    recorded_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donor_id) REFERENCES donors(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Default admin login: username "admin", password "bloodadmin123"
-- Change this password immediately after first login (there is no
-- change-password screen yet, so update it directly in the table
-- with a new PASSWORD_DEFAULT hash, or delete and re-insert the row).
INSERT INTO admins (username, password_hash) VALUES
('admin', '$2b$10$7cKHDQ/p6Jbve5PoXD4Ft.0IKS63cOCHM8qtvwpv0/OCIQ1gYZksu')
ON DUPLICATE KEY UPDATE username = username;
