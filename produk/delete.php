<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
  $stmt = $pdo->prepare("DELETE FROM produk WHERE id_produk = ?");
  $stmt->execute([$id]);
}

header('Location: read.php');
exit;
