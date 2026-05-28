<?php 
include 'koneksi.php';

$id     = $_POST['transaksi_id'];
$jenis  = $_POST['jenis'];
$jumlah = $_POST['jumlah'];

// Simpan data pakaian
mysqli_query($koneksi, "INSERT INTO pakaian (pakaian_transaksi, pakaian_jenis, pakaian_jumlah) VALUES ('$id', '$jenis', '$jumlah')");

// Lari kembali ke Daftar Transaksi sambil bawa pesan
header("location:transaksi.php?pesan=berhasil_tambah_pakaian");
?>
