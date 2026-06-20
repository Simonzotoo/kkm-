-- Kweku Kwame Music Ministries Database Schema

CREATE DATABASE IF NOT EXISTS kkm_ministries CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kkm_ministries;

-- Attendees Registration Table
CREATE TABLE IF NOT EXISTS attendees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(200) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    location VARCHAR(300) NOT NULL,
    will_attend ENUM('yes', 'no') NOT NULL,
    referral_source ENUM('facebook','instagram','tiktok','whatsapp','friend','church','event_flyer','other') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_will_attend (will_attend),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(300) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(200),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin: admin / KKM@2026!
INSERT INTO admin_users (username, password, full_name)
VALUES ('admin', '$2y$12$eImiTXuWVxfM37uY4JANjOe5XnPAFH0gfOz.HKRxWMNRq.bKpEljm', 'KKM Administrator')
ON DUPLICATE KEY UPDATE username = username;
