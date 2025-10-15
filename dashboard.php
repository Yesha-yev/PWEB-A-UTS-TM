<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/includes/header.php';
echo '<script>document.body.classList.add("home");</script>';
$umkm = $pdo->query("SELECT COUNT(*) FROM umkm")->fetchColumn();
$produk = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$trans = $pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();
?>
<section class="hero" style="background-image:url('https://cdn.antaranews.com/cache/1200x800/2023/09/01/Resizer_16935841251731.jpg')">
  <div class="hero-inner container">
    <h1 class="mb-2">Dashboard Admin</h1>
    <p class="lead mb-3">Ringkasan singkat sistem</p>
    <div class="d-flex gap-2 justify-content-center">
      <a href="<?php echo BASE_URL ?>/umkm/read.php" class="btn btn-success">Kelola UMKM</a>
      <a href="<?php echo BASE_URL ?>/produk/read.php" class="btn btn-outline-secondary">Kelola Produk</a>
      <a href="<?php echo BASE_URL ?>/transaksi/read.php" class="btn btn-outline-secondary">Kelola Transaksi</a>
    </div>
  </div>
</section>

<div class="container-cards">
  <div class="grid">
    <div class="card-umkm reveal p-0"><div class="card-body"><h5>UMKM</h5><p class="h2 fw-bold text-success"><?php echo (int)$umkm ?></p><a href="<?php echo BASE_URL ?>/umkm/read.php" class="btn btn-sm btn-outline-success">Lihat</a></div></div>
    <div class="card-product reveal p-0"><div class="card-body"><h5>Produk</h5><p class="h2 fw-bold text-success"><?php echo (int)$produk ?></p><a href="<?php echo BASE_URL ?>/produk/read.php" class="btn btn-sm btn-outline-success">Lihat</a></div></div>
    <div class="card-umkm reveal p-0"><div class="card-body"><h5>Transaksi</h5><p class="h2 fw-bold text-success"><?php echo (int)$trans ?></p><a href="<?php echo BASE_URL ?>/transaksi/read.php" class="btn btn-sm btn-outline-success">Lihat</a></div></div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
