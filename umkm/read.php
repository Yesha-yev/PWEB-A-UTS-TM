<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/header.php';

$where = "";
$params = [];

if (!empty($_GET['search'])) {
  $where = "WHERE nama_umkm LIKE ?";
  $params[] = "%" . $_GET['search'] . "%";
}

$sql = "SELECT * FROM umkm $where ORDER BY id_umkm DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$umkms = $stmt->fetchAll();
?>
<section class="hero" style="background-image:url('https://cdn.antaranews.com/cache/1200x800/2023/09/01/Resizer_16935841251731.jpg')">
  <div class="hero-inner container">
    <h1>UMKM Lokal</h1>
    <p class="lead">Daftar UMKM</p>
    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalCreateUmkm">+ Tambah UMKM</button>
  </div>
</section>

<div class="container-cards">
  <div class="search-bar mb-3">
    <form method="get" class="d-flex">
      <input name="search" class="form-control me-2" placeholder="Cari UMKM..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
      <button type="submit" class="btn btn-outline-secondary">Filter</button>
    </form>
  </div>

  <div class="table-responsive reveal">
    <table class="table table-striped align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Pemilik</th>
          <th>Kategori</th>
          <th>Kontak</th>
          <th>Tanggal Daftar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($umkms as $u): ?>
          <tr>
            <td><?= htmlspecialchars($u['id_umkm']) ?></td>
            <td><?= htmlspecialchars($u['nama_umkm']) ?></td>
            <td><?= htmlspecialchars($u['pemilik']) ?></td>
            <td><?= htmlspecialchars($u['kategori']) ?></td>
            <td><?= htmlspecialchars($u['kontak']) ?></td>
            <td><?= htmlspecialchars($u['tanggal_daftar']) ?></td>
            <td class="table-actions">
              <button class="btn btn-sm btn-warning" 
                data-bs-toggle="modal" 
                data-bs-target="#modalEditUmkm"
                data-id="<?= $u['id_umkm'] ?>"
                data-nama="<?= htmlspecialchars($u['nama_umkm']) ?>"
                data-pemilik="<?= htmlspecialchars($u['pemilik']) ?>"
                data-kategori="<?= htmlspecialchars($u['kategori']) ?>"
                data-kontak="<?= htmlspecialchars($u['kontak']) ?>"
                data-alamat="<?= htmlspecialchars($u['alamat']) ?>"
                data-foto="<?= htmlspecialchars($u['foto']) ?>">
                Edit
              </button>
              <a href="delete.php?id=<?= $u['id_umkm'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Create -->
<div class="modal fade" id="modalCreateUmkm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="create.php">
      <div class="modal-header">
        <h5 class="modal-title">Tambah UMKM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3"><label>Nama UMKM</label><input name="nama_umkm" class="form-control" required></div>
        <div class="mb-3"><label>Pemilik</label><input name="pemilik" class="form-control"></div>
        <div class="mb-3"><label>Kategori</label><input name="kategori" class="form-control"></div>
        <div class="mb-3"><label>Kontak</label><input name="kontak" class="form-control"></div>
        <div class="mb-3"><label>Foto (URL)</label><input name="foto" class="form-control"></div>
        <div class="mb-3"><label>Alamat</label><textarea name="alamat" class="form-control"></textarea></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button class="btn btn-success">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEditUmkm" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="update.php">
      <div class="modal-header">
        <h5 class="modal-title">Edit UMKM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id_umkm" id="edit_id">
        <div class="mb-3"><label>Nama UMKM</label><input id="edit_nama" name="nama_umkm" class="form-control" required></div>
        <div class="mb-3"><label>Pemilik</label><input id="edit_pemilik" name="pemilik" class="form-control"></div>
        <div class="mb-3"><label>Kategori</label><input id="edit_kategori" name="kategori" class="form-control"></div>
        <div class="mb-3"><label>Kontak</label><input id="edit_kontak" name="kontak" class="form-control"></div>
        <div class="mb-3"><label>Foto (URL)</label><input id="edit_foto" name="foto" class="form-control"></div>
        <div class="mb-3"><label>Alamat</label><textarea id="edit_alamat" name="alamat" class="form-control"></textarea></div>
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
  var editModal = document.getElementById('modalEditUmkm');
  editModal.addEventListener('show.bs.modal', function (event) {
    var btn = event.relatedTarget;
    document.getElementById('edit_id').value = btn.getAttribute('data-id');
    document.getElementById('edit_nama').value = btn.getAttribute('data-nama');
    document.getElementById('edit_pemilik').value = btn.getAttribute('data-pemilik');
    document.getElementById('edit_kategori').value = btn.getAttribute('data-kategori');
    document.getElementById('edit_kontak').value = btn.getAttribute('data-kontak');
    document.getElementById('edit_alamat').value = btn.getAttribute('data-alamat');
    document.getElementById('edit_foto').value = btn.getAttribute('data-foto');
  });
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
