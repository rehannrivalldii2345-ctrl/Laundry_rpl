<?php
// Menerima data dari form sebelumnya
$berat = $_POST['berat'];
$harga_per_kilo = $_POST['harga_per_kilo'];

// Proses hitung otomatis
$total_bayar = $berat * $harga_per_kilo;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Hitung Laundry</title>
</head>
<body>
    <h2>Rincian Pembayaran</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <td>Harga Per Kilo</td>
            <td>Rp <?php echo number_format($harga_per_kilo, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <td>Berat Pesanan</td>
            <td><?php echo $berat; ?> Kg</td>
        </tr>
        <tr style="font-weight: bold; background-color: #f2f2f2;">
            <td>Total Bayar</td>
            <td>Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></td>
        </tr>
    </table>
    <br>
    <a href="harga.php">Kembali</a>
</body>
</html>