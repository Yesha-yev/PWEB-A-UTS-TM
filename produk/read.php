<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/header.php';

// Ambil daftar produk + nama UMKM
$stmt = $pdo->query("SELECT p.*, u.nama_umkm FROM produk p 
  LEFT JOIN umkm u ON p.id_umkm = u.id_umkm 
  ORDER BY p.id_produk DESC");
$rows = $stmt->fetchAll();

// Ambil daftar UMKM untuk dropdown form
$umkmList = $pdo->query("SELECT id_umkm,nama_umkm FROM umkm ORDER BY nama_umkm")->fetchAll();
?>

<section class="hero" style="background-image:url('https://cdn.antaranews.com/cache/1200x800/2023/09/01/Resizer_16935841251731.jpg">
  <div class="hero-inner container">
    <h1>Produk</h1>
    <p class="lead">Daftar produk UMKM Banyuwangi</p>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCreateProd">+ Tambah Produk</button>
  </div>
</section>

<div class="container-cards">
  <div class="table-responsive reveal">
    <table class="table table-striped align-middle">
      <thead><tr><th>#</th><th>Nama Produk</th><th>UMKM</th><th>Harga</th><th>Stok</th><th>Gambar</th><th>Aksi</th></tr></thead>
      <tbody>
        <?php foreach($rows as $p): ?>
          <tr>
            <td><?= $p['id_produk'] ?></td>
            <td><?= htmlspecialchars($p['nama_produk'] ?? '-') ?></td>
            <td><?= htmlspecialchars($p['nama_umkm'] ?? '-') ?></td>
            <td>Rp <?= number_format($p['harga'] ?? 0, 0, ',', '.') ?></td>
            <td><?= (int)($p['stok'] ?? 0) ?></td>
            <td>
              <?php if (!empty($p['gambar'])): ?>
                <img src="<?= htmlspecialchars($p['gambar']) ?>" alt="Gambar" style="width:70px;height:70px;object-fit:cover;border-radius:8px;">
              <?php else: ?>
                <span class="text-muted">-</span>
              <?php endif; ?>
            </td>
            <td>
              <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditProd"
                data-id="<?= $p['id_produk'] ?>"
                data-nama="<?= htmlspecialchars($p['nama_produk'] ?? '', ENT_QUOTES) ?>"
                data-umkm="<?= $p['id_umkm'] ?>"
                data-harga="<?= $p['harga'] ?>"
                data-stok="<?= $p['stok'] ?>"
                data-des="<?= htmlspecialchars($p['deskripsi'] ?? '', ENT_QUOTES) ?>"
                data-gambar="<?= htmlspecialchars($p['gambar'] ?? '', ENT_QUOTES) ?>">Edit</button>

              <a href="delete.php?id=<?= $p['id_produk'] ?>" 
                 class="btn btn-sm btn-danger" 
                 onclick="return confirm('Hapus produk ini beserta transaksi terkait?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="modalCreateProd" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="create.php">
      <div class="modal-header">
        <h5 class="modal-title">Tambah Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label>UMKM</label>
          <select name="id_umkm" class="form-control">
            <?php foreach($umkmList as $u): ?>
              <option value="<?= $u['id_umkm'] ?>"><?= htmlspecialchars($u['nama_umkm']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label>Nama Produk</label><input name="nama_produk" class="form-control" required></div>
        <div class="mb-3"><label>Harga</label><input name="harga" type="number" class="form-control" required></div>
        <div class="mb-3"><label>Stok</label><input name="stok" type="number" class="form-control" required></div>
        <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" class="form-control"></textarea></div>
        <div class="mb-3"><label>URL Gambar</label><input name="gambar" class="form-control"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit Produk -->
<div class="modal fade" id="modalEditProd" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="update.php">
      <div class="modal-header">
        <h5 class="modal-title">Edit Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_produk" id="edit_id">
        <div class="mb-3">
          <label>UMKM</label>
          <select name="id_umkm" id="edit_umkm" class="form-control">
            <?php foreach($umkmList as $u): ?>
              <option value="<?= $u['id_umkm'] ?>"><?= htmlspecialchars($u['nama_umkm']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="mb-3"><label>Nama Produk</label><input name="nama_produk" id="edit_nama" class="form-control" required></div>
        <div class="mb-3"><label>Harga</label><input name="harga" id="edit_harga" type="number" class="form-control" required></div>
        <div class="mb-3"><label>Stok</label><input name="stok" id="edit_stok" type="number" class="form-control" required></div>
        <div class="mb-3"><label>Deskripsi</label><textarea name="deskripsi" id="edit_deskripsi" class="form-control"></textarea></div>
        <div class="mb-3"><label>URL Gambar</label><input name="gambar" id="edit_gambar" class="form-control"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
  var editModal = document.getElementById('modalEditProd');
  editModal.addEventListener('show.bs.modal', function (event) {
    var btn = event.relatedTarget;
    document.getElementById('edit_id').value = btn.getAttribute('data-id');
    document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
    document.getElementById('edit_umkm').value = btn.getAttribute('data-umkm');
    document.getElementById('edit_harga').value = btn.getAttribute('data-harga');
    document.getElementById('edit_stok').value = btn.getAttribute('data-stok');
    document.getElementById('edit_deskripsi').value = btn.getAttribute('data-des');
    document.getElementById('edit_gambar').value = btn.getAttribute('data-gambar');
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
