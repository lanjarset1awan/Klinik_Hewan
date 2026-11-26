-- =============================================================
-- SQL DDL & DML: SISTEM INFORMASI KLINIK HEWAN (OOP)
-- Database: klinik_hewan
-- =============================================================

CREATE DATABASE IF NOT EXISTS `klinik_hewan`
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `klinik_hewan`;

-- Nonaktifkan pengecekan foreign key sementara saat membuat ulang tabel
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `pembayaran`;
DROP TABLE IF EXISTS `pemeriksaan`;
DROP TABLE IF EXISTS `hewan`;
DROP TABLE IF EXISTS `pemilik`;
DROP TABLE IF EXISTS `dokter`;

SET FOREIGN_KEY_CHECKS = 1;

-- =============================================================
-- 1. TABEL: dokter (Mewakili Class DokterHewan)
-- =============================================================
CREATE TABLE `dokter` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `telepon` VARCHAR(20) NOT NULL,
    `spesialisasi` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 2. TABEL: pemilik (Mewakili Class PemilikHewan)
-- =============================================================
CREATE TABLE `pemilik` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama` VARCHAR(100) NOT NULL,
    `telepon` VARCHAR(20) NOT NULL,
    `alamat` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 3. TABEL: hewan (Mewakili Class Abstract Hewan, Kucing, Anjing)
-- =============================================================
CREATE TABLE `hewan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pemilik_id` INT NOT NULL,
    `jenis` ENUM('Kucing', 'Anjing') NOT NULL,
    `nama` VARCHAR(100) NOT NULL,
    `umur` INT NOT NULL,
    `jenis_bulu` VARCHAR(100) NULL COMMENT 'Khusus subclass Kucing',
    `ras` VARCHAR(100) NULL COMMENT 'Khusus subclass Anjing',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_hewan_pemilik`
        FOREIGN KEY (`pemilik_id`) REFERENCES `pemilik` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 4. TABEL: pemeriksaan (Mewakili Class Pemeriksaan)
-- =============================================================
CREATE TABLE `pemeriksaan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `tanggal` DATE NOT NULL,
    `pemilik_id` INT NOT NULL,
    `dokter_id` INT NOT NULL,
    `hewan_id` INT NOT NULL,
    `diagnosis` TEXT NULL,
    `resep` TEXT NULL,
    `status` ENUM('Menunggu', 'Selesai') NOT NULL DEFAULT 'Menunggu',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_pemeriksaan_pemilik`
        FOREIGN KEY (`pemilik_id`) REFERENCES `pemilik` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pemeriksaan_dokter`
        FOREIGN KEY (`dokter_id`) REFERENCES `dokter` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pemeriksaan_hewan`
        FOREIGN KEY (`hewan_id`) REFERENCES `hewan` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- 5. TABEL: pembayaran (Mewakili Class Pembayaran, Tunai, Transfer)
-- =============================================================
CREATE TABLE `pembayaran` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `pemeriksaan_id` INT NOT NULL,
    `total_biaya` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `uang_diterima` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `nama_bank` VARCHAR(100) NULL COMMENT 'Khusus subclass PembayaranTransfer',
    `metode` ENUM('Tunai', 'Transfer') NULL,
    `status` ENUM('Belum Lunas', 'Lunas') NOT NULL DEFAULT 'Belum Lunas',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_pembayaran_pemeriksaan` (`pemeriksaan_id`),
    CONSTRAINT `fk_pembayaran_pemeriksaan`
        FOREIGN KEY (`pemeriksaan_id`) REFERENCES `pemeriksaan` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================
-- DATA AWAL (SEED DATA)
-- Sesuai dengan data default di Java Main.java
-- =============================================================

-- 1. Data 3 Dokter Bawaan
INSERT INTO `dokter` (`id`, `nama`, `telepon`, `spesialisasi`) VALUES
    (1, 'Dr. Budi', '0811111111', 'Hewan Kecil'),
    (2, 'Dr. Sinta', '0822222222', 'Bedah Hewan'),
    (3, 'Dr. Andi', '0833333333', 'Penyakit Dalam');

-- 2. Contoh Akun Pemilik Hewan
INSERT INTO `pemilik` (`id`, `nama`, `telepon`, `alamat`) VALUES
    (1, 'Lanjar', '08123456789', 'Jl. Merdeka No. 45, Jakarta');

-- 3. Contoh Hewan Peliharaan (Kucing & Anjing)
INSERT INTO `hewan` (`id`, `pemilik_id`, `jenis`, `nama`, `umur`, `jenis_bulu`, `ras`) VALUES
    (1, 1, 'Kucing', 'Milo', 2, 'Anggora', NULL),
    (2, 1, 'Anjing', 'Rocky', 3, NULL, 'Golden Retriever');

-- 4. Contoh Janji Pemeriksaan yang Sedang Menunggu
INSERT INTO `pemeriksaan` (`id`, `tanggal`, `pemilik_id`, `dokter_id`, `hewan_id`, `diagnosis`, `resep`, `status`) VALUES
    (1, '2026-11-20', 1, 1, 1, NULL, NULL, 'Menunggu');

-- 5. Pembayaran Terkait Pemeriksaan #1
INSERT INTO `pembayaran` (`id`, `pemeriksaan_id`, `total_biaya`, `uang_diterima`, `nama_bank`, `metode`, `status`) VALUES
    (1, 1, 0.00, 0.00, NULL, NULL, 'Belum Lunas');
