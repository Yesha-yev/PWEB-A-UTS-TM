<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
  // Hapus riwayat terlebih dahulu
  $stmt = $pdo->prepare("DELETE FROM riwayat_transaksi WHERE id_transaksi = ?");
  $stmt->execute([$id]);

  // Baru hapus transaksi utama
  $stmt = $pdo->prepare("DELETE FROM transaksi WHERE id_transaksi = ?");
  $stmt->execute([$id]);
}

header('Location: read.php');
exit;
?>
