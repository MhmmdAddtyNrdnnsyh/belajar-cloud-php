-- Membuat Database (Jika belum ada)
CREATE DATABASE IF NOT EXISTS lomba;

USE lomba;

-- Membuat Tabel Peserta
CREATE TABLE IF NOT EXISTS peserta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL COMMENT 'Nama Lengkap Peserta',
    email VARCHAR(100) NOT NULL COMMENT 'Email Peserta',
    sekolah VARCHAR(100) NOT NULL COMMENT 'Asal Sekolah',
    whatsapp VARCHAR(20) NOT NULL COMMENT 'Nomor WhatsApp',
    foto_url TEXT NOT NULL COMMENT 'URL Foto dari AWS S3',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu Pendaftaran'
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;