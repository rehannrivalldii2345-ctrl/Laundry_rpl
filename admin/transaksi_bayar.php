<?php
include 'koneksi.php';

// Proses konfirmasi pembayaran (harus di atas sebelum output HTML)
if(isset($_POST['konfirmasi'])){
    $id = $_POST['id'];
    $total = $_POST['total'];
    $bayar = $_POST['bayar'];
    $kembalian = $bayar - $total;

    if($bayar < $total){
        echo "<script>alert('Uang bayar kurang dari total tagihan!');window.history.back();</script>";
        exit;
    } else {
        mysqli_query($koneksi, "
            UPDATE transaksi 
            SET transaksi_bayar='$bayar', transaksi_kembalian='$kembalian', transaksi_status='2'
            WHERE transaksi_id='$id'
        ");
        // Redirect langsung ke halaman transaksi
        header("Location: transaksi.php?pesan=berhasil");
        exit;
    }
}
?>

<?php include 'header.php'; ?>

<div class="row">
    <div class="col-md-6 col-md-offset-3">
        <div class="panel panel-default" style="border-radius: 15px; border: none; box-shadow: 0 10px 15px rgba(0,0,0,0.1);">
            <div class="panel-heading" style="background: #fff; padding: 20px; border-radius: 15px 15px 0 0;">
                <h4 style="font-weight: bold;"><i class="glyphicon glyphicon-usd"></i> Konfirmasi Pembayaran</h4>
            </div>
            <div class="panel-body" style="padding: 30px;">
                <?php
                $id = $_GET['id'];
                $data = mysqli_query($koneksi, "SELECT transaksi.*, pelanggan.nama FROM transaksi JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id WHERE transaksi_id='$id'");
                $d = mysqli_fetch_array($data);
                ?>

                <form action="" method="post">
                    <input type="hidden" name="id" value="<?php echo $d['transaksi_id']; ?>">
                    
                    <div class="form-group">
                        <label>Pelanggan</label>
                        <input type="text" class="form-control" value="<?php echo $d['nama']; ?>" readonly>
                    </div>

                    <div class="form-group">
                        <label>Total Tagihan</label>
                        <input type="number" class="form-control" id="total" name="total" value="<?php echo $d['transaksi_harga']; ?>" readonly style="font-weight:bold; color:red;">
                    </div>

                    <div class="form-group">
                        <label>Uang Dibayar</label>
                        <input type="number" class="form-control" name="bayar" id="bayar" placeholder="0" required onkeyup="hitung()">
                    </div>

                    <div class="form-group">
                        <label>Kembalian</label>
                        <input type="text" class="form-control" id="kembali" readonly style="background:#f8fafc; font-weight:bold; color:#10b981;">
                    </div>

                    <button type="submit" name="konfirmasi" class="btn btn-primary btn-block" style="height:45px; font-weight:bold;">KONFIRMASI SEKARANG</button>
                    <a href="transaksi.php" class="btn btn-link btn-block">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function hitung(){
    var t = parseInt(document.getElementById('total').value) || 0;
    var b = parseInt(document.getElementById('bayar').value) || 0;
    var k = b - t;
    
    if(k < 0){
        document.getElementById('kembali').value = "Uang Kurang";
    } else {
        var formatRupiah = k.toLocaleString('id-ID');
        document.getElementById('kembali').value = "Rp. " + formatRupiah;
    }
}
</script>

<?php include 'footer.php'; ?>
