<?php include 'header.php'; ?>

<div class="container">
    <div class="row" style="margin-top: 50px;">
        <div class="col-md-6 col-md-offset-3">
            <!-- Panel/Card dengan Shadow agar lebih elegan -->
            <div class="panel panel-default" style="border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                
                <div class="panel-heading" style="background-color: #f8f9fa; border-radius: 10px 10px 0 0; padding: 20px;">
                    <h4 style="margin: 0; font-weight: bold; color: #333;">
                        <i class="glyphicon glyphicon-user" style="margin-right: 10px; color: #337ab7;"></i>
                        Tambah Pelanggan Baru
                    </h4>
                </div>

                <div class="panel-body" style="padding: 30px;">
                    <form method="post" action="pelanggan_aksi.php">

                        <div class="form-group">
                            <label style="color: #555;">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-font"></i></span>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan nama pelanggan..." required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label style="color: #555;">Nomor HP / WhatsApp</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-phone"></i></span>
                                <input type="number" class="form-control" name="hp" placeholder="Contoh: 08123456789" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label style="color: #555;">Alamat Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-addon"><i class="glyphicon glyphicon-map-marker"></i></span>
                                <textarea class="form-control" name="alamat" rows="3" placeholder="Masukkan alamat lengkap..." required></textarea>
                            </div>
                        </div>

                        <hr style="border-top: 1px solid #eee;">

                        <div class="form-group" style="margin-bottom: 0;">
                            <button type="submit" class="btn btn-primary" style="padding: 10px 25px; font-weight: bold;">
                                <i class="glyphicon glyphicon-save"></i> Simpan Data
                            </button>
                            <a href="pelanggan.php" class="btn btn-default" style="padding: 10px 20px;">
                                Kembali
                            </a>
                        </div>
                        
                    </form>
                </div>
            </div>
            <p class="text-center text-muted" style="margin-top: 20px;">
                <small>&copy; <?php echo date('Y'); ?> - Sistem Manajemen Pelanggan</small>
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
