<?php
include 'header.php';
include 'koneksi.php';

// 1. Ambil data awal berdasarkan ID di URL
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE transaksi_id='$id'");
$d = mysqli_fetch_assoc($data);

// 2. Proses Update (Jika tombol Update diklik)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_update   = $_GET['id']; 
    $pelanggan   = $_POST['pelanggan_id'];
    $tgl_masuk   = $_POST['tanggal_masuk'];
    $tgl_selesai = $_POST['tanggal_selesai'];
    $berat       = $_POST['berat'];
    $status      = $_POST['transaksi_status'];

    // Ambil harga per kilo dari tabel harga
    $harga_query = mysqli_query($koneksi, "SELECT harga_per_kilo FROM harga LIMIT 1");
    $data_harga  = mysqli_fetch_assoc($harga_query);
    $harga_per_kilo = (int)$data_harga['harga_per_kilo'];

    // Hitung total harga otomatis
    $total_harga = $berat * $harga_per_kilo;

    $query = "UPDATE transaksi SET 
        transaksi_tgl='$tgl_masuk',
        transaksi_pelanggan='$pelanggan',
        transaksi_harga='$total_harga',
        transaksi_berat='$berat',
        transaksi_tgl_selesai='$tgl_selesai',
        transaksi_status='$status'
        WHERE transaksi_id='$id_update'";

    if (mysqli_query($koneksi, $query)) {
        echo "<script>window.location='transaksi.php';</script>";
        exit;
    }
}
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Edit Transaksi</h4>
        </div>
        <div class="panel-body">
            <form method="post" action="">
                <div class="form-group">
                    <label>Pelanggan</label>
                    <select name="pelanggan_id" class="form-control" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php
                        $pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                        while ($p = mysqli_fetch_assoc($pelanggan)) {
                            $selected = ($p['id'] == $d['transaksi_pelanggan']) ? "selected" : "";
                            echo "<option value='".$p['id']."' $selected>".$p['nama']."</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?php echo $d['transaksi_tgl']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" value="<?php echo $d['transaksi_tgl_selesai']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Berat (Kg)</label>
                    <input type="number" name="berat" class="form-control" value="<?php echo $d['transaksi_berat']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="transaksi_status" class="form-control" required>
                        <option value="0" <?php if($d['transaksi_status']=="0"){echo "selected";} ?>>PROSES</option>
                        <option value="1" <?php if($d['transaksi_status']=="1"){echo "selected";} ?>>DI CUCI</option>
                        <option value="2" <?php if($d['transaksi_status']=="2"){echo "selected";} ?>>SELESAI</option>
                    </select>
                </div>

                <br>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="transaksi.php" class="btn btn-default">Kembali</a>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
