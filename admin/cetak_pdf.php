<?php 
session_start(); // Memulai sesi PHP untuk mengakses data session
if ($_SESSION['status'] != "login") { // Mengecek apakah user sudah login
    header("location:../index.php?pesan=belum_login"); // Jika belum login, redirect ke halaman login dengan pesan
    exit; // Menghentikan eksekusi script agar tidak lanjut
}
include 'koneksi.php';  // Menghubungkan file ini dengan database melalui koneksi.php

// FUNGSI HEADER BIAR JADI FILE (Trik Cepat tanpa library berat)
header("Content-type: application/vnd.ms-word"); // Mengatur tipe file agar hasil bisa dibuka sebagai file Word
header("Content-Disposition: attachment; filename=Laporan_Laundry.doc"); // Mengatur nama file hasil download
?>

<center>
    <h2>FAMILY LAUNDRY</h2> <!-- Judul utama laporan -->
    <h4>LAPORAN TRANSAKSI</h4> <!-- Subjudul laporan -->
</center>

<table border="1" style="width: 100%; border-collapse: collapse;"> <!-- Membuat tabel dengan border -->
    <thead>
        <tr> <!-- Baris header tabel -->
            <th>No</th> <!-- Kolom nomor urut -->
            <th>Invoice</th> <!-- Kolom nomor invoice -->
            <th>Tanggal</th> <!-- Kolom tanggal transaksi -->
            <th>Pelanggan</th> <!-- Kolom nama pelanggan -->
            <th>Berat (Kg)</th> <!-- Kolom berat cucian -->
            <th>Total Bayar</th> <!-- Kolom total harga -->
            <th>Status</th> <!-- Kolom status transaksi -->
        </tr>
    </thead>
    <tbody>
        <?php 
        $dari = $_GET['dari']; // Mengambil tanggal awal dari parameter URL
        $sampai = $_GET['sampai']; // Mengambil tanggal akhir dari parameter URL
        $no = 1; // Inisialisasi nomor urut tabel
        $total = 0; // Inisialisasi total pendapatan
        // Query untuk mengambil data transaksi beserta nama pelanggan sesuai rentang tanggal
        $data = mysqli_query($koneksi,"SELECT transaksi.*, pelanggan.nama FROM transaksi JOIN pelanggan ON transaksi.transaksi_pelanggan=pelanggan.id WHERE transaksi_tgl BETWEEN '$dari' AND '$sampai' ORDER BY transaksi_id DESC");
        while($d = mysqli_fetch_array($data)){ // Looping data hasil query
            $total += $d['transaksi_harga']; // Menjumlahkan total harga setiap transaksi
        ?>
        <tr> <!-- Baris data transaksi -->
            <td align="center"><?php echo $no++; ?></td> <!-- Menampilkan nomor urut -->
            <td>#INV-<?php echo $d['transaksi_id']; ?></td> <!-- Menampilkan nomor invoice -->
            <td><?php echo $d['transaksi_tgl']; ?></td> <!-- Menampilkan tanggal transaksi -->
            <td><?php echo $d['nama']; ?></td> <!-- Menampilkan nama pelanggan -->
            <td align="center"><?php echo $d['transaksi_berat']; ?></td> <!-- Menampilkan berat cucian -->
            <td>Rp <?php echo number_format($d['transaksi_harga']); ?></td> <!-- Menampilkan total harga dengan format rupiah -->
            <td>
                <?php 
                // Menampilkan status transaksi berdasarkan nilai status
                echo ($d['transaksi_status']=="0") ? "PROSES" : 
                     (($d['transaksi_status']=="1") ? "DICUCI" : "SELESAI"); 
                ?>
            </td>
        </tr>
        <?php } ?>
    </tbody>
    <tr> <!-- Baris total pendapatan -->
        <td colspan="5" align="right"><b>TOTAL PENDAPATAN :</b></td> <!-- Label total pendapatan -->
        <td colspan="2"><b>Rp <?php echo number_format($total); ?></b></td> <!-- Menampilkan jumlah total pendapatan -->
    </tr>
</table>
