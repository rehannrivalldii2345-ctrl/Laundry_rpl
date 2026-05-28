<?php 
include 'header.php'; 
include 'koneksi.php'; 
?>
<div class="container">
    <div class="row" style="margin-top: 30px; margin-bottom: 50px;">
        <div class="col-md-8 col-md-offset-2">
            <!-- Container Form Glassmorphism -->
            <div style="background: rgba(255, 255, 255, 0.85); backdrop-filter: blur(15px); padding:40px; border-radius:35px; box-shadow:0 20px 50px rgba(0,0,0,0.1); border: 1px solid rgba(255,255,255,0.5);">
                
                <div style="margin-bottom: 30px;">
                    <h3 style="font-weight: 800; color: #1e293b; margin: 0;">
                        <i class="glyphicon glyphicon-plus-sign" style="color: #6366f1;"></i> Tambah Transaksi Baru
                    </h3>
                    <p class="text-muted">Lengkapi formulir untuk mencatat orderan laundry pelanggan.</p>
                    <hr style="border-top: 2px solid #f1f5f9;">
                </div>

                <form method="post" action="transaksi_aksi.php">
                    <!-- NAMA PELANGGAN -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label style="color: #475569; font-weight: 600;">Nama Pelanggan</label>
                                <input type="text" name="transaksi_pelanggan_nama" class="form-control" list="data_pelanggan" placeholder="Cari nama atau ketik nama pelanggan baru..." required autocomplete="off" style="height: 45px; border-radius: 12px; border: 1px solid #cbd5e1;">
                                <datalist id="data_pelanggan">
                                    <?php
                                    $pelanggan = mysqli_query($koneksi,"SELECT nama FROM pelanggan ORDER BY nama ASC");
                                    while($row = mysqli_fetch_assoc($pelanggan)){
                                        echo "<option value='".$row['nama']."'>";
                                    }
                                    ?>
                                </datalist>
                            </div>
                        </div>
                    </div>

                    <!-- TANGGAL -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: #475569; font-weight: 600;">Tanggal Masuk</label>
                                <input type="date" name="transaksi_tgl" class="form-control" value="<?php echo date('Y-m-d'); ?>" required style="height: 45px; border-radius: 12px; border: 1px solid #cbd5e1;">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: #475569; font-weight: 600;">Estimasi Selesai</label>
                                <input type="date" name="transaksi_tgl_selesai" class="form-control" required style="height: 45px; border-radius: 12px; border: 1px solid #cbd5e1;">
                            </div>
                        </div>
                    </div>

                    <!-- BERAT & STATUS -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: #475569; font-weight: 600;">Berat (Kg)</label>
                                <div class="input-group">
                                    <input type="number" name="transaksi_berat" class="form-control" placeholder="0" required style="height: 45px; border-radius: 12px 0 0 12px; border: 1px solid #cbd5e1;">
                                    <span class="input-group-addon" style="border-radius: 0 12px 12px 0;">Kg</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label style="color: #475569; font-weight: 600;">Status Awal</label>
                                <select name="transaksi_status" class="form-control" required style="height: 45px; border-radius: 12px; border: 1px solid #cbd5e1; font-weight: 700; color: #6366f1;">
                                    <option value="" disabled selected hidden>--HAY GALIH GANTENG --</option>
                                    <option value="0">PROSES</option>
                                    <option value="2">SELESAI</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- AREA DAFTAR ITEM PAKAIAN -->
                    <div style="background: rgba(248, 250, 252, 0.5); padding: 25px; border-radius: 20px; margin-top: 20px; border: 1px dashed #6366f1;">
                        <h4 style="font-weight: 700; color: #334155; margin-bottom: 15px;">
                            <i class="glyphicon glyphicon-tags"></i> Rincian Pakaian
                        </h4>
                        <div id="pakaian">
                            <div class="row" style="margin-bottom: 10px;">
                                <div class="col-md-7">
                                    <input type="text" name="jenis[]" class="form-control" placeholder="Contoh: Kaos, Celana Jeans..." style="border-radius: 10px;">
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group">
                                        <input type="number" name="jumlah[]" class="form-control" placeholder="Jml" style="border-radius: 10px 0 0 10px;">
                                        <span class="input-group-addon" style="border-radius: 0 10px 10px 0;">Pcs</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-default btn-sm" onclick="tambah()" style="margin-top: 10px; color: #6366f1; border-color: #6366f1; font-weight: 600;">
                            <i class="glyphicon glyphicon-plus"></i> Tambah Item
                        </button>
                    </div>

                    <div style="margin-top: 40px; text-align: right;">
                        <button type="submit" class="btn btn-primary" style="padding: 12px 40px; background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); border: none; font-weight: 700; border-radius: 12px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);">
                            SIMPAN TRANSAKSI
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function tambah() {
        var html = `
        <div class="row" style="margin-bottom: 10px;">
            <div class="col-md-7"><input type="text" name="jenis[]" class="form-control" style="border-radius: 10px;"></div>
            <div class="col-md-5">
                <div class="input-group">
                    <input type="number" name="jumlah[]" class="form-control" style="border-radius: 10px 0 0 10px;">
                    <span class="input-group-addon" style="border-radius: 0 10px 10px 0;">Pcs</span>
                </div>
            </div>
        </div>`;
        document.getElementById("pakaian").insertAdjacentHTML('beforeend', html);
    }
</script>

<?php include 'footer.php'; ?>
