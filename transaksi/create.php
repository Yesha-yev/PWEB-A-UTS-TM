<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id_umkm = (int)($_POST['id_umkm'] ?? 0);
  $id_produk = (int)($_POST['id_produk'] ?? 0);
  $jumlah = (int)($_POST['jumlah'] ?? 1);
  $tanggal = $_POST['tanggal_transaksi'] ?: date('Y-m-d');
  $stmt = $pdo->prepare("SELECT harga FROM produk WHERE id_produk = ?");
  $stmt->execute([$id_produk]);
  $p = $stmt->fetch();
  if ($p) {
    $total = $p['harga'] * $jumlah;
    $pdo->beginTransaction();
    $stmtIns = $pdo->prepare("INSERT INTO transaksi (id_umkm,id_produk,jumlah,total_harga,tanggal_transaksi) VALUES (?,?,?,?,?)");
    $stmtIns->execute([$id_umkm,$id_produk,$jumlah,$total,$tanggal]);
    $lastId = $pdo->lastInsertId();
    $dataBaru = json_encode(['id_transaksi'=>$lastId,'id_umkm'=>$id_umkm,'id_produk'=>$id_produk,'jumlah'=>$jumlah,'total_harga'=>$total,'tanggal_transaksi'=>$tanggal], JSON_UNESCAPED_UNICODE);
    $stmtLog = $pdo->prepare("INSERT INTO riwayat_transaksi (id_transaksi,aksi,data_baru) VALUES (?, 'CREATE', ?)");
    $stmtLog->execute([$lastId,$dataBaru]);
    $pdo->commit();
  }
}
header('Location: read.php'); exit;
