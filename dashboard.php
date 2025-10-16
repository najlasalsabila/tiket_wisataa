<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Mountain Trekker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        nav {
            background-color: #0b3d91;
        }
        .hero {
            background: url('merapi.jpg') no-repeat center center/cover;
            height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
            flex-direction: column;
        }
        .section {
            padding: 60px 0;
        }
        .promo {
            background-color: #f0f8ff;
        }
        .footer {
            background-color: #0b3d91;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .card img {
            height: 200px;
            object-fit: cover;
        }
        .feature-list li {
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-bold text-white" href="#">🏔️ Mountain Trekker</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Daftar Wisata</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Tiket Wisata</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Riwayat Tiket</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <h1 class="fw-bold">Selamat Datang, <?= htmlspecialchars($username); ?>!</h1>
    <p>Rasakan petualangan mendaki gunung terbaik di <b>Mountain Trekker</b> 🏕️</p>
    <a href="#" class="btn btn-light mt-3">Pesan Paket Sekarang</a>
</section>

<!-- SECTION: TENTANG PENDAKIAN -->
<section class="section text-center">
    <div class="container">
        <h2 class="fw-bold mb-4">Tentang Wisata Pendakian</h2>
        <p class="lead">
            Mountain Trekker adalah platform booking wisata pendakian gunung yang memudahkan kamu menemukan destinasi terbaik di Indonesia. 
            Temukan berbagai paket trekking seperti hiking, camping, dan sunrise trip dengan pemandu profesional dan fasilitas terbaik!
        </p>
    </div>
</section>
</section>

<!-- SECTION: PROMO -->
<section class="section promo text-center">
    <div class="container">
        <h2 class="fw-bold mb-3">Promo & Event</h2>
        <p class="lead">🎉 Diskon <b>20%</b> untuk Paket Gunung Semeru Musim Panas!</p>
        <a href="#" class="btn btn-primary mt-2">Lihat Semua Promo</a>
    </div>
</section>

<!-- SECTION: DESTINASI POPULER -->
<section class="section">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Destinasi Gunung Populer</h2>
        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="semeru.jpg" class="card-img-top" alt="Gunung Semeru">
                    <div class="card-body">
                        <h5 class="card-title">Gunung Semeru</h5>
                        <p class="card-text">Lokasi: Jawa Timur • Tingkat: Sulit</p>
                        <a href="#" class="btn btn-primary">Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="bromo.jpg" class="card-img-top" alt="Gunung Bromo">
                    <div class="card-body">
                        <h5 class="card-title">Gunung Bromo</h5>
                        <p class="card-text">Lokasi: Jawa Timur • Tingkat: Mudah</p>
                        <a href="#" class="btn btn-primary">Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <img src="rinjani.jpg" class="card-img-top" alt="Gunung Rinjani">
                    <div class="card-body">
                        <h5 class="card-title">Gunung Rinjani</h5>
                        <p class="card-text">Lokasi: Lombok • Tingkat: Menengah</p>
                        <a href="#" class="btn btn-primary">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>© 2025 Mountain Trekker | Semua Hak Dilindungi</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
