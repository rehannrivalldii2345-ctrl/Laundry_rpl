<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<div class="container">
    <div style="background:#fff; padding:30px; border-radius:20px; margin-top:25px; box-shadow:0 10px 30px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;">
        
        <!-- NOTIFIKASI -->
        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "berhasil_tambah_pakaian"){
                echo "<div class='alert' style='background: #dcfce7; color: #166534; border-radius: 12px; border: none; padding: 15px; margin-bottom: 25px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);'>
                        <div style='display:flex; align-items:center;'>
                            <i class='glyphicon glyphicon-ok-circle' style='font-size:20px; margin-right:10px;'></i>
                            <span><b>Berhasil!</b> Pakaian sudah ditambahkan, silahkan cek di menu pelanggan.</span>
                        </div>
                      </div>";
            }
        }
        ?>

        <!-- HEADER & TOMBOL INPUT -->
        <div class="row" style="margin-bottom: 25px; display: flex; align-items: center;">
            <div class="col-md-6">
                <h3 style="font-weight: 800; color: #1e293b; margin: 0;">
                    <i class="glyphicon glyphicon-list-alt" style="color: #6366f1;"></i> Data Transaksi
                </h3>
            </div>
            <div class="col-md-6 text-right">
                <a href="transaksi_tambah.php" class="btn btn-primary" style="border-radius: 10px; font-weight: bold; background:#6366f1; border:none; padding: 10px 20px;">
                    <i class="glyphicon glyphicon-plus-sign"></i> Buat Transaksi Baru
                </a>
            </div>
        </div>

        <!-- FORM CARI -->
        <div style="margin-bottom: 25px; background: #f8fafc; padding: 15px; border-radius: 12px; border: 1px solid #f1f5f9;">
            <form method="get" action="" class="form-inline">
                <div class="input-group">
                    <span class="input-group-addon" style="background:#fff;"><i class="glyphicon glyphicon-search"></i></span>
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama pelanggan..." 
                           value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>" style="width: 300px; height: 40px; border-radius: 0 8px 8px 0;">
                </div>
                <button type="submit" class="btn btn-success" style="height: 40px; border-radius: 8px; padding: 0 20px; font-weight: bold;">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover" style="border: 2px solid #f1f5f9;">
                <thead style="background: #f8fafc; color: #64748b;">
                    <tr>
                        <th width="1%" class="text-center" style="padding: 15px; border: 1px solid #f1f5f9;">No</th>
                        <th width="10%" style="padding: 15px; border: 1px solid #f1f5f9;">ID</th>
                        <th style="padding: 15px; border: 1px solid #f1f5f9;">Tgl. Masuk/Selesai</th>
                        <th style="padding: 15px; border: 1px solid #f1f5f9;">Pelanggan</th>
                        <th style="padding: 15px; border: 1px solid #f1f5f9;">Total Harga</th>
                        <th style="padding: 15px; border: 1px solid #f1f5f9;">Berat</th>
                        <th style="padding: 15px; border: 1px solid #f1f5f9;">Status</th>
                        <th width="22%" class="text-center" style="padding: 15px; border: 1px solid #f1f5f9;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $cari = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
                $query = "SELECT transaksi.*, pelanggan.nama AS nama_pelanggan FROM transaksi JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id";
                if($cari != '') { $query .= " WHERE pelanggan.nama LIKE '%$cari%'"; }
                $query .= " ORDER BY transaksi_id DESC";
                
                $data = mysqli_query($koneksi, $query);
                $no = 1;
                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                <tr style="background: #fff;">
                    <td class="text-center" style="vertical-align: middle; border: 1px solid #f1f5f9;"><?php echo $no++; ?></td>
                    <td style="vertical-align: middle; border: 1px solid #f1f5f9;">
                        <span style="font-weight: 700; color: #6366f1;">#TRN-<?php echo $d['transaksi_id']; ?></span>
                    </td>
                    <td style="vertical-align: middle; border: 1px solid #f1f5f9;">
                        <div style="font-size: 13px;"><b>M:</b> <?php echo date('d/m/Y', strtotime($d['transaksi_tgl'])); ?></div>
                        <div style="font-size: 13px; color: #ef4444;"><b>S:</b> <?php echo date('d/m/Y', strtotime($d['transaksi_tgl_selesai'])); ?></div>
                    </td>
                    <td style="vertical-align: middle; border: 1px solid #f1f5f9; font-weight: 600;"><?php echo $d['nama_pelanggan']; ?></td>
                    <td style="vertical-align: middle; border: 1px solid #f1f5f9; font-weight: 800;">
                        Rp <?php echo number_format($d['transaksi_harga'], 0, ',', '.'); ?>
                    </td>
                    <td style="vertical-align: middle; border: 1px solid #f1f5f9;">
                        <span class="badge" style="background:#f1f5f9; color:#475569; border:1px solid #e2e8f0;"><?php echo $d['transaksi_berat']; ?> Kg</span>
                    </td>
                    <td class="text-center" style="vertical-align: middle; border: 1px solid #f1f5f9;">
                        <?php
                        if($d['transaksi_status']=="0"){ echo "<span class='label' style='background:#fef3c7; color:#92400e;'>PROSES</span>"; }
                  
                        else if($d['transaksi_status']=="2"){ echo "<span class='label' style='background:#dcfce7; color:#166534;'>LUNAS</span>"; }
                        ?>
                    </td>
                    <td class="text-center" style="vertical-align: middle; border: 1px solid #f1f5f9;">
                        <div class="btn-group">
                            <!-- Tombol Tambah Pakaian: Sembunyi jika Lunas -->
                            <?php if($d['transaksi_status'] != "2"){ ?>
                                <a href="transaksi_pakaian_tambah.php?id=<?= $d['transaksi_id']; ?>" class="btn btn-primary btn-sm" title="Tambah Pakaian" style="margin: 2px;">
                                    <i class="glyphicon glyphicon-plus"></i>
                                </a>
                                <a href="transaksi_bayar.php?id=<?= $d['transaksi_id']; ?>" class="btn btn-success btn-sm" title="Bayar" style="margin: 2px;">
                                    <i class="glyphicon glyphicon-usd"></i>
                                </a>
                            <?php } ?>

                            <a href="transaksi_edit.php?id=<?= $d['transaksi_id']; ?>" class="btn btn-info btn-sm" title="Edit" style="margin: 2px;"><i class="glyphicon glyphicon-pencil"></i></a>
                            <a href="transaksi_invoice.php?id=<?= $d['transaksi_id']; ?>" target="_blank" class="btn btn-warning btn-sm" title="Invoice" style="margin: 2px;"><i class="glyphicon glyphicon-print"></i></a>
                            <a href="transaksi_hapus.php?id=<?= $d['transaksi_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')" title="Hapus" style="margin: 2px;"><i class="glyphicon glyphicon-trash"></i></a>
                        </div>
                    </td>
                </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
