<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id_umkm'] ?? 0);
  $nama = trim($_POST['nama_umkm'] ?? '');
  $pemilik = trim($_POST['pemilik'] ?? '');
  $kategori = trim($_POST['kategori'] ?? '');
  $kontak = trim($_POST['kontak'] ?? '');
  $alamat = trim($_POST['alamat'] ?? '');
  $foto = trim($_POST['foto'] ?? '');

  if ($id && $nama !== '') {
    $stmt = $pdo->prepare("UPDATE umkm SET nama_umkm=?, pemilik=?, kategori=?, kontak=?, alamat=?, foto=? WHERE id_umkm=?");
    $stmt->execute([$nama, $pemilik, $kategori, $kontak, $alamat, $foto, $id]);
  }
}

header('Location: read.php');
exit;
?>
