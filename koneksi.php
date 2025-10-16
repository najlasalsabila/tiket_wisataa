<?php
$koneksi = mysqli_connect("localhost", "root", "", "mountain_trekker");

if (!$koneksi) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
