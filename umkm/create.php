<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama_umkm'] ?? '');
  $pemilik = trim($_POST['pemilik'] ?? '');
  $kategori = trim($_POST['kategori'] ?? '');
  $kontak = trim($_POST['kontak'] ?? '');
  $alamat = trim($_POST['alamat'] ?? '');
  $foto = trim($_POST['foto'] ?? '');
  $tanggal = date('Y-m-d H:i:s'); // waktu saat ini

  if ($nama !== '') {
    $stmt = $pdo->prepare("
      INSERT INTO umkm (nama_umkm, pemilik, kategori, kontak, alamat, foto, tanggal_daftar)
      VALUES (?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$nama, $pemilik, $kategori, $kontak, $alamat, $foto, $tanggal]);
  }
}

header('Location: read.php');
exit;
?>
