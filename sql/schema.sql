-- Campus Issue Resolution Portal - Database Schema
-- Import this file into MySQL before running the app:
--   mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS campus_issue_portal
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE campus_issue_portal;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student','admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS issues (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    category ENUM('Hostel','Academic','Infrastructure','Administration','Other') NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
    admin_remarks TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- To create an admin account:
--   1. Register normally through register.php (creates a 'student' account)
--   2. Then promote it:  UPDATE users SET role = 'admin' WHERE email = 'your-admin@example.com';
