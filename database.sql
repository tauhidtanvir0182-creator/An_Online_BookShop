
CREATE DATABASE IF NOT EXISTS booknest
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE booknest;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    gender VARCHAR(10) NOT NULL,
    email VARCHAR(254) NOT NULL,
    phone VARCHAR(11) NOT NULL,
    admin_id VARCHAR(50) NOT NULL UNIQUE,
    role VARCHAR(50) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    message VARCHAR(500) NOT NULL DEFAULT ''
);
