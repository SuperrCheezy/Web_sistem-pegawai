<?php
/**
 * ============================================================
 * FILE: pegawai.php (MANAJEMEN PEGAWAI - CRUD)
 * DESKRIPSI: Halaman CRUD data pegawai lengkap
 * 
 * Fitur:
 * - Tabel data semua pegawai
 * - Form tambah/edit via modal
 * - Hapus dengan konfirmasi SweetAlert2
 * - Search/filter data
 * - Validasi form
 * 
 * @author    Tim Pengembang
 * @version   1.0.0
 * ============================================================ */

// Load kelas Pegawai
require_once __DIR__ . '/classes/Pegawai.php';

// Instance objek Pegawai
$pegawai = new Pegawai();

// Variables
$message = '';
$messageType = '';
$editData = null;
$isEditMode = false;
$searchKeyword = '';

// ===== HANDLE POST REQUEST (Create/Update) =====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create' || $action === 'update') {
        // Sanitize input
        $data = [
            'nip'               => trim($_POST['nip'] ?? ''),
            'nama_lengkap'      => trim($_POST['nama_lengkap'] ?? ''),
            'jenis_kelamin'     => $_POST['jenis_kelamin'] ?? '',
            'tempat_lahir'      => trim($_POST['tempat_lahir'] ?? ''),
            'tanggal_lahir'     => $_POST['tanggal_lahir'] ?? '',
            'alamat'            => trim($_POST['alamat'] ?? ''),
            'no_telepon'        => trim($_POST['no_telepon'] ?? ''),
            'email'             => trim($_POST['email'] ?? ''),
            'jabatan'           => trim($_POST['jabatan'] ?? ''),
            'departemen'        => trim($_POST['departemen'] ?? ''),
            'pendidikan_terakhir' => $_POST['pendidikan_terakhir'] ?? '',
            'tanggal_gabung'    => $_POST['tanggal_gabung'] ?? '',
            'status_kerja'      => $_POST['status_kerja'] ?? 'Tetap'
        ];
        
        // Validasi required fields
        $errors = [];
        if (empty($data['nama_lengkap'])) $errors[] = 'Nama lengkap wajib diisi';
        if (empty($data['jenis_kelamin'])) $errors[] = 'Jenis kelamin wajib dipilih';
        if (empty($data['tanggal_lahir'])) $errors[] = 'Tanggal lahir wajib diisi';
        if (empty($data['pendidikan_terakhir'])) $errors[] = 'Pendidikan terakhir wajib dipilih';
        
        // Validasi NIP unique
        if (!empty($data['nip'])) {
            $existingNip = $pegawai->getByNip($data['nip'], ($action === 'update') ? ($_POST['id'] ?? 0) : null);
            if ($existingNip) $errors[] = 'NIP sudah digunakan';
        }
        
        // Validasi email format
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format email tidak valid';
        }
        
        // Execute jika tidak ada error
        if (empty($errors)) {
            if ($action === 'create') {
                $result = $pegawai->create($data);
                header("Location: pegawai.php?success=create");
                exit();
            } else {
                $result = $pegawai->update((int)$_POST['id'], $data);
                header("Location: pegawai.php?success=update");
                exit();
            }
        } else {
            $message = implode('<br>', $errors);
            $messageType = 'error';
            
            // Jika edit mode, simpan data untuk refill form
            if ($action === 'update') {
                $editData = $data;
                $editData['id'] = $_POST['id'];
                $isEditMode = true;
            }
        }
    }
}

// ===== HANDLE GET ACTIONS =====

// Delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($id > 0 && $pegawai->delete($id)) {
        header("Location: pegawai.php?success=delete");
        exit();
    } else {
        header("Location: pegawai.php?error=" . urlencode("Gagal menghapus data"));
        exit();
    }
}

// Edit action (buka modal dengan data)
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $editData = $pegawai->getById((int)$_GET['id']);
    if ($editData) $isEditMode = true;
}

// Ambil data untuk tabel
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchKeyword = trim($_GET['search']);
    $semuaData = $pegawai->search($searchKeyword);
} else {
    $semuaData = $pegawai->getAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pegawai - Sistem Manajemen Pegawai</title>
    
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
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="pegawai.php"><i class="bi bi-table me-1"></i>Data Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link" href="setup.php"><i class="bi bi-gear me-1"></i>Setup</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== MAIN CONTENT ===== -->
    <main class="main-content">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header fade-in d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h1 class="page-title"><i class="bi bi-person-lines-fill text-primary me-2"></i>Data Pegawai</h1>
                    <p class="text-muted">Kelola data pegawai: tambah, edit, hapus.</p>
                </div>
                <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Pegawai
                </button>
            </div>

            <!-- Alert Messages -->
            <?php if (isset($_GET['success'])): ?>
                <?php 
                $msg = match($_GET['success']) {
                    'create' => '✅ Data pegawai berhasil ditambahkan!',
                    'update' => '✅ Data pegawai berhasil diperbarui!',
                    'delete' => '✅ Data pegawai berhasil dihapus!',
                    default => '✅ Operasi berhasil!'
                };
                ?>
                <div class="alert alert-success alert-dismissible fade show fade-in" role="alert">
                    <?= $msg ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($message) && $messageType === 'error'): ?>
                <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
                    ❌ <?= $message ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show fade-in" role="alert">
                    ❌ <?= htmlspecialchars(urldecode($_GET['error'])) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Search Bar -->
            <div class="card mb-4 fade-in">
                <div class="card-body">
                    <form method="GET" action="" class="row g-3 align-items-end">
                        <div class="col-md-8">
                            <label for="searchInput" class="form-label">
                                <i class="bi bi-search me-1"></i>Cari Pegawai
                            </label>
                            <div class="search-bar position-relative">
                                <i class="bi bi-search"></i>
                                <input type="text" class="form-control" id="searchInput" name="search"
                                       value="<?= htmlspecialchars($searchKeyword) ?>"
                                       placeholder="Cari nama, NIP, email, jabatan...">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-outline-primary flex-grow-1">
                                    <i class="bi bi-funnel me-1"></i>Filter
                                </button>
                                <?php if (!empty($searchKeyword)): ?>
                                    <a href="pegawai.php" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-lg"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-container fade-in">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tablePegawai">
                        <thead>
                            <tr>
                                <th style="width:50px">No</th>
                                <th>NIP</th>
                                <th>Nama Lengkap</th>
                                <th>Gender</th>
                                <th>Tgl Lahir</th>
                                <th>Usia</th>
                                <th>Jabatan</th>
                                <th>Pendidikan</th>
                                <th>Status</th>
                                <th style="width:140px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php if (!empty($semuaData)): foreach ($semuaData as $i => $r): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><strong><?= htmlspecialchars($r['nip'] ?? '-') ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                 style="width:36px;height:36px;font-size:.82rem;">
                                                <?= strtoupper(substr($r['nama_lengkap'], 0, 2)) ?>
                                            </div>
                                            <div>
                                                <strong><?= htmlspecialchars($r['nama_lengkap']) ?></strong>
                                                <?php if (!empty($r['email'])): ?>
                                                    <br><small class="text-muted"><?= htmlspecialchars($r['email']) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?= $r['jenis_kelamin'] === 'Laki-laki' ? 'badge-male' : 'badge-female' ?>">
                                            <i class="bi bi-<?= $r['jenis_kelamin'] === 'Laki-laki' ? 'gender-male' : 'gender-female' ?> me-1"></i>
                                            <?= $r['jenis_kelamin'] ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($r['tanggal_lahir'])) ?></td>
                                    <td><strong><?= Pegawai::hitungUsia($r['tanggal_lahir']) ?> thn</strong></td>
                                    <td><?= htmlspecialchars($r['jabatan'] ?? '-') ?></td>
                                    <td><span class="badge bg-info"><?= $r['pendidikan_terakhir'] ?></span></td>
                                    <td>
                                        <?php 
                                        $statusClass = match($r['status_kerja']) {
                                            'Tetap' => 'success',
                                            'Kontrak' => 'warning',
                                            'Magang' => 'info',
                                            default => 'secondary'
                                        };
                                        ?>
                                        <span class="badge bg-<?= $statusClass ?>"><?= $r['status_kerja'] ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 action-buttons">
                                            <!-- Tombol Edit -->
                                            <a href="?action=edit&id=<?= $r['id'] ?>"
                                               class="btn btn-warning btn-sm btn-icon"
                                               title="Edit Data">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            
                                            <!-- Tombol Hapus (SweetAlert2) -->
                                            <button type="button"
                                                    class="btn btn-danger btn-sm btn-icon btn-delete"
                                                    title="Hapus Data"
                                                    data-id="<?= $r['id'] ?>"
                                                    data-nama="<?= htmlspecialchars($r['nama_lengkap']) ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; else: ?>
                                <!-- Empty State -->
                                <tr>
                                    <td colspan="10" class="text-center py-5">
                                        <div class="empty-state">
                                            <i class="bi bi-inbox"></i>
                                            <h5 class="mt-3">Tidak Ada Data</h5>
                                            <p><?= !empty($searchKeyword) ? 'Pencarian tidak menemukan hasil.' : 'Belum ada data pegawai.' ?></p>
                                            <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
                                                <i class="bi bi-plus-circle me-1"></i>Tambah Data Pertama
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Table Footer -->
                <?php if (!empty($semuaData)): ?>
                    <div class="card-footer bg-transparent py-2 px-3">
                        <small class="text-muted">
                            <i class="bi bi-database me-1"></i>
                            Total <strong id="visibleRowCount"><?= count($semuaData) ?> data</strong>
                            <?php if (!empty($searchKeyword)): ?>
                                (dari pencarian: "<?= htmlspecialchars($searchKeyword) ?>")
                            <?php endif; ?>
                        </small>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>

    <!-- ===== MODAL FORM (Tambah/Edit) ===== -->
    <div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="modalFormLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h5 class="modal-title" id="modalFormLabel">
                        <i class="bi bi-person-plus me-2"></i>
                        <span id="modalTitle">Tambah Pegawai Baru</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <!-- Modal Body - Form -->
                <div class="modal-body">
                    <form id="formPegawai" method="POST" action="" data-validate novalidate>
                        
                        <!-- Hidden Fields -->
                        <input type="hidden" name="id" id="inputId" value="<?= $editData['id'] ?? '' ?>">
                        <input type="hidden" name="action" id="inputAction" value="<?= $isEditMode ? 'update' : 'create' ?>">
                        
                        <div class="row g-3">
                            
                            <!-- Row 1: NIP & Nama -->
                            <div class="col-md-4">
                                <label for="inputNip" class="form-label">NIP</label>
                                <input type="text" class="form-control" id="inputNip" name="nip"
                                       value="<?= htmlspecialchars($editData['nip'] ?? '') ?>"
                                       placeholder="Contoh: P001" maxlength="20">
                                <div class="form-text">Opsional (unik)</div>
                            </div>
                            
                            <div class="col-md-8">
                                <label for="inputNama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="inputNama" name="nama_lengkap"
                                       value="<?= htmlspecialchars($editData['nama_lengkap'] ?? '') ?>"
                                       placeholder="Masukkan nama lengkap" required maxlength="100">
                            </div>
                            
                            <!-- Row 2: Gender & Tempat/Tanggal Lahir -->
                            <div class="col-md-4">
                                <label for="inputJK" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select" id="inputJK" name="jenis_kelamin" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" <?= ($editData['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= ($editData['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="inputTempatLahir" class="form-label">Tempat Lahir</label>
                                <input type="text" class="form-control" id="inputTempatLahir" name="tempat_lahir"
                                       value="<?= htmlspecialchars($editData['tempat_lahir'] ?? '') ?>"
                                       placeholder="Jakarta" maxlength="50">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="inputTanggalLahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="inputTanggalLahir" name="tanggal_lahir"
                                       value="<?= $editData['tanggal_lahir'] ?? '' ?>" required>
                            </div>
                            
                            <!-- Row 3: Kontak -->
                            <div class="col-md-6">
                                <label for="inputTelepon" class="form-label">No. Telepon/HP</label>
                                <input type="tel" class="form-control" id="inputTelepon" name="no_telepon"
                                       value="<?= htmlspecialchars($editData['no_telepon'] ?? '') ?>"
                                       placeholder="08xxxxxxxxxx" maxlength="15">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="inputEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="inputEmail" name="email"
                                       value="<?= htmlspecialchars($editData['email'] ?? '') ?>"
                                       placeholder="contoh@email.com" maxlength="100">
                            </div>
                            
                            <!-- Row 4: Alamat -->
                            <div class="col-12">
                                <label for="inputAlamat" class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control" id="inputAlamat" name="alamat" rows="2"
                                          placeholder="Masukkan alamat lengkap"><?= htmlspecialchars($editData['alamat'] ?? '') ?></textarea>
                            </div>
                            
                            <!-- Row 5: Jabatan & Departemen -->
                            <div class="col-md-6">
                                <label for="inputJabatan" class="form-label">Jabatan</label>
                                <input type="text" class="form-control" id="inputJabatan" name="jabatan"
                                       value="<?= htmlspecialchars($editData['jabatan'] ?? '') ?>"
                                       placeholder="Senior Developer" maxlength="100">
                            </div>
                            
                            <div class="col-md-6">
                                <label for="inputDepartemen" class="form-label">Departemen</label>
                                <input type="text" class="form-control" id="inputDepartemen" name="departemen"
                                       value="<?= htmlspecialchars($editData['departemen'] ?? '') ?>"
                                       placeholder="IT Department" maxlength="100">
                            </div>
                            
                            <!-- Row 6: Pendidikan, Tanggal Gabung, Status -->
                            <div class="col-md-4">
                                <label for="inputPendidikan" class="form-label">Pendidikan Terakhir <span class="text-danger">*</span></label>
                                <select class="form-select" id="inputPendidikan" name="pendidikan_terakhir" required>
                                    <option value="">-- Pilih --</option>
                                    <?php foreach(['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'] as $p): ?>
                                        <option value="<?= $p ?>" <?= ($editData['pendidikan_terakhir'] ?? '') === $p ? 'selected' : '' ?>>
                                            <?= $p ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label for="inputTanggalGabung" class="form-label">Tanggal Gabung</label>
                                <input type="date" class="form-control" id="inputTanggalGabung" name="tanggal_gabung"
                                       value="<?= $editData['tanggal_gabung'] ?? '' ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label for="inputStatusKerja" class="form-label">Status Kerja</label>
                                <select class="form-select" id="inputStatusKerja" name="status_kerja">
                                    <option value="Tetap" <?= ($editData['status_kerja'] ?? '') === 'Tetap' ? 'selected' : '' ?>>Tetap</option>
                                    <option value="Kontrak" <?= ($editData['status_kerja'] ?? '') === 'Kontrak' ? 'selected' : '' ?>>Kontrak</option>
                                    <option value="Magang" <?= ($editData['status_kerja'] ?? '') === 'Magang' ? 'selected' : '' ?>>Magang</option>
                                </select>
                            </div>
                            
                        </div><!-- End Row -->
                        
                    </form>
                </div>
                
                <!-- Modal Footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1"></i>Batal
                    </button>
                    <button type="submit" form="formPegawai" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i><span id="btnSubmitText">Simpan Data</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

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
    <script src="assets/js/app.js"></script>
    
    <!-- Page-specific JavaScript -->
    <script>
        /**
         * Reset form ke mode Create
         */
        function resetForm() {
            document.getElementById('modalTitle').textContent = 'Tambah Pegawai Baru';
            document.getElementById('btnSubmitText').textContent = 'Simpan Data';
            document.getElementById('inputAction').value = 'create';
            document.getElementById('inputId').value = '';
            
            // Reset form validation
            Validator.resetForm(document.getElementById('formPegawai'));
        }

        /**
         * Update tampilan ke mode Edit
         */
        function updateToEditMode() {
            document.getElementById('modalTitle').textContent = 'Edit Data Pegawai';
            document.getElementById('btnSubmitText').textContent = 'Update Data';
            document.getElementById('inputAction').value = 'update';
        }

        // Inisialisasi saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            
            // Inisialisasi tooltip
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            [...tooltipTriggerList].map(el => new bootstrap.Tooltip(el));
            
            // Jika mode edit aktif, buka modal otomatis
            <?php if ($isEditMode && $editData): ?>
                updateToEditMode();
                const modal = new bootstrap.Modal(document.getElementById('modalForm'));
                modal.show();
            <?php endif; ?>
        });

        // Konfirmasi sebelum submit update
        document.getElementById('formPegawai').addEventListener('submit', function(e) {
            const action = document.getElementById('inputAction').value;
            
            if (action === 'update') {
                e.preventDefault();
                Swal.fire({
                    title: 'Konfirmasi Update',
                    text: 'Apakah Anda yakin ingin memperbarui data ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4361ee',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '<i class="bi bi-check-lg me-1"></i>Ya, Update!',
                    cancelButtonText: '<i class="bi bi-x-lg me-1"></i>Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>
