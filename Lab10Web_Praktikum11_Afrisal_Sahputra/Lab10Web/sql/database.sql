-- Database Setup untuk Praktikum 11 (Lanjutan Praktikum 10)
CREATE DATABASE IF NOT EXISTS lab10_web CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lab10_web;

-- Tabel users (Integrasi Praktikum 10 + 11)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Jika tabel users sudah ada dari Praktikum 10, jalankan ALTER TABLE berikut:
-- ALTER TABLE users
-- ADD COLUMN password_hash VARCHAR(255) NOT NULL,
-- ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Tabel artikel (Dari Praktikum 10)
CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    isi TEXT NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contoh data awal artikel
INSERT INTO artikel (judul, isi, penulis) VALUES
('Pengenalan PHP OOP', 'Pemrograman berorientasi objek pada PHP memudahkan pengelolaan kode modular.', 'Afrisal Sahputra'),
('Keamanan Autentikasi Web', 'Selalu gunakan password_hash dan prepared statement untuk mencegah SQL Injection.', 'Admin');
