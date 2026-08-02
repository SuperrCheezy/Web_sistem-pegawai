<?php
/**
 * ============================================================
 * FILE: config/koneksi.php
 * DESKRIPSI: Kelas Database untuk koneksi MySQL menggunakan PDO
 * PENDEKATAN: OOP - Singleton Pattern
 * 
 * @author    Tim Pengembang
 * @version   1.0.0
 * ============================================================
 */

// Definisi konstanta database (sesuaikan dengan environment Anda)
define('DB_HOST', 'localhost');      // Host database (default: localhost)
define('DB_NAME', 'db_pegawai');     // Nama database
define('DB_USER', 'root');           // Username MySQL (default Laragon: root)
define('DB_PASS', '');               // Password MySQL (default Laragon: kosong)

/**
 * Class Database
 * 
 * Mengimplementasikan Singleton Pattern untuk memastikan
 * hanya ada satu koneksi database aktif per request.
 */
class Database {
    
    /**
     * Instance singleton dari kelas Database
     * @var Database|null
     */
    private static $instance = null;
    
    /**
     * Objek PDO connection
     * @var PDO|null
     */
    private $connection = null;
    
    /**
     * Constructor private (Singleton Pattern)
     * Membuat koneksi PDO saat instance pertama dibuat
     */
    private function __construct() {
        try {
            // Buat DSN (Data Source Name) untuk MySQL
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            
            // Opsi PDO untuk keamanan dan performa
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Error via exception
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Fetch sebagai array asosiatif
                PDO::ATTR_EMULATE_PREPARES   => false,                    // Prepared statements native
            ];
            
            // Buat instance PDO baru
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            // Tampilkan pesan error yang aman
            die("<div style='padding:20px;font-family:Arial;color:red;'>
                <h2>❌ Koneksi Database Gagal</h2>
                <p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
                <hr>
                <h3>📋 Solusi:</h3>
                <ol>
                    <li>Pastikan Apache & MySQL di Laragon sudah START (hijau)</li>
                    <li>Buka phpMyAdmin: http://localhost/phpmyadmin/</li>
                    <li>Import file <strong>database/database.sql</strong></li>
                    <li>Refresh halaman ini</li>
                </ol>
                <p><a href='?page=setup'>🔧 Klik di sini untuk panduan setup</a></p>
            </div>");
        }
    }
    
    /**
     * Mendapatkan instance singleton Database
     * @return Database Instance Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Mendapatkan objek PDO connection
     * @return PDO Objek koneksi PDO
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Mencegah cloning objek (Singleton)
     */
    private function __clone() {}
    
    /**
     * Mencegah unserialization (Singleton)
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

/**
 * Fungsi helper untuk mendapatkan koneksi database cepat
 * @return PDO Objek PDO
 */
function getDBConnection() {
    return Database::getInstance()->getConnection();
}
?>
