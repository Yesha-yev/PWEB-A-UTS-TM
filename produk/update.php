<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id_produk'] ?? 0);
  $nama = trim($_POST['nama_produk'] ?? '');
  $id_umkm = (int)($_POST['id_umkm'] ?? 0);
  $harga = (float)($_POST['harga'] ?? 0);
  $stok = (int)($_POST['stok'] ?? 0);
  $deskripsi = trim($_POST['deskripsi'] ?? '');
  $gambar = trim($_POST['gambar'] ?? '');

  if ($id && $nama !== '') {
    $stmt = $pdo->prepare("UPDATE produk SET id_umkm=?, nama_produk=?, harga=?, stok=?, deskripsi=?, gambar=? WHERE id_produk=?");
    $stmt->execute([$id_umkm, $nama, $harga, $stok, $deskripsi, $gambar, $id]);
  }
}

header('Location: read.php');
exit;
