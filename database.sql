CREATE DATABASE IF NOT EXISTS booknest_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE booknest_db;

CREATE TABLE IF NOT EXISTS customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address VARCHAR(500) NOT NULL
);
