<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");

$id = $_GET['id'] ?? null;

$wisataList = [
  1 => ["nama" => "Gunung Bromo", "lokasi" => "Jawa Timur", "harga" => "250.000", "gambar" => "img/bromo.jpg", "deskripsi" => "Nikmati keindahan sunrise dari puncak Bromo dan pesona lautan pasir yang menakjubkan."],
  2 => ["nama" => "Gunung Rinjani", "lokasi" => "Lombok, NTB", "harga" => "400.000", "gambar" => "img/rinjani.jpg", "deskripsi" => "Gunung tertinggi kedua di Indonesia, favorit pendaki karena pemandangan Segara Anak yang memesona."],
  3 => ["nama" => "Gunung Merapi", "lokasi" => "Yogyakarta", "harga" => "200.000", "gambar" => "img/merapi.jpg", "deskripsi" => "Gunung aktif yang menawarkan sensasi petualangan ekstrem dan panorama alam luar biasa."]
];

$data = $wisataList[$id] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Wisata - Mountain Trekker</title>
<style>
body {font-family: Poppins, sans-serif; background: #f5f5f5; text-align: center;}
nav {background: #1a3c64; padding: 10px;}
nav a {color: white; margin: 0 15px; text-decoration: none;}
.card {background: white; width: 60%; margin: 40px auto; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.2); padding: 20px;}
.card img {width: 100%; border-radius: 10px;}
h2 {color: #1a3c64;}
.btn {display: inline-block; margin-top: 10px; background: #0077ff; color: white; padding: 8px 12px; border-radius: 5px; text-decoration: none;}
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

<?php if ($data): ?>
<div class="card">
  <img src="<?= $data['gambar'] ?>" alt="<?= $data['nama'] ?>">
  <h2><?= $data['nama'] ?></h2>
  <p><b>Lokasi:</b> <?= $data['lokasi'] ?></p>
  <p><b>Harga Tiket:</b> Rp <?= $data['harga'] ?></p>
  <p><?= $data['deskripsi'] ?></p>
  <a href="tiket.php?id=<?= $id ?>" class="btn">Pesan Tiket</a>
</div>
<?php else: ?>
  <h2>Data tidak ditemukan.</h2>
<?php endif; ?>

</body>
</html>
