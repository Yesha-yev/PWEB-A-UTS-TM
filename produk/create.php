<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nama = trim($_POST['nama_produk'] ?? '');
  $id_umkm = (int)($_POST['id_umkm'] ?? 0);
  $harga = (float)($_POST['harga'] ?? 0);
  $stok = (int)($_POST['stok'] ?? 0);
  $deskripsi = trim($_POST['deskripsi'] ?? '');
  $gambar = trim($_POST['gambar'] ?? '');

  if ($nama !== '') {
    $stmt = $pdo->prepare("INSERT INTO produk (id_umkm, nama_produk, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$id_umkm, $nama, $harga, $stok, $deskripsi, $gambar]);
  }
}

header('Location: read.php');
exit;
