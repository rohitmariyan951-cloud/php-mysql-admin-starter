-- Sanitized MySQL schema for Modernized Admin Panel Starter
CREATE DATABASE IF NOT EXISTS admin_starter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE admin_starter;

CREATE TABLE IF NOT EXISTS records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(140) NOT NULL,
    category VARCHAR(60) NOT NULL,
    status ENUM('Active', 'Pending', 'Archived') NOT NULL DEFAULT 'Pending',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO records (title, category, status) VALUES
    ('Homepage Banner Refresh', 'Content', 'Active'),
    ('Contact Form Validation Update', 'Maintenance', 'Active'),
    ('Monthly Report Export', 'Admin', 'Pending'),
    ('Legacy Archive Migration', 'Database', 'Archived');
