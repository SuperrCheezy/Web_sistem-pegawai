-- ============================================================
-- SISTEM MANAJEMEN DATA PEGAWAI
-- Database: db_pegawai
-- Engine: MySQL 5.7+ / MariaDB 10.3+
-- 
-- Cara Import:
-- 1. Buka phpMyAdmin (http://localhost/phpmyadmin/)
-- 2. Pilih database atau buat baru
-- 3. Klik tab "SQL" atau "Import"
-- 4. Copy-paste seluruh isi file ini
-- 5. Klik "Go" / "Kirim"
-- ============================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS `db_pegawai` 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE `db_pegawai`;

-- ============================================================
-- TABEL: pegawai
-- ============================================================

DROP TABLE IF EXISTS `pegawai`;

CREATE TABLE `pegawai` (
    `id` INT(11) NOT NULL AUTO_INCREMENT COMMENT 'Primary Key',
    `nip` VARCHAR(20) DEFAULT NULL COMMENT 'Nomor Induk Pegawai (unik)',
    `nama_lengkap` VARCHAR(100) NOT NULL COMMENT 'Nama lengkap pegawai',
    `jenis_kelamin` ENUM('Laki-laki', 'Perempuan') NOT NULL COMMENT 'Jenis kelamin',
    `tempat_lahir` VARCHAR(50) DEFAULT NULL COMMENT 'Tempat lahir',
    `tanggal_lahir` DATE NOT NULL COMMENT 'Tanggal lahir (YYYY-MM-DD)',
    `alamat` TEXT DEFAULT NULL COMMENT 'Alamat lengkap',
    `no_telepon` VARCHAR(15) DEFAULT NULL COMMENT 'Nomor telepon/HP',
    `email` VARCHAR(100) DEFAULT NULL COMMENT 'Email pegawai',
    `jabatan` VARCHAR(100) DEFAULT NULL COMMENT 'Jabatan/posisi',
    `departemen` VARCHAR(100) DEFAULT NULL COMMENT 'Departemen/bagian',
    `pendidikan_terakhir` ENUM('SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3') NOT NULL COMMENT 'Tingkat pendidikan',
    `tanggal_gabung` DATE DEFAULT NULL COMMENT 'Tanggal mulai kerja',
    `status_kerja` ENUM('Tetap', 'Kontrak', 'Magang') DEFAULT 'Tetap' COMMENT 'Status kepegawaian',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'Waktu dibuat',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Waktu diupdate',
    
    PRIMARY KEY (`id`),
    UNIQUE KEY `uniq_nip` (`nip`),
    INDEX `idx_nama` (`nama_lengkap`),
    INDEX `idx_jenis_kelamin` (`jenis_kelamin`),
    INDEX `idx_pendidikan` (`pendidikan_terakhir`)
    
) ENGINE=InnoDB 
DEFAULT CHARSET=utf8mb4 
COLLATE=utf8mb4_unicode_ci 
COMMENT='Tabel data pegawai';

-- ============================================================
-- DATA SAMPLE (10 Data untuk Testing)
-- ============================================================

INSERT INTO `pegawai` (`nip`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `email`, `jabatan`, `departemen`, `pendidikan_terakhir`, `tanggal_gabung`, `status_kerja`) VALUES
('P001', 'Ahmad Fauzi Rahman', 'Laki-laki', 'Jakarta', '1990-05-15', 'Jl. Merdeka No. 10, Jakarta Selatan', '081234567890', 'ahmad.fauzi@email.com', 'Senior Developer', 'IT', 'S1', '2015-03-01', 'Tetap'),
('P002', 'Siti Nurhaliza', 'Perempuan', 'Bandung', '1992-08-22', 'Jl. Asia Afrika No. 25, Bandung', '082345678901', 'siti.nur@email.com', 'UI/UX Designer', 'IT', 'S1', '2017-07-15', 'Tetap'),
('P003', 'Budi Santoso', 'Laki-laki', 'Surabaya', '1988-12-10', 'Jl. Tunjungan No. 5, Surabaya', '083456789012', 'budi.santoso@email.com', 'Project Manager', 'Operations', 'S2', '2014-01-10', 'Tetap'),
('P004', 'Dewi Lestari', 'Perempuan', 'Yogyakarta', '1995-03-25', 'Jl. Malioboro No. 8, Yogyakarta', '045678901234', 'dewi.lestari@email.com', 'Marketing Specialist', 'Marketing', 'S1', '2019-04-01', 'Tetap'),
('P005', 'Rudi Hartono', 'Laki-laki', 'Semarang', '1985-07-18', 'Jl. Pandanaran No. 12, Semarang', '056789012345', 'rudi.hartono@email.com', 'System Analyst', 'IT', 'S1', '2012-09-15', 'Tetap'),
('P006', 'Anisa Putri Rahayu', 'Perempuan', 'Malang', '1997-11-30', 'Jl. Ijen No. 3, Malang', '067890123456', 'anisa.putri@email.com', 'Junior Developer', 'IT', 'D3', '2021-02-01', 'Kontrak'),
('P007', 'Eko Prasetyo', 'Laki-laki', 'Medan', '1991-04-12', 'Jl. Gatot Subroto No. 7, Medan', '078901234567', 'eko.prasetyo@email.com', 'QA Engineer', 'IT', 'S1', '2018-06-01', 'Tetap'),
('P008', 'Fitri Handayani', 'Perempuan', 'Palembang', '1993-09-08', 'Jl. Sudirman No. 20, Palembang', '089012345678', 'fitri.handayani@email.com', 'HR Staff', 'HRD', 'S1', '2020-01-15', 'Tetap'),
('P009', 'Hendra Wijaya', 'Laki-laki', 'Makassar', '1989-06-14', 'Jl. AP Pettarani No. 15, Makassar', '090123456789', 'hendra.wijaya@email.com', 'Database Admin', 'IT', 'S1', '2016-08-01', 'Tetap'),
('P010', 'Maya Sari', 'Perempuan', 'Denpasar', '1996-01-20', 'Jl. Raya Puputan No. 4, Denpasar', '901234567890', 'maya.sari@email.com', 'Content Writer', 'Marketing', 'S1', '2020-08-16', 'Magang');

-- ============================================================
-- VERIFIKASI: Cek apakah data sudah terimport dengan benar
-- Jalankan query ini untuk memastikan:
-- ============================================================

-- SELECT COUNT(*) as total_pegawai FROM pegawai;
-- SELECT * FROM pegawai LIMIT 5;
