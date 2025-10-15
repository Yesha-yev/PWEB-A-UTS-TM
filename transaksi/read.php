<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/header.php';
$stmt = $pdo->query("SELECT t.*, u.nama_umkm, p.nama_produk FROM transaksi t LEFT JOIN umkm u ON t.id_umkm=u.id_umkm LEFT JOIN produk p ON t.id_produk=p.id_produk ORDER BY t.tanggal_transaksi DESC");
$rows = $stmt->fetchAll();
$umkms = $pdo->query("SELECT id_umkm,nama_umkm FROM umkm ORDER BY nama_umkm")->fetchAll();
$produks = $pdo->query("SELECT id_produk,nama_produk,harga FROM produk ORDER BY nama_produk")->fetchAll();
?>
<section class="hero" style="background-image:url('https://cdn.antaranews.com/cache/1200x800/2023/09/01/Resizer_16935841251731.jpg')">
  <div class="hero-inner container">
    <h1>Transaksi</h1>
    <p class="lead">Kelola transaksi</p>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCreateTrans">+ Tambah Transaksi</button>
    <a class="btn btn-outline-secondary" href="riwayat.php">Riwayat</a>
  </div>
</section>

<div class="container-cards">
  <div class="table-responsive reveal">
    <table class="table table-hover align-middle">
      <thead class="table-light"><tr><th>ID</th><th>UMKM</th><th>Produk</th><th>Jumlah</th><th>Total</th><th>Tanggal</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi</td></tr>
        <?php else: foreach($rows as $r): ?>
          <tr>
            <td><?= $r['id_transaksi'] ?></td>
            <td><?= htmlspecialchars($r['nama_umkm'] ?: '-') ?></td>
            <td><?= htmlspecialchars($r['nama_produk'] ?: '-') ?></td>
            <td class="text-center"><?= (int)$r['jumlah'] ?></td>
            <td>Rp <?= number_format($r['total_harga'],0,',','.') ?></td>
            <td><?= htmlspecialchars($r['tanggal_transaksi']) ?></td>
            <td>
              <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditTrans" data-id="<?= $r['id_transaksi'] ?>" data-idproduk="<?= $r['id_produk'] ?>" data-jumlah="<?= $r['jumlah'] ?>" data-tanggal="<?= $r['tanggal_transaksi'] ?>">Edit</button>
              <a href="delete.php?id=<?= $r['id_transaksi'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus transaksi?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Create Modal -->
<div class="modal fade" id="modalCreateTrans" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="create.php">
      <div class="modal-header"><h5 class="modal-title">Tambah Transaksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <div class="mb-3"><label>UMKM</label>
          <select name="id_umkm" class="form-control">
            <?php foreach($umkms as $u): ?><option value="<?= $u['id_umkm'] ?>"><?= htmlspecialchars($u['nama_umkm']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label>Produk</label>
          <select name="id_produk" class="form-control">
            <?php foreach($produks as $p): ?><option value="<?= $p['id_produk'] ?>" data-price="<?= $p['harga'] ?>"><?= htmlspecialchars($p['nama_produk']) ?> — Rp <?= number_format($p['harga'],0,',','.') ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label>Jumlah</label><input type="number" name="jumlah" class="form-control" value="1"></div>
        <div class="mb-3"><label>Tanggal</label><input type="date" name="tanggal_transaksi" class="form-control" value="<?= date('Y-m-d') ?>"></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-success">Simpan</button></div>
    </form>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="modalEditTrans" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="update.php">
      <div class="modal-header"><h5 class="modal-title">Edit Transaksi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
      <div class="modal-body">
        <input type="hidden" name="id_transaksi" id="trans_id">
        <div class="mb-3"><label>Produk</label>
          <select id="trans_prod" name="id_produk" class="form-control">
            <?php foreach($produks as $p): ?><option value="<?= $p['id_produk'] ?>"><?= htmlspecialchars($p['nama_produk']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label>Jumlah</label><input id="trans_jumlah" type="number" name="jumlah" class="form-control" value="1"></div>
        <div class="mb-3"><label>Tanggal</label><input id="trans_tanggal" type="date" name="tanggal_transaksi" class="form-control" value="<?= date('Y-m-d') ?>"></div>
      </div>
      <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Perubahan</button></div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var em = document.getElementById('modalEditTrans');
  em.addEventListener('show.bs.modal', function(e){
    var btn = e.relatedTarget;
    document.getElementById('trans_id').value = btn.getAttribute('data-id');
    document.getElementById('trans_prod').value = btn.getAttribute('data-idproduk') || 0;
    document.getElementById('trans_jumlah').value = btn.getAttribute('data-jumlah') || 1;
    document.getElementById('trans_tanggal').value = btn.getAttribute('data-tanggal') || '';
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
