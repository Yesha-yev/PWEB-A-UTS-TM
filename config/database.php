<?php
// config/database.php
$host = 'localhost';
$db   = 'umkm_banyuwangi';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
  PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES => false,
];

try {
  $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
  echo "Koneksi gagal: " . $e->getMessage();
  exit;
}

// BASE_URL untuk akses asset dan link, sesuaikan jika akses bukan localhost/umkm_banyuwangi
if (!defined('BASE_URL')) define('BASE_URL', '/umkm_banyuwangi');
