<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID tidak ditemukan";
    exit;
}

$id = intval($_GET['id']); // amankan input

// jalankan query hapus
mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id='$id'");

// kembali ke halaman daftar pelanggan
header("Location: pelanggan.php");
exit;
?>
