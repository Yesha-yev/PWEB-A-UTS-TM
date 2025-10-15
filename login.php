<?php
require_once __DIR__ . '/config/database.php';
session_start();
if (!empty($_SESSION['admin'])) {
  header('Location: dashboard.php'); exit;
}
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['username'] ?? '');
  $p = trim($_POST['password'] ?? '');
  if ($u === '' || $p === '') $err = 'Masukkan username & password';
  else {
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$u]);
    $a = $stmt->fetch();
    if ($a && $a['password'] === md5($p)) {
      $_SESSION['admin'] = $a['username'];
      header('Location: dashboard.php'); exit;
    } else {
      $err = 'Username atau password salah';
    }
  }
}
require_once __DIR__ . '/includes/header.php';
echo '<script>document.body.classList.add("home");</script>';
?>
<section class="hero" style="background-image:url('https://cdn.antaranews.com/cache/1200x800/2023/09/01/Resizer_16935841251731.jpg')">
  <div class="hero-inner container">
    <h1 class="mb-3">Admin Login</h1>
    <p class="lead mb-4">Masuk sebagai admin untuk mengelola data UMKM, Produk, dan Transaksi.</p>
    <div class="card p-4 form-center">
      <?php if($err): ?><div class="alert alert-danger"><?php echo htmlspecialchars($err) ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3"><label>Username</label><input name="username" class="form-control" required></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
        <div class="d-grid gap-2">
          <button class="btn btn-success">Masuk</button>
          <a href="<?php echo BASE_URL ?>/index.php" class="btn btn-outline-secondary">Kembali</a>
        </div>
      </form>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
