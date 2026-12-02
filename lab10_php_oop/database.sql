-- Jalankan lewat phpMyAdmin (tab SQL) atau: mysql -u root < database.sql
CREATE DATABASE IF NOT EXISTS db_latihan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_latihan;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Akun login contoh: username "admin", password "admin123"
INSERT IGNORE INTO admins (username, password_hash) VALUES
('admin', '$2y$10$rpg6ycXc1JJhsYE/AEg43OTqOBj1IrYOJ4zp46ouocCSthV36Ufeu');

-- Data contoh hanya diisi jika tabel users masih kosong
INSERT INTO users (nama, email)
SELECT * FROM (
    SELECT 'Rina Pertiwi' AS nama, 'rina@contoh.ac.id' AS email
    UNION ALL SELECT 'Budi Santoso', 'budi@contoh.ac.id'
    UNION ALL SELECT 'Siti Aminah', 'siti@contoh.ac.id'
) AS contoh
WHERE NOT EXISTS (SELECT 1 FROM users);

CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS artikel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(200) NOT NULL,
    kategori_id INT NOT NULL,
    status ENUM('draft','terbit') NOT NULL DEFAULT 'draft',
    tag VARCHAR(100) NOT NULL DEFAULT '',
    isi TEXT NOT NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO kategori (id, nama) VALUES (1,'Teknologi'), (2,'Pendidikan');
