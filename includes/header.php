<?php
if (!defined('BASE_URL')) define('BASE_URL', '/UMKM_BANYUWANGI');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>UMKM Banyuwangi</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link rel="stylesheet" href="<?php echo BASE_URL ?>/assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light fixed-top shadow-sm" style="backdrop-filter: blur(4px);">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo BASE_URL ?>/index.php">
      <img src="https://dlh.banyuwangikab.go.id/images/bwh.webp" class="navbar-logo" alt="logo">
      <div>
        <div class="fw-bold text-success">UMKM Banyuwangi</div>
        <small class="text-muted">Pertanian Digital & Ekonomi Lokal</small>
      </div>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL ?>/index.php">Beranda</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL ?>/umkm/read.php">UMKM</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL ?>/produk/read.php">Produk</a></li>
        <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL ?>/transaksi/read.php">Transaksi</a></li>
        <?php if(!empty($_SESSION['admin'])): ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL ?>/dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link text-danger" href="<?php echo BASE_URL ?>/logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL ?>/login.php">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div style="height:72px"></div>
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:2000">
  <div id="toastContainer"></div>
</div>
<main class="site-main">
