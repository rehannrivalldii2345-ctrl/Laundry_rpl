<?php 
include 'header.php'; 
include 'koneksi.php'; 

// 1. Ambil data pelanggan berdasarkan ID dari URL untuk tampil di form
$id_url = isset($_GET['id']) ? mysqli_real_escape_string($koneksi, $_GET['id']) : '';
$query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id='$id_url'");
$d = mysqli_fetch_array($query);

if (!$d) {
    echo "<div class='alert alert-danger'>Data tidak ditemukan!</div>";
    include 'footer.php';
    exit;
}

// 2. Proses Update (Dijalankan saat tombol Update diklik)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id    = $_POST['id']; 
    $nama  = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $hp    = mysqli_real_escape_string($koneksi, $_POST['hp']);
    $alm   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $jns   = mysqli_real_escape_string($koneksi, $_POST['jenis_pakaian']);
    $total = mysqli_real_escape_string($koneksi, $_POST['total_jumlah']);

    // Jalankan Query Update
    $update = mysqli_query($koneksi, "UPDATE pelanggan SET 
              nama='$nama', 
              hp='$hp', 
              alamat='$alm', 
              jenis_pakaian='$jns', 
              total_jumlah='$total' 
              WHERE id='$id'");

    if ($update) {
        // Jika berhasil, langsung pindah halaman
        echo "<script>alert('Data berhasil diupdate!'); window.location='pelanggan.php';</script>";
        exit;
    } else {
        // Jika gagal, tampilkan pesan error dari database
        echo "<div class='alert alert-danger'>Gagal Update: " . mysqli_error($koneksi) . "</div>";
    }
}
?>

<!-- 3. TAMPILAN FORM -->
<h3><i class="glyphicon glyphicon-edit"></i> Edit Pelanggan</h3>
<hr>

<form method="post" action="">
    <!-- Pastikan ID ini benar-benar terisi -->
    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">

    <div class="form-group">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>" required>
    </div>

    <div class="form-group">
        <label>No. HP</label>
        <input type="text" name="hp" class="form-control" value="<?php echo $d['hp']; ?>" required>
    </div>

    <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3" required><?php echo $d['alamat']; ?></textarea>
    </div>

    <div class="form-group">
        <label>Jenis Pakaian</label>
        <input type="text" name="jenis_pakaian" class="form-control" value="<?php echo $d['jenis_pakaian']; ?>">
    </div>

    <div class="form-group">
        <label>Total Jumlah Pakaian</label>
        <input type="number" name="total_jumlah" class="form-control" value="<?php echo $d['total_jumlah']; ?>">
    </div>

    <br>
    <button type="submit" class="btn btn-primary">Update Data</button>
    <a href="pelanggan.php" class="btn btn-default">Kembali</a>
</form>

<?php include 'footer.php'; ?>
