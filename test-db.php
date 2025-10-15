<?php
require_once __DIR__ . '/config/database.php';
echo "Koneksi OK. Jumlah UMKM: " . $pdo->query("SELECT COUNT(*) FROM umkm")->fetchColumn();
