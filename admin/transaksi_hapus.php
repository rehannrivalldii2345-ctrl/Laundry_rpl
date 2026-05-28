<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM transaksi WHERE transaksi_id='$id'");

header("Location: transaksi.php");
exit;
?>
