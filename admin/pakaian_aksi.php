include 'koneksi.php';

mysqli_query($koneksi,"
INSERT INTO pakaian 
(pakaian_transaksi,pakaian_jenis,pakaian_jumlah)
VALUES (
'$_POST[transaksi]',
'$_POST[jenis]',
'$_POST[jumlah]'
)
");

header("location:transaksi_invoice.php?id=$_POST[transaksi]");