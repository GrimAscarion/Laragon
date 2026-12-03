<?php
/**
 * Konfigurasi Koneksi Basis Data (PDO MySQL)
 * Mendukung environment lokal (Laragon) dan production (ByetHost/VistaPanel).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Konfigurasi default untuk lingkungan lokal (Laragon)
$db_config = [
    'host'    => getenv('MYSQLHOST') ?: 'localhost',
    'dbname'  => getenv('MYSQLDATABASE') ?: 'inventorisparepart',
    'user'    => getenv('MYSQLUSER') ?: 'root',
    'pass'    => getenv('MYSQLPASSWORD') ?: '',
    'port'    => getenv('MYSQLPORT') ?: '3306',
    'charset' => 'utf8mb4',
    'debug'   => getenv('APP_DEBUG') === 'true',
];

// Jika file config.production.php tersedia (di server hosting), timpa konfigurasi default
$prodConfigFile = __DIR__ . '/config.production.php';
if (file_exists($prodConfigFile)) {
    $prodConfig = require $prodConfigFile;
    if (is_array($prodConfig)) {
        $db_config = array_merge($db_config, $prodConfig);
    }
}

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    $db_config['host'],
    $db_config['port'],
    $db_config['dbname'],
    $db_config['charset']
);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $db_config['user'], $db_config['pass'], $options);
} catch (PDOException $e) {
    error_log('Database connection error: ' . $e->getMessage());
    http_response_code(500);
    if (!empty($db_config['debug'])) {
        die('Koneksi basis data gagal: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
    }
    die('Maaf, sistem sedang mengalami gangguan koneksi basis data. Silakan coba beberapa saat lagi.');
}
