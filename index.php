<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/header.php';
echo '<script>document.body.classList.add("home");</script>';

$umkmCount = $pdo->query("SELECT COUNT(*) FROM umkm")->fetchColumn();
$produkCount = $pdo->query("SELECT COUNT(*) FROM produk")->fetchColumn();
$transaksiCount = $pdo->query("SELECT COUNT(*) FROM transaksi")->fetchColumn();

$umkmList = $pdo->query("SELECT nama_umkm FROM umkm LIMIT 5")->fetchAll();
$produkList = $pdo->query("SELECT nama_produk FROM produk LIMIT 5")->fetchAll();
?>

<section class="hero" style="background-image:url('https://cdn.antaranews.com/cache/1200x800/2023/09/01/Resizer_16935841251731.jpg')">
  <div class="hero-inner container text-center">
    <span class="badge-cta mb-3 animate__animated animate__fadeInDown">Dukung Lokal • Produk Pertanian</span>
    <h1 class="animate__animated animate__fadeInUp">Selamat Datang di <span class="text-success">UMKM Banyuwangi</span></h1>
    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Temukan produk lokal & dukung petani serta pelaku UMKM.</p>
    <div class="mt-3 d-flex justify-content-center gap-2 animate__animated animate__fadeInUp animate__delay-2s">
      <a href="<?php echo BASE_URL ?>/umkm/read.php" class="btn btn-success btn-lg shadow">Jelajahi UMKM</a>
      <a href="<?php echo BASE_URL ?>/produk/read.php" class="btn btn-outline-secondary btn-lg">Lihat Produk</a>
    </div>
  </div>
</section>

<div class="container-cards my-5">
  <div class="grid">
    <!-- Card UMKM -->
    <div class="card-umkm reveal card-hover p-0 animate__animated animate__fadeInUp">
      <div class="card-body">
        <h5>UMKM Terdaftar</h5>
        <p class="h2 fw-bold text-success"><?php echo (int)$umkmCount ?></p>
        <div class="meta-row">
          <small class="text-muted">Total UMKM</small>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-success" data-bs-toggle="collapse" data-bs-target="#listUmkm">Tampilkan</button>
            <a href="<?php echo BASE_URL ?>/umkm/read.php" class="btn btn-sm btn-success">Lihat Semua</a>
          </div>
        </div>
        <div id="listUmkm" class="collapse mt-2">
          <ul class="list-group list-group-flush small">
            <?php foreach ($umkmList as $u): ?>
              <li class="list-group-item"><?= htmlspecialchars($u['nama_umkm']) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>

    <!-- Card Produk -->
    <div class="card-product reveal card-hover p-0 animate__animated animate__fadeInUp animate__delay-1s">
      <div class="card-body">
        <h5>Produk</h5>
        <p class="h2 fw-bold text-success"><?php echo (int)$produkCount ?></p>
        <div class="meta-row">
          <small class="text-muted">Jenis Produk</small>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-success" data-bs-toggle="collapse" data-bs-target="#listProduk">Tampilkan</button>
            <a href="<?php echo BASE_URL ?>/produk/read.php" class="btn btn-sm btn-success">Lihat Semua</a>
          </div>
        </div>
        <div id="listProduk" class="collapse mt-2">
          <ul class="list-group list-group-flush small">
            <?php foreach ($produkList as $p): ?>
              <li class="list-group-item"><?= htmlspecialchars($p['nama_produk']) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>

    <div class="card-transaksi reveal card-hover p-0 animate__animated animate__fadeInUp animate__delay-2s">
      <div class="card-body">
        <h5>Transaksi</h5>
        <p class="h2 fw-bold text-success"><?php echo (int)$transaksiCount ?></p>
        <div class="meta-row">
          <small class="text-muted">Total Transaksi</small>
          <a href="<?php echo BASE_URL ?>/transaksi/read.php" class="btn btn-sm btn-success">Kelola Data</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Produk Khas Banyuwangi -->
<section class="container my-10">
  <h2 class="text-center mb-4">Produk Asli Banyuwangi</h2>
  <div class="row g-4 justify-content-center align-items-stretch">
    <div class="col-md-4 d-flex">
      <div class="card card-hover shadow-sm border-0 flex-fill h-100">
        <img src="https://images.tokopedia.net/img/cache/500-square/VqbcmM/2022/8/10/c54ab70a-ca3f-4223-b56c-aadb93394a38.jpg" class="card-img-top" alt="Kopi Osing">
        <div class="card-body text-center d-flex flex-column">
          <h5 class="card-title">Kopai Osing</h5>
          <p class="card-text flex-grow-1">Kopi khas Banyuwangi dengan cita rasa kuat dan aroma khas pegunungan Ijen.</p>
          <a href="https://banyuwangikab.go.id" target="_blank" class="btn btn-outline-success mt-auto">Selengkapnya</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 d-flex">
      <div class="card card-hover shadow-sm border-0 flex-fill h-100">
        <img src="https://www.batikprabuseno.com/artikel/wp-content/uploads/2023/12/Motif-Gajah-Oling.png" class="card-img-top" alt="Batik Gajah Oling">
        <div class="card-body text-center d-flex flex-column">
          <h5 class="card-title">Batik Gajah Oling</h5>
          <p class="card-text flex-grow-1">Motif batik khas Banyuwangi dengan filosofi tentang kekuatan dan kebijaksanaan.</p>
          <a href="https://banyuwangikab.go.id" target="_blank" class="btn btn-outline-success mt-auto">Selengkapnya</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 d-flex">
      <div class="card card-hover shadow-sm border-0 flex-fill h-100">
        <img src="https://tse2.mm.bing.net/th/id/OIP.YqqKApdkvkXaAi3hkCEfDgHaE8?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3" class="card-img-top" alt="Pecel Pitik">
        <div class="card-body text-center d-flex flex-column">
          <h5 class="card-title">Pecel Pitik</h5>
          <p class="card-text flex-grow-1">Kuliner tradisional khas Suku Osing yang disajikan dalam upacara adat.</p>
          <a href="https://banyuwangikab.go.id" target="_blank" class="btn btn-outline-success mt-auto">Selengkapnya</a>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 justify-content-center align-items-stretch">
    <div class="col-md-4 d-flex">
      <div class="card card-hover shadow-sm border-0 flex-fill h-100">
        <img src="https://blue.kumparan.com/image/upload/fl_progressive,fl_lossy,c_fill,q_auto:best,w_640/v1510388391/euizdhqaahup60thpnzd.jpg" class="card-img-top" alt="Kopi Osing">
        <div class="card-body text-center d-flex flex-column">
          <h5 class="card-title">Kanggi / Kangge</h5>
          <p class="card-text flex-grow-1">Sebenarnya merujuk pada kata kangge yang artinya persembahan.
              Sedangkan kangi adalah kependekan dari keranjang rasa Banyuwangi.
              Isi kangi beragam mulai dari makanan ringan, souvenir, kopi, kain batik hingga sabun tradisional.
              Pembuatan kangi bertujuan agar buah tangan yang dibawah akan terlihat lebih menarik dan tradisional.</p>
          <a href="https://banyuwangikab.go.id" target="_blank" class="btn btn-outline-success mt-auto">Selengkapnya</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 d-flex">
      <div class="card card-hover shadow-sm border-0 flex-fill h-100">
        <img src="https://tse1.mm.bing.net/th/id/OIP.1qnjC-rGZBU9Ka6VDzSrtgHaFP?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3" class="card-img-top" alt="Batik Gajah Oling">
        <div class="card-body text-center d-flex flex-column">
          <h5 class="card-title">Kue Klemben</h5>
          <p class="card-text flex-grow-1">Jika kue bolu pada umumnya berbentuk bulat, persegi dan ukuran yang besar.
              Maka kue bolu dari Banyuwangi yang disebut klemben berbentuk ikan, bunga dan oval seperti kura-kura kecil.</p>
          <a href="https://banyuwangikab.go.id" target="_blank" class="btn btn-outline-success mt-auto">Selengkapnya</a>
        </div>
      </div>
    </div>

    <div class="col-md-4 d-flex">
      <div class="card card-hover shadow-sm border-0 flex-fill h-100">
        <img src="https://asset-a.grid.id/crop/0x0:0x0/700x465/photo/2019/01/04/2430395479.jpg" class="card-img-top" alt="Pecel Pitik">
        <div class="card-body text-center d-flex flex-column">
          <h5 class="card-title">Kue Bagiak</h5>
          <p class="card-text flex-grow-1">Kue persegi panjang dengan sudut oval dengan rasa manis, gurih dan asin akan lumer seketika di mulut.
              Kue Bagiak terbuat dari bahan-bahan yang sederhana, seperti tepung sagu, susu, telur, gula dan rasa asin dari sedikit garam.
              Seiring berkembangnyy zaman kue bagiak juga sekarang punay varian rasa, misalnya oka, pisang, wijen, coklat, jahe, stroberi hingga durian.</p>
          <a href="https://banyuwangikab.go.id" target="_blank" class="btn btn-outline-success mt-auto">Selengkapnya</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
