<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Wisata Gunung - Mountain Trekker</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        font-family: Poppins, sans-serif;
        background-color: #F4F9FF;
    }
    nav {
        background: #0B3954;
        padding: 15px;
        text-align: center;
    }
    nav a {
        color: white;
        text-decoration: none;
        margin: 0 20px;
        font-weight: 500;
    }
    nav a:hover {
        text-decoration: underline;
    }
    .card img {
        height: 250px;
        object-fit: cover;
    }
</style>
</head>
<body>

<nav>
    <a href="dashboard.php">Home</a>
    <a href="daftar_wisata.php">Daftar Wisata</a>
    <a href="tiket_wisata.php">Tiket Wisata</a>
    <a href="riwayat_tiket.php">Riwayat Tiket</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4"><b>Destinasi Gunung Populer</b></h2>
    <div class="row justify-content-center">

        <!-- Gunung Semeru -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="https://upload.wikimedia.org/wikipedia/commons/5/58/Mount_Semeru_in_East_Java%2C_Indonesia.jpg" class="card-img-top" alt="Gunung Semeru">
                <div class="card-body">
                    <h5 class="card-title">Gunung Semeru</h5>
                    <p>Lokasi: Jawa Timur • Tingkat: Sulit</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailSemeru">Detail</button>
                </div>
            </div>
        </div>

        <!-- Gunung Bromo -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="https://upload.wikimedia.org/wikipedia/commons/3/3e/Mount_Bromo_in_East_Java.jpg" class="card-img-top" alt="Gunung Bromo">
                <div class="card-body">
                    <h5 class="card-title">Gunung Bromo</h5>
                    <p>Lokasi: Jawa Timur • Tingkat: Mudah</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailBromo">Detail</button>
                </div>
            </div>
        </div>

        <!-- Gunung Rinjani -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="https://upload.wikimedia.org/wikipedia/commons/3/32/Rinjani2010.jpg" class="card-img-top" alt="Gunung Rinjani">
                <div class="card-body">
                    <h5 class="card-title">Gunung Rinjani</h5>
                    <p>Lokasi: Lombok • Tingkat: Menengah</p>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailRinjani">Detail</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL SEMERU -->
<div class="modal fade" id="detailSemeru" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Gunung Semeru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/58/Mount_Semeru_in_East_Java%2C_Indonesia.jpg" class="img-fluid mb-3 rounded">
        <p><b>Lokasi:</b> Jawa Timur</p>
        <p><b>Ketinggian:</b> 3.676 meter</p>
        <p><b>Deskripsi:</b> Gunung Semeru merupakan gunung tertinggi di Pulau Jawa dan termasuk dalam Taman Nasional Bromo Tengger Semeru. Pendaki akan melewati danau Ranu Kumbolo yang indah sebelum mencapai puncak Mahameru.</p>
      </div>
    </div>
  </div>
</div>

<!-- MODAL BROMO -->
<div class="modal fade" id="detailBromo" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Gunung Bromo</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <img src="https://upload.wikimedia.org/wikipedia/commons/3/3e/Mount_Bromo_in_East_Java.jpg" class="img-fluid mb-3 rounded">
        <p><b>Lokasi:</b> Jawa Timur</p>
        <p><b>Ketinggian:</b> 2.329 meter</p>
        <p><b>Deskripsi:</b> Gunung Bromo terkenal dengan lautan pasirnya yang luas dan pemandangan matahari terbit yang menakjubkan dari Penanjakan. Cocok untuk wisatawan yang ingin menikmati keindahan alam tanpa pendakian berat.</p>
      </div>
    </div>
  </div>
</div>

<!-- MODAL RINJANI -->
<div class="modal fade" id="detailRinjani" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Gunung Rinjani</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body">
        <img src="https://upload.wikimedia.org/wikipedia/commons/3/32/Rinjani2010.jpg" class="img-fluid mb-3 rounded">
        <p><b>Lokasi:</b> Lombok, Nusa Tenggara Barat</p>
        <p><b>Ketinggian:</b> 3.726 meter</p>
        <p><b>Deskripsi:</b> Gunung Rinjani merupakan salah satu gunung terindah di Indonesia dengan danau Segara Anak di puncaknya. Pendakian membutuhkan persiapan matang, tetapi pemandangan luar biasa akan membayar semuanya.</p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
