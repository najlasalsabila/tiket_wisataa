<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
$user = $_SESSION['user'];

$wisataList = [
  ["id" => 1, "nama" => "Gunung Bromo", "lokasi" => "Jawa Timur", "harga" => "250.000", "gambar" => "img/bromo.jpg", "deskripsi" => "Nikmati keindahan sunrise dari puncak Bromo dan pesona lautan pasir yang menakjubkan."],
  ["id" => 2, "nama" => "Gunung Rinjani", "lokasi" => "Lombok, NTB", "harga" => "400.000", "gambar" => "img/rinjani.jpg", "deskripsi" => "Gunung tertinggi kedua di Indonesia, favorit pendaki karena pemandangan Segara Anak yang memesona."],
  ["id" => 3, "nama" => "Gunung Merapi", "lokasi" => "Yogyakarta", "harga" => "200.000", "gambar" => "img/merapi.jpg", "deskripsi" => "Gunung aktif yang menawarkan sensasi petualangan ekstrem dan panorama alam luar biasa."]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Wisata - Mountain Trekker</title>
<style>
body {font-family: Poppins, sans-serif; background: #f5f5f5; text-align: center;}
nav {background: #1a3c64; padding: 10px;}
nav a {color: white; margin: 0 15px; text-decoration: none;}
.container {display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 20px;}
.card {background: white; border-radius: 10px; padding: 15px; width: 250px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);}
.card img {width: 100%; height: 150px; border-radius: 10px;}
button, a.btn {display: inline-block; margin-top: 10px; background: #0077ff; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none;}
</style>
</head>
<body>

<nav>
  <a href="dashboard.php">Home</a>
  <a href="wisata.php">Daftar Wisata</a>
  <a href="detail.php">Detail</a>
  <a href="tiket.php">Tiket Wisata</a>
  <a href="riwayat.php">Riwayat Tiket</a>
  <a href="logout.php">Logout</a>
</nav>

<h1>Daftar Wisata Gunung 🌋</h1>

<div class="container">
  <?php foreach ($wisataList as $item): ?>
    <div class="card">
      <img src="<?= $item['gambar'] ?>" alt="<?= $item['nama'] ?>">
      <h3><?= $item['nama'] ?></h3>
      <p><?= $item['lokasi'] ?></p>
      <p>Rp <?= $item['harga'] ?></p>
      <a href="detail.php?id=<?= $item['id'] ?>" class="btn">Detail</a>
    </div>
  <?php endforeach; ?>
</div>

</body>
</html>
