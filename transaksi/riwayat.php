<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/header.php';
$stmt = $pdo->query("SELECT * FROM riwayat_transaksi ORDER BY waktu DESC LIMIT 500");
$rows = $stmt->fetchAll();
?>
<div class="container-cards">
  <h3>Riwayat Transaksi</h3>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>ID Transaksi</th><th>Aksi</th><th>Data Lama</th><th>Data Baru</th><th>Waktu</th></tr></thead>
    <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><?= $r['id_riwayat'] ?></td>
          <td><?= $r['id_transaksi'] ?></td>
          <td><?= $r['aksi'] ?></td>
          <td><pre style="white-space:pre-wrap;max-width:300px">
          <?= htmlspecialchars($r['data_lama'] ?? '') ?>
          </pre></td>
          <td><pre style="white-space:pre-wrap;max-width:300px">
          <?= htmlspecialchars($r['data_baru'] ?? '') ?>
          </pre></td>
          <td><?= $r['waktu'] ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="read.php" class="btn btn-secondary">Kembali</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
