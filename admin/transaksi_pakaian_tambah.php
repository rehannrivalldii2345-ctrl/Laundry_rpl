<?php 
include 'header.php'; 
include 'koneksi.php';

// Ambil ID Transaksi dari URL
$id_transaksi = $_GET['id']; 

// Ambil Nama Pelanggan buat info di atas biar nggak ketuker
$data = mysqli_query($koneksi, "SELECT transaksi.*, pelanggan.nama FROM transaksi JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id WHERE transaksi_id='$id_transaksi'");
$t = mysqli_fetch_assoc($data);
?>

<div class="container">
    <div class="row" style="margin-top: 50px;">
        <div class="col-md-6 col-md-offset-3">
            <div style="background:#fff; padding:40px; border-radius:25px; box-shadow:0 15px 35px rgba(0,0,0,0.1); border: 1px solid #eef2f7;">
                
                <div style="text-align: center; margin-bottom: 30px;">
                    <h3 style="font-weight: 800; color: #1e293b; margin: 0; letter-spacing: -1px;">
                        <i class="glyphicon glyphicon-plus-sign" style="color: #6366f1;"></i> tambahkn pakain baru
                    </h3>
                    <p style="margin-top: 10px; color: #64748b;">
                        Pelanggan: <b class="text-primary"><?= $t['nama']; ?></b> | ID: <b>#TRN-<?= $id_transaksi; ?></b>
                    </p>
                    <hr style="border-top: 2px solid #f1f5f9;">
                </div>

                <form method="post" action="transaksi_pakaian_aksi.php">
                    
                    <!-- Hidden ID agar masuk ke transaksi yang benar -->
                    <input type="hidden" name="transaksi_id" value="<?= $id_transaksi; ?>">

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label style="color: #475569; font-weight: 700; margin-bottom: 10px; display: block;">Jenis Pakaian</label>
                        <div class="input-group">
                            <span class="input-group-addon" style="background: #f8fafc; border-radius: 12px 0 0 12px;"><i class="glyphicon glyphicon-tag"></i></span>
                            <input type="text" name="jenis" class="form-control" placeholder="Contoh: Kemeja / Kaos / Jeans" required style="height: 50px; border-radius: 0 12px 12px 0; border-left: none;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label style="color: #475569; font-weight: 700; margin-bottom: 10px; display: block;">Jumlah (Pcs)</label>
                        <div class="input-group">
                            <span class="input-group-addon" style="background: #f8fafc; border-radius: 12px 0 0 12px;"><i class="glyphicon glyphicon-edit"></i></span>
                            <input type="number" name="jumlah" class="form-control" placeholder="0" required style="height: 50px; border-left: none;">
                            <span class="input-group-addon" style="border-radius: 0 12px 12px 0;">Pcs</span>
                        </div>
                    </div>

                    <div style="margin-top: 40px;">
                        <button type="submit" class="btn btn-primary btn-block" style="height: 55px; font-weight: 800; border-radius: 15px; font-size: 16px; background: #6366f1; border: none; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);">
                            SIMPAN PAKAIAN
                        </button>
                        <a href="transaksi.php" class="btn btn-link btn-block" style="margin-top: 15px; color: #94a3b8; font-weight: 600;">
                            Batal & Kembali
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
