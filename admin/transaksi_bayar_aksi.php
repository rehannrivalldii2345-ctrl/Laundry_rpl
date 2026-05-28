<?php 
include 'koneksi.php';

// Tangkap data dari form bayar
$id       = $_POST['id'];
$total    = $_POST['total'];
$bayar    = $_POST['bayar'];
$kembalian = $bayar - $total;

// Validasi uang bayar
if($bayar < $total){
    echo "<script>alert('Uang bayar kurang dari total tagihan!');window.history.back();</script>";
    exit;
}

// Update data transaksi: simpan nominal bayar, kembalian, dan ubah status jadi LUNAS (2)
mysqli_query($koneksi, "
    UPDATE transaksi 
    SET transaksi_bayar='$bayar', transaksi_kembalian='$kembalian', transaksi_status='2'
    WHERE transaksi_id='$id'
");

// Langsung balik ke halaman transaksi dengan pesan sukses
header("Location: transaksi.php?pesan=berhasil_bayar");
exit;
?>
