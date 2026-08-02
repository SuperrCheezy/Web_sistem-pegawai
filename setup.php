<?php
/**
 * ============================================================
 * FILE: setup.php (PANDUAN SETUP)
 * DESKRIPSI: Halaman panduan instalasi dan konfigurasi database
 * 
 * @author    Tim Pengembang
 * @version   1.0.0
 * ============================================================
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - Sistem Manajemen Pegawai</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="bi bi-people-fill me-2"></i>Sistem Pegawai</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="pegawai.php"><i class="bi bi-table me-1"></i>Data Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link active" href="setup.php"><i class="bi bi-gear me-1"></i>Setup</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <div class="container">
            
            <div class="card fade-in mx-auto" style="max-width: 900px;">
                <div class="card-header py-3">
                    <h4 class="mb-0"><i class="bi bi-gear-fill me-2"></i>Panduan Instalasi & Setup Database</h4>
                </div>
                <div class="card-body p-4">
                    
                    <!-- Alert Info -->
                    <div class="alert alert-info mb-4">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        <strong>Panduan Lengkap</strong> - Ikuti langkah-langkah di bawah ini untuk menjalankan sistem.
                    </div>

                    <!-- Step 1 -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-1-circle-fill me-2"></i>Persyaratan Sistem
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr><th>Komponen</th><th>Versi/Spesifikasi</th></tr>
                                </thead>
                                <tbody>
                                    <tr><td><i class="bi bi-server text-info me-2"></i>Laragon / XAMPP</td><td>Sudah terinstall</td></tr>
                                    <tr><td><i class="bi bi-database text-success me-2"></i>MySQL/MariaDB</td><td>v5.7+ atau v10.3+</td></tr>
                                    <tr><td><i class="bi bi-filetype-php text-danger me-2"></i>PHP</td><td>v7.4+ atau v8.x (dengan PDO)</td></tr>
                                    <tr><td><i class="bi bi-browser-chrome text-warning me-2"></i>Browser</td><td>Chrome, Firefox, Edge (modern)</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-2-circle-fill me-2"></i>Ekstrak File Project
                        </h5>
                        <div class="alert bg-light border">
                            <ol class="mb-0">
                                <li>Download file ZIP proyek ini</li>
                                <li>Extract/Unzip file ZIP tersebut</li>
                                <li>Copy seluruh folder <code>sistem-pegawai</code> ke dalam folder:
                                    <br><code>C:\laragon\www\sistem-pegawai\</code>
                                </li>
                                <li>Pastikan struktur folder seperti berikut:
                                    <pre class="bg-dark text-light p-3 rounded mt-2" style="font-size:.85rem;">sistem-pegawai/
├── index.php              ← Dashboard
├── pegawai.php            ← CRUD Data
├── setup.php              ← Halaman ini
├── database/
│   └── database.sql       ← File SQL untuk import
├── config/
│   └── koneksi.php        ← Konfigurasi DB
├── classes/
│   └── Pegawai.php         ← Kelas CRUD
└── assets/
    ├── css/style.css       ← Stylesheet
    └── js/app.js           ← JavaScript</pre>
                                </li>
                            </ol>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-3-circle-fill me-2"></i>Buat & Import Database
                        </h5>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="bi bi-terminal text-success me-2"></i>Opsi A: Via phpMyAdmin</h6>
                                        <ol class="small">
                                            <li>Buka Laragon, klik tombol <strong>"Database"</strong></li>
                                            <li>Akan terbuka phpMyAdmin di browser</li>
                                            <li>Klik tab <strong>"SQL"</strong> di menu atas</li>
                                            <li>Buka file <code>database/database.sql</code></li>
                                            <li>Copy-paste SELURU isi file SQL ke kolom</li>
                                            <li>Klik tombol <strong>"Go/Kirim"</strong></li>
                                        </ol>
                                        <p class="text-success mt-2 mb-0"><i class="bi bi-check-circle me-1"></i>Database siap digunakan!</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title"><i class="bi bi-upload text-info me-2"></i>Opsi B: Via Import File</h6>
                                        <ol class="small">
                                            <li>Buka phpMyAdmin</li>
                                            <li>Klik nama database (atau buat baru)</li>
                                            <li>Klik tab <strong>"Import"</strong></li>
                                            <li>Pilih file: <code>database/database.sql</code></li>
                                            <li>Format: <strong>SQL</strong></li>
                                            <li>Klik <strong>"Go/Kirim"</strong></li>
                                        </ol>
                                        <p class="text-success mt-2 mb-0"><i class="bi bi-check-circle me-1"></i>Import berhasil!</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4 -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-4-circle-fill me-2"></i>Jalankan Aplikasi
                        </h5>
                        <div class="alert bg-light border">
                            <div class="d-flex align-items-center gap-3">
                                <i class="bi bi-play-circle-fill text-success fs-1"></i>
                                <div>
                                    <p class="mb-1">Pastikan Apache & MySQL di Laragon sudah <strong>START</strong> (ikon hijau)</p>
                                    <p class="mb-0">Buka browser dan akses URL:</p>
                                    <code class="d-block mt-2 fs-5 text-primary">http://localhost/sistem-pegawai/</code>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SQL Preview -->
                    <div class="mb-4">
                        <h5 class="text-primary mb-3">
                            <i class="bi bi-code-slash me-2"></i>Preview Query SQL
                        </h5>
                        <div class="accordion" id="sqlPreview">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingSql">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSql">
                                        <i class="bi bi-file-earmark-code me-2"></i>Klik untuk melihat isi file database.sql
                                    </button>
                                </h2>
                                <div id="collapseSql" class="accordion-collapse collapse" data-bs-parent="#sqlPreview">
                                    <div class="accordion-body">
                                        <pre class="bg-dark text-light p-3 rounded" style="font-size:.8rem;max-height:400px;overflow:auto;"><code>-- ============================================
-- SISTEM MANAJEMEN DATA PEGAWAI - DATABASE SCHEMA
-- Copy seluruh query ini dan jalankan di phpMyAdmin
-- ============================================

CREATE DATABASE IF NOT EXISTS db_pegawai 
DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE db_pegawai;

DROP TABLE IF EXISTS pegawai;

CREATE TABLE pegawai (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) DEFAULT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('Laki-laki','Perempuan') NOT NULL,
    tempat_lahir VARCHAR(50) DEFAULT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat TEXT DEFAULT NULL,
    no_telepon VARCHAR(15) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    jabatan VARCHAR(100) DEFAULT NULL,
    departemen VARCHAR(100) DEFAULT NULL,
    pendidikan_terakhir ENUM('SD','SMP','SMA/SMK','D3','S1','S2','S3') NOT NULL,
    tanggal_gabung DATE DEFAULT NULL,
    status_kerja ENUM('Tetap','Kontrak','Magang') DEFAULT 'Tetap',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nama (nama_lengkap),
    INDEX idx_jk (jenis_kelamin),
    INDEX idx_pend (pendidikan_terakhir)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data Sample (10 pegawai untuk testing)
INSERT INTO pegawai VALUES 
(1,'P001','Ahmad Fauzi Rahman','Laki-laki','Jakarta','1990-05-15','','081234567890','ahmad.fauzi@email.com','Senior Developer','IT','S1','2015-03-01','Tetap',NOW(),NOW()),
(2,'P002','Siti Nurhaliza','Perempuan','Bandung','1992-08-22','','082345678901','siti.nur@email.com','UI/UX Designer','IT','S1','2017-07-15','Tetap',NOW(),NOW()),
(3,'P003','Budi Santoso','Laki-laki','Surabaya','1988-12-10','','083456789012','budi.santoso@email.com','Project Manager','Operations','S2','2014-01-10','Tetap',NOW(),NOW()),
(4,'P004','Dewi Lestari','Perempuan','Yogyakarta','1995-03-25','','045678901234','dewi.lestari@email.com','Marketing Specialist','Marketing','S1','2019-04-01','Tetap',NOW(),NOW()),
(5,'P005','Rudi Hartono','Laki-laki','Semarang','1985-07-18','','056789012345','rudi.hartono@email.com','System Analyst','IT','S1','2012-09-15','Tetap',NOW(),NOW()),
(6,'P006','Anisa Putri Rahayu','Perempuan','Malang','1997-11-30','','067890123456','anisa.putri@email.com','Junior Developer','IT','D3','2021-02-01','Kontrak',NOW(),NOW()),
(7,'P007','Eko Prasetyo','Laki-laki','Medan','1991-04-12','','078901234567','eko.prasetyo@email.com','QA Engineer','IT','S1','2018-06-01','Tetap',NOW(),NOW()),
(8,'P008','Fitri Handayani','Perempuan','Palembang','1993-09-08','','089012345678','fitri.handayani@email.com','HR Staff','HRD','S1','2020-01-15','Tetap',NOW(),NOW()),
(9,'P009','Hendra Wijaya','Laki-laki','Makassar','1989-06-14','','090123456789','hendra.wijaya@email.com','Database Admin','IT','S1','2016-08-01','Tetap',NOW(),NOW()),
(10,'P010','Maya Sari','Perempuan','Denpasar','1996-01-20','','901234567890','maya.sari@email.com','Content Writer','Marketing','S1','2020-08-16','Magang',NOW(),NOW());</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Troubleshooting -->
                    <div class="mb-3">
                        <h5 class="text-warning mb-3">
                            <i class="bi bi-exclamation-triangle me-2"></i>Troubleshooting
                        </h5>
                        <div class="accordion" id="troubleshoot">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ts1">
                                        Error: "Koneksi Database Gagal"
                                    </button>
                                </h2>
                                <div id="ts1" class="accordion-collapse collapse" data-bs-parent="#troubleshoot">
                                    <div class="accordion-body">
                                        <p><strong>Solusi:</strong></p>
                                        <ol>
                                            <li>Pastikan MySQL di Laragon sudah START (hijau)</li>
                                            <li>Import file <code>database/database.sql</code> ke phpMyAdmin</li>
                                            <li>Cek apakah database <code>db_pegawai</code> sudah ada di phpMyAdmin</li>
                                            <li>Refresh halaman browser (Ctrl+F5)</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ts2">
                                        Error: "Page Not Found" (404)
                                    </button>
                                </h2>
                                <div id="ts2" class="accordion-collapse collapse" data-bs-parent="#troubleshoot">
                                    <div class="accordion-body">
                                        <p><strong>Solusi:</strong></p>
                                        <ol>
                                            <li>Pastikan file ada di folder yang benar: <code>C:\laragon\www\sistem-pegawai\</code></li>
                                            <li>Gunakan URL: <code>http://localhost/sistem-pegawai/</code> (bukan .php)</li>
                                            <li>Pastikan tidak ada typo di nama folder/file</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#ts3">
                                        Chart/Grafik tidak muncul
                                    </button>
                                </h2>
                                <div id="ts3" class="accordion-collapse collapse" data-bs-parent="#troubleshoot">
                                    <div class="accordion-body">
                                        <p><strong>Solusi:</strong></p>
                                        <ol>
                                            <li>Pastikan ada koneksi internet (Chart.js dari CDN)</li>
                                            <li>Tekan Ctrl+Shift+R (Hard Refresh) untuk clear cache</li>
                                            <li>Cek Console Browser (F12) untuk error JavaScript</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Button to Dashboard -->
                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted mb-3">Sudah selesai setup? Klik tombol di bawah untuk mulai menggunakan sistem!</p>
                        <a href="index.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-right-circle me-2"></i>Menuju Dashboard →
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer-custom">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; <?= date('Y') ?> Sistem Manajemen Pegawai</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <p class="mb-0">Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan PHP + Bootstrap 5</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
