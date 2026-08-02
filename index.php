<?php
/**
 * ============================================================
 * FILE: index.php (DASHBOARD)
 * DESKRIPSI: Halaman utama Dashboard dengan Grafik Chart.js
 * 
 * Menampilkan:
 * - Statistik ringkasan pegawai
 * - 3 Grafik Chart.js: Gender, Pendidikan, Usia
 * - Tabel data terbaru
 * 
 * @author    Tim Pengembang
 * @version   1.0.0
 * ============================================================ */

// Load kelas Pegawai
require_once __DIR__ . '/classes/Pegawai.php';

// Instance objek Pegawai
$pegawai = new Pegawai();

// Ambil data statistik untuk dashboard
$totalPegawai = $pegawai->getTotal();
$statGender = $pegawai->getStatistikGender();
$statPendidikan = $pegawai->getStatistikPendidikan();
$statUsia = $pegawai->getStatistikUsia();
$dataTerbaru = array_slice($pegawai->getAll(), 0, 5);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Pegawai</title>
    
    <!-- External CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-people-fill me-2"></i>Sistem Pegawai
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="pegawai.php"><i class="bi bi-table me-1"></i>Data Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link" href="setup.php"><i class="bi bi-gear me-1"></i>Setup</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header fade-in">
                <h1 class="page-title"><i class="bi bi-graph-up text-primary me-2"></i>Dashboard</h1>
                <p class="text-muted">Monitor dan visualisasikan data pegawai Anda.</p>
            </div>

            <!-- Statistik Cards -->
            <div class="row g-4 mb-4">
                <div class="col-xl-3 col-md-6 fade-in">
                    <div class="stat-card primary h-100 d-flex align-items-center">
                        <div class="stat-icon me-3"><i class="bi bi-people-fill"></i></div>
                        <div><div class="stat-value"><?= number_format($totalPegawai) ?></div><div class="stat-label">Total Pegawai</div></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 fade-in">
                    <div class="stat-card info h-100 d-flex align-items-center">
                        <div class="stat-icon me-3"><i class="bi bi-gender-male"></i></div>
                        <div><div class="stat-value"><?= $statGender['data'][0] ?? 0 ?></div><div class="stat-label">Laki-laki</div></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 fade-in">
                    <div class="stat-card danger h-100 d-flex align-items-center">
                        <div class="stat-icon me-3"><i class="bi bi-gender-female"></i></div>
                        <div><div class="stat-value"><?= $statGender['data'][1] ?? 0 ?></div><div class="stat-label">Perempuan</div></div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6 fade-in">
                    <div class="stat-card success h-100 d-flex align-items-center">
                        <div class="stat-icon me-3"><i class="bi bi-mortarboard-fill"></i></div>
                        <div><div class="stat-value"><?= count($statPendidikan['labels']) ?></div><div class="stat-label">Jenis Pendidikan</div></div>
                    </div>
                </div>
            </div>

            <!-- Charts Row 1 -->
            <div class="row g-4 mb-4">
                <!-- Chart: Gender -->
                <div class="col-lg-6 fade-in">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Perbandingan Gender</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container"><canvas id="chartGender"></canvas></div>
                        </div>
                    </div>
                </div>
                
                <!-- Chart: Pendidikan -->
                <div class="col-lg-6 fade-in">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Komposisi Pendidikan</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container"><canvas id="chartPendidikan"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart Row 2: Usia -->
            <div class="row g-4 mb-4">
                <div class="col-12 fade-in">
                    <div class="card h-100">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-bar-chart-steps text-primary me-2"></i>Distribusi Usia</h5>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height:320px;"><canvas id="chartUsia"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Terbaru Table -->
            <div class="card fade-in">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Data Terbaru</h5>
                    <a href="pegawai.php" class="btn btn-sm btn-outline-primary">Lihat Semua →</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr><th>No</th><th>NIP</th><th>Nama</th><th>Gender</th><th>Jabatan</th><th>Pendidikan</th><th>Usia</th></tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($dataTerbaru)): foreach ($dataTerbaru as $i => $r): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($r['nip'] ?? '-') ?></strong></td>
                                    <td><?= htmlspecialchars($r['nama_lengkap']) ?></td>
                                    <td>
                                        <span class="badge <?= $r['jenis_kelamin'] === 'Laki-laki' ? 'badge-male' : 'badge-female' ?>">
                                            <?= $r['jenis_kelamin'] ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($r['jabatan'] ?? '-') ?></td>
                                    <td><span class="badge bg-info"><?= $r['pendidikan_terakhir'] ?></span></td>
                                    <td><strong><?= Pegawai::hitungUsia($r['tanggal_lahir']) ?> thn</strong></td>
                                </tr>
                            <?php endforeach; else: ?>
                                <tr><td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2 opacity-50"></i>
                                    Belum ada data pegawai
                                </td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- ===== FOOTER ===== -->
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

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="assets/js/app.js"></script>
    
    <!-- Chart.js Initialization -->
    <script>
        // Default config
        Chart.defaults.font.family = "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
        Chart.defaults.color = '#6c757d';
        
        // Chart 1: Gender Bar Chart
        new Chart(document.getElementById('chartGender'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($statGender['labels']) ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?= json_encode($statGender['data']) ?>,
                    backgroundColor: ['rgba(17,138,178,0.85)', 'rgba(239,71,111,0.85)'],
                    borderColor: ['#118ab2', '#ef476f'],
                    borderWidth: 2,
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: { backgroundColor: 'rgba(26,26,46,0.95)', cornerRadius: 8 }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { callback: v => v + ' orang' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Chart 2: Pendidikan Doughnut Chart
        const pendColors = {'SD':'#ffd166','SMP':'#4cc9f0','SMA/SMK':'#06d6a0','D3':'#4361ee','S1':'#3f37c9','S2':'#8e2de2','S3':'#ef476f'};
        
        new Chart(document.getElementById('chartPendidikan'), {
            type: 'doughnut',
            data: {
                labels: <?= json_encode($statPendidikan['labels']) ?>,
                datasets: [{
                    data: <?= json_encode($statPendidikan['data']) ?>,
                    backgroundColor: <?= json_encode($statPendidikan['labels']) ?>.map(l => pendColors[l] || '#6c757d'),
                    borderWidth: 3,
                    hoverOffset: 15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '60%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 15 } },
                    tooltip: { 
                        backgroundColor: 'rgba(26,26,46,0.95)', 
                        cornerRadius: 8,
                        callbacks: { label: ctx => ` ${ctx.label}: ${ctx.parsed} (${(ctx.parsed/dataset.data.reduce((a,b)=>a+b)*100).toFixed(1)}%)` }
                    }
                }
            }
        });

        // Chart 3: Distribusi Usia Bar Chart
        new Chart(document.getElementById('chartUsia'), {
            type: 'bar',
            data: {
                labels: <?= json_encode($statUsia['labels']) ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?= json_encode($statUsia['data']) ?>,
                    backgroundColor: [
                        'rgba(67,97,238,0.75)', 'rgba(6,214,160,0.75)', 'rgba(76,201,240,0.75)',
                        'rgba(255,209,102,0.75)', 'rgba(239,71,111,0.75)'
                    ],
                    borderColor: ['#4361ee','#06d6a0','#4cc9f0','#ffd166','#ef476f'],
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { backgroundColor: 'rgba(26,26,46,0.95)', cornerRadius: 8 } },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, callback: v => v + ' org' }, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } }
                }
            }
        });
    </script>
</body>
</html>
