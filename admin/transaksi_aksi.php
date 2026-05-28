<?php
include 'koneksi.php';

// Menangkap data dari form
$pelanggan_nama = mysqli_real_escape_string($koneksi, $_POST['transaksi_pelanggan_nama']);
$tgl            = $_POST['transaksi_tgl'];
$berat          = (int)$_POST['transaksi_berat'];
$tgl_selesai    = $_POST['transaksi_tgl_selesai'];
$status         = $_POST['transaksi_status'];

// 1. CARI ID PELANGGAN (Berdasarkan kolom 'nama')
$cek_p   = mysqli_query($koneksi, "SELECT id FROM pelanggan WHERE nama='$pelanggan_nama'");
$data_p  = mysqli_fetch_assoc($cek_p);

if($data_p){
    $id_pelanggan = $data_p['id'];
} else {
    // Jika nama tidak ada, buat baru di tabel pelanggan
    mysqli_query($koneksi, "INSERT INTO pelanggan (nama) VALUES ('$pelanggan_nama')");
    $id_pelanggan = mysqli_insert_id($koneksi);
}

// 2. AMBIL HARGA PER KILO DARI TABEL HARGA
$harga_query = mysqli_query($koneksi, "SELECT harga_per_kilo FROM harga LIMIT 1");
$data_harga  = mysqli_fetch_assoc($harga_query);
$harga_per_kilo = (int)$data_harga['harga_per_kilo'];

// Hitung total harga otomatis
$total_harga = $berat * $harga_per_kilo;

// 3. SIMPAN KE TABEL TRANSAKSI
$query = "INSERT INTO transaksi (
    transaksi_pelanggan, 
    transaksi_tgl, 
    transaksi_tgl_selesai, 
    transaksi_berat, 
    transaksi_harga, 
    transaksi_status
) VALUES (
    '$id_pelanggan', 
    '$tgl', 
    '$tgl_selesai', 
    '$berat', 
    '$total_harga', 
    '$status'
)";

if(mysqli_query($koneksi, $query)){
    $id_terakhir = mysqli_insert_id($koneksi);

    // 4. SIMPAN KE TABEL PAKAIAN
    $jenis  = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];

    for($i=0; $i < count($jenis); $i++){
        if(!empty($jenis[$i])){
            $j   = mysqli_real_escape_string($koneksi, $jenis[$i]);
            $jml = (int)$jumlah[$i];
            
            mysqli_query($koneksi, "INSERT INTO pakaian (pakaian_transaksi, pakaian_jenis, pakaian_jumlah) 
                                    VALUES ('$id_terakhir', '$j', '$jml')");
        }
    }
    header("location:transaksi.php");
} else {
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>
