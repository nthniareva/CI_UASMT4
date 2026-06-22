-- ============================================================
-- DATABASE: ci_uasmt4
-- Sistem Pendaftaran Pasien Online Rumah Sakit
-- Framework: CodeIgniter 3 + MySQL
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ci_uasmt4` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `ci_uasmt4`;

-- ============================================================
-- TABLE: admin
-- ============================================================
CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- TABLE: dokter
-- ============================================================
CREATE TABLE `dokter` (
  `id_dokter` int(11) NOT NULL AUTO_INCREMENT,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL,
  `jadwal_praktek` varchar(100) DEFAULT NULL,
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  PRIMARY KEY (`id_dokter`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- TABLE: pasien
-- ============================================================
CREATE TABLE `pasien` (
  `id_pasien` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `alamat` text NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pasien`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- TABLE: pendaftaran
-- ============================================================
CREATE TABLE `pendaftaran` (
  `id_pendaftaran` int(11) NOT NULL AUTO_INCREMENT,
  `id_pasien` int(11) NOT NULL,
  `id_dokter` int(11) NOT NULL,
  `keluhan_penyakit` text NOT NULL,
  `tanggal_kunjungan` date NOT NULL,
  `jam_kunjungan` time NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `catatan_admin` text DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_pendaftaran`),
  KEY `id_pasien` (`id_pasien`),
  KEY `id_dokter` (`id_dokter`),
  CONSTRAINT `pendaftaran_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE CASCADE,
  CONSTRAINT `pendaftaran_ibfk_2` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Admin default (username: admin, password: admin123)
-- Password hash menggunakan password_hash() PHP dengan algoritma BCRYPT
INSERT INTO `admin` (`id_admin`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$12$sfbKknT.oXLFi91xOdtdn.qRW5tGQJoYCMs9ig/Njf2O59DxJeYoO', 'Administrator');

-- Sample dokter
INSERT INTO `dokter` (`id_dokter`, `nama_dokter`, `spesialis`, `jadwal_praktek`, `status`) VALUES
(1, 'dr. Budi Santoso, Sp.PD', 'Penyakit Dalam', 'Senin - Jumat, 08:00 - 12:00', 'Aktif'),
(2, 'dr. Siti Nurhaliza, Sp.A', 'Anak', 'Senin - Sabtu, 09:00 - 14:00', 'Aktif'),
(3, 'dr. Ahmad Hidayat, Sp.B', 'Bedah', 'Selasa - Kamis, 10:00 - 15:00', 'Aktif'),
(4, 'dr. Dewi Lestari, Sp.OG', 'Kandungan', 'Senin - Jumat, 13:00 - 17:00', 'Aktif'),
(5, 'dr. Rudi Hartono, Sp.M', 'Mata', 'Rabu - Sabtu, 08:00 - 12:00', 'Aktif');

-- Sample pasien (username: pasien1, password: pasien123)
INSERT INTO `pasien` (`id_pasien`, `username`, `password`, `nama_lengkap`, `tanggal_lahir`, `alamat`, `no_telepon`, `email`) VALUES
(1, 'pasien1', '$2y$12$awWD13JG2KFQX8zeR5AGTeJKJ.1CB8qwKBb9Qbd6sfUwaIN7akG36', 'John Doe', '1990-05-15', 'Jl. Merdeka No. 123, Jakarta', '081234567890', 'john@example.com');

-- Sample pendaftaran
INSERT INTO `pendaftaran` (`id_pendaftaran`, `id_pasien`, `id_dokter`, `keluhan_penyakit`, `tanggal_kunjungan`, `jam_kunjungan`, `status`, `catatan_admin`, `tanggal_daftar`) VALUES
(1, 1, 1, 'Demam tinggi sudah 3 hari disertai sakit kepala', '2024-06-20', '09:00:00', 'Pending', NULL, '2024-06-15 10:30:00');

-- ============================================================
-- CATATAN PENTING:
-- 1. Password default untuk admin: admin123
-- 2. Password default untuk pasien1: pasien123
-- 3. Password di atas adalah hash BCRYPT. Jika tidak berfungsi,
--    generate ulang dengan PHP: echo password_hash('admin123', PASSWORD_BCRYPT);
-- 4. Setelah import, pastikan base_url di application/config/config.php
--    sesuai dengan lokasi project di server Anda.
-- ============================================================