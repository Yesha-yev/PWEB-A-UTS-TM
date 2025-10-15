<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id_transaksi'] ?? 0);
  $id_produk = (int)($_POST['id_produk'] ?? 0);
  $jumlah = (int)($_POST['jumlah'] ?? 1);
  $tanggal = $_POST['tanggal_transaksi'] ?: date('Y-m-d');

  $stmtHarga = $pdo->prepare("SELECT harga FROM produk WHERE id_produk = ?");
  $stmtHarga->execute([$id_produk]);
  $p = $stmtHarga->fetch();

  if ($p && $id) {
    $total = $p['harga'] * $jumlah;

    $stmtOld = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
    $stmtOld->execute([$id]);
    $old = $stmtOld->fetch();

    $stmtUp = $pdo->prepare("UPDATE transaksi SET id_produk=?, jumlah=?, total_harga=?, tanggal_transaksi=? WHERE id_transaksi=?");
    $stmtUp->execute([$id_produk, $jumlah, $total, $tanggal, $id]);

    $stmtBaru = $pdo->prepare("SELECT * FROM transaksi WHERE id_transaksi = ?");
    $stmtBaru->execute([$id]);
    $new = $stmtBaru->fetch();

    $stmtLog = $pdo->prepare("INSERT INTO riwayat_transaksi (id_transaksi, aksi, data_lama, data_baru) VALUES (?, 'UPDATE', ?, ?)");
    $stmtLog->execute([$id, json_encode($old, JSON_UNESCAPED_UNICODE), json_encode($new, JSON_UNESCAPED_UNICODE)]);
  }
}
header('Location: read.php');
exit;
?>
