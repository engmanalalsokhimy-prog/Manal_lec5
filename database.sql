CREATE DATABASE IF NOT EXISTS manal_store_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE manal_store_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL
);

INSERT INTO users (username, password, role) VALUES ('admin', '123', 'admin');

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    coupon DECIMAL(10, 2) NOT NULL,
    remaining DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) NOT NULL
);
