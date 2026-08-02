<?php
/**
 * ============================================================
 * FILE: classes/Pegawai.php
 * DESKRIPSI: Kelas Pegawai untuk operasi CRUD
 * PENDEKATAN: OOP (Object-Oriented Programming)
 * 
 * Fitur CRUD:
 * - Create: Tambah data pegawai baru
 * - Read: Ambil data (single, all, search)
 * - Update: Ubah data pegawai
 * - Delete: Hapus data pegawai
 * - Statistics: Data untuk dashboard Chart.js
 * 
 * @author    Tim Pengembang
 * @version   1.0.0
 * ============================================================ */

// Memuat konfigurasi database
require_once __DIR__ . '/../config/koneksi.php';

/**
 * Class Pegawai
 * Kelas utama untuk mengelola data pegawai di database
 */
class Pegawai {
    
    /** @var PDO Objek koneksi database */
    private $pdo;
    
    /** @var string Nama tabel database */
    private $table = 'pegawai';
    
    /**
     * Constructor: Inisialisasi koneksi database
     */
    public function __construct() {
        $this->pdo = getDBConnection();
    }
    
    // ====================================================================
    // CREATE - Menambah Data Baru
    // ====================================================================
    
    /**
     * Menambahkan data pegawai baru ke database
     * 
     * @param array $data Data pegawai (nama_lengkap, jenis_kelamin, tanggal_lahir, dll)
     * @return bool True jika berhasil, False jika gagal
     */
    public function create(array $data): bool {
        try {
            $sql = "INSERT INTO {$this->table} (
                nip, nama_lengkap, jenis_kelamin, tempat_lahir,
                tanggal_lahir, alamat, no_telepon, email,
                jabatan, departemen, pendidikan_terakhir,
                tanggal_gabung, status_kerja
            ) VALUES (
                :nip, :nama_lengkap, :jenis_kelamin, :tempat_lahir,
                :tanggal_lahir, :alamat, :no_telepon, :email,
                :jabatan, :departemen, :pendidikan_terakhir,
                :tanggal_gabung, :status_kerja
            )";
            
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':nip'               => $data['nip'] ?? null,
                ':nama_lengkap'      => $data['nama_lengkap'],
                ':jenis_kelamin'     => $data['jenis_kelamin'],
                ':tempat_lahir'      => $data['tempat_lahir'] ?? null,
                ':tanggal_lahir'     => $data['tanggal_lahir'],
                ':alamat'            => $data['alamat'] ?? null,
                ':no_telepon'        => $data['no_telepon'] ?? null,
                ':email'             => $data['email'] ?? null,
                ':jabatan'           => $data['jabatan'] ?? null,
                ':departemen'        => $data['departemen'] ?? null,
                ':pendidikan_terakhir' => $data['pendidikan_terakhir'],
                ':tanggal_gabung'    => $data['tanggal_gabung'] ?? null,
                ':status_kerja'      => $data['status_kerja'] ?? 'Tetap'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error create pegawai: " . $e->getMessage());
            return false;
        }
    }
    
    // ====================================================================
    // READ - Membaca Data
    // ====================================================================
    
    /**
     * Mengambil semua data pegawai
     * @return array Array of pegawai records
     */
    public function getAll(): array {
        try {
            $stmt = $this->pdo->query("SELECT * FROM {$this->table} ORDER BY id DESC");
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error getAll: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Mengambil data pegawai berdasarkan ID
     * @param int $id ID pegawai
     * @return array|null Data pegawai atau null
     */
    public function getById(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = ? LIMIT 1");
            $stmt->execute([$id]);
            $result = $stmt->fetch();
            return $result ?: null;
        } catch (PDOException $e) {
            error_log("Error getById: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Mencari pegawai berdasarkan NIP
     * @param string $nip NIP yang dicari
     * @param int|null $excludeId ID yang dikecualikan (untuk update)
     * @return array|null Data pegawai atau null
     */
    public function getByNip(string $nip, ?int $excludeId = null): ?array {
        try {
            if ($excludeId !== null) {
                $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE nip = ? AND id != ? LIMIT 1");
                $stmt->execute([$nip, $excludeId]);
            } else {
                $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE nip = ? LIMIT 1");
                $stmt->execute([$nip]);
            }
            return $stmt->fetch() ?: null;
        } catch (PDOException $e) {
            error_log("Error getByNip: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Mencari pegawai berdasarkan keyword
     * @param string $keyword Kata kunci pencarian
     * @return array Hasil pencarian
     */
    public function search(string $keyword): array {
        try {
            $search = "%{$keyword}%";
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE 
                nama_lengkap LIKE ? OR nip LIKE ? OR email LIKE ? OR jabatan LIKE ?
                ORDER BY id DESC");
            $stmt->execute([$search, $search, $search, $search]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error search: " . $e->getMessage());
            return [];
        }
    }
    
    // ====================================================================
    // UPDATE - Mengubah Data
    // ====================================================================
    
    /**
     * Memperbarui data pegawai
     * @param int $id ID pegawai
     * @param array $data Data baru
     * @return bool True jika berhasil
     */
    public function update(int $id, array $data): bool {
        try {
            $sql = "UPDATE {$this->table} SET
                nip=?, nama_lengkap=?, jenis_kelamin=?, tempat_lahir=?,
                tanggal_lahir=?, alamat=?, no_telepon=?, email=?,
                jabatan=?, departemen=?, pendidikan_terakhir=?,
                tanggal_gabung=?, status_kerja=?
                WHERE id=?";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                $data['nip'] ?? null,
                $data['nama_lengkap'],
                $data['jenis_kelamin'],
                $data['tempat_lahir'] ?? null,
                $data['tanggal_lahir'],
                $data['alamat'] ?? null,
                $data['no_telepon'] ?? null,
                $data['email'] ?? null,
                $data['jabatan'] ?? null,
                $data['departemen'] ?? null,
                $data['pendidikan_terakhir'],
                $data['tanggal_gabung'] ?? null,
                $data['status_kerja'] ?? 'Tetap',
                $id
            ]);
        } catch (PDOException $e) {
            error_log("Error update: " . $e->getMessage());
            return false;
        }
    }
    
    // ====================================================================
    // DELETE - Menghapus Data
    // ====================================================================
    
    /**
     * Menghapus data pegawai berdasarkan ID
     * @param int $id ID pegawai yang akan dihapus
     * @return bool True jika berhasil
     */
    public function delete(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
            return $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log("Error delete: " . $e->getMessage());
            return false;
        }
    }
    
    // ====================================================================
    // STATISTIK DASHBOARD (untuk Chart.js)
    // ====================================================================
    
    /**
     * Mendapatkan total jumlah pegawai
     * @return int Total pegawai
     */
    public function getTotal(): int {
        try {
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM {$this->table}");
            return (int)$stmt->fetch()['total'];
        } catch (Exception $e) { return 0; }
    }
    
    /**
     * Statistik perbandingan gender (untuk Bar Chart)
     * @return array ['labels'=>[], 'data'=>[]]
     */
    public function getStatistikGender(): array {
        try {
            $stmt = $this->pdo->query("SELECT jenis_kelamin, COUNT(*) as jml FROM {$this->table} GROUP BY jenis_kelamin");
            $result = ['labels' => [], 'data' => []];
            while ($row = $stmt->fetch()) {
                $result['labels'][] = $row['jenis_kelamin'];
                $result['data'][] = (int)$row['jml'];
            }
            return $result;
        } catch (Exception $e) { return ['labels' => [], 'data' => []]; }
    }
    
    /**
     * Statistik komposisi pendidikan (untuk Doughnut/Pie Chart)
     * @return array ['labels'=>[], 'data'=>[]]
     */
    public function getStatistikPendidikan(): array {
        try {
            $stmt = $this->pdo->query("SELECT pendidikan_terakhir, COUNT(*) as jml FROM {$this->table} 
                GROUP BY pendidikan_terakhir 
                ORDER BY FIELD(pendidikan_terakhir,'SD','SMP','SMA/SMK','D3','S1','S2','S3')");
            $result = ['labels' => [], 'data' => []];
            while ($row = $stmt->fetch()) {
                $result['labels'][] = $row['pendidikan_terakhir'];
                $result['data'][] = (int)$row['jml'];
            }
            return $result;
        } catch (Exception $e) { return ['labels' => [], 'data' => []]; }
    }
    
    /**
     * Statistik distribusi usia (untuk Bar Chart)
     * @return array ['labels'=>[], 'data'=>[]]
     */
    public function getStatistikUsia(): array {
        try {
            $stmt = $this->pdo->query("SELECT 
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()) < 25 THEN '< 25 thn'
                    WHEN TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()) BETWEEN 25 AND 30 THEN '25-30 thn'
                    WHEN TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()) BETWEEN 31 AND 35 THEN '31-35 thn'
                    WHEN TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()) BETWEEN 36 AND 40 THEN '36-40 thn'
                    ELSE '> 40 thn'
                END as kelompok,
                COUNT(*) as jml 
                FROM {$this->table} 
                GROUP BY kelompok 
                ORDER BY MIN(TIMESTAMPDIFF(YEAR,tanggal_lahir,CURDATE()))");
            
            $order = ['< 25 thn', '25-30 thn', '31-35 thn', '36-40 thn', '> 40 thn'];
            $result = array_fill(0, 5, 0); // Default 0 untuk setiap kelompok
            
            while ($row = $stmt->fetch()) {
                $idx = array_search($row['kelompok'], $order);
                if ($idx !== false) {
                    $result[$idx] = (int)$row['jml'];
                }
            }
            
            return ['labels' => $order, 'data' => $result];
        } catch (Exception $e) { return ['labels' => [], 'data' => []]; }
    }
    
    /**
     * Menghitung usia dari tanggal lahir (Static Helper)
     * @param string $tanggalLahir Format Y-m-d
     * @return int Usia dalam tahun
     */
    public static function hitungUsia(string $tanggalLahir): int {
        if (!$tanggalLahir) return 0;
        $lahir = new DateTime($tanggalLahir);
        return $lahir->diff(new DateTime())->y;
    }
}
?>
