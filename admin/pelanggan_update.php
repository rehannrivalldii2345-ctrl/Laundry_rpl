<?php 
// 1. Tampilkan error jika ada (biar tidak blank putih)
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

// 2. Cek apakah data POST benar-benar masuk
if (isset($_POST['id'])) {
    $id           = $_POST['id'];
    $nama         = $_POST['nama'];
    $hp           = $_POST['hp'];
    $alamat       = $_POST['alamat'];
    $jenis        = $_POST['jenis_pakaian'];
    $total_jumlah = $_POST['total_jumlah'];

    // 3. Jalankan Query Update
    $query = "UPDATE pelanggan SET 
              nama='$nama', 
              hp='$hp', 
              alamat='$alamat', 
              jenis_pakaian='$jenis', 
              total_jumlah='$total_jumlah' 
              WHERE id='$id'";

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        // Berhasil: Langsung pindah halaman
        header("Location: pelanggan.php");
        exit();
    } else {
        // Gagal: Tampilkan pesan error SQL-nya
        die("Error Query: " . mysqli_error($koneksi));
    }
} else {
    die("Error: Data dari form tidak diterima.");
}
?>
