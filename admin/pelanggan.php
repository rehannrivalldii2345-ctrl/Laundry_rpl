<?php
include 'header.php';
include 'koneksi.php';
?>


<div class="container">
    <!-- Card Utama -->
    <div style="background:#fff; padding:40px; border-radius:40px; margin-top:30px; box-shadow: 0 20px 50px rgba(0,0,0,0.05); border: 1px solid rgba(226, 232, 240, 0.8);">
        
        <div class="row" style="margin-bottom: 30px; display: flex; align-items: center;">
            <div class="col-md-6">
                <h3 style="margin: 0; font-weight: 800; color: #1e293b; letter-spacing: -1px;">
                    <i class="glyphicon glyphicon-user" style="color: #6366f1; margin-right: 12px;"></i> Database Pelanggan
                </h3>
            </div>
            <div class="col-md-6 text-right">
                <a href="pelanggan_tambah.php" class="btn btn-primary" style="border-radius: 15px; padding: 12px 25px; background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); border: none; font-weight: 700;">
                    <i class="glyphicon glyphicon-plus"></i> Tambah pelanggan baru
                </a>
            </div>
        </div>

        <!-- Search Bar -->
        <div style="background: #f8fafc; border-radius: 20px; padding: 10px; margin-bottom: 35px; border: 1px solid #e2e8f0;">
            <form method="get" action="" class="form-inline" style="display: flex; gap: 10px;">
                <input type="text" name="cari" class="form-control" placeholder="Cari nama atau HP..." 
                       style="flex-grow: 1; height: 48px; border-radius: 15px; border: 1px solid #e2e8f0;"
                       value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>">
                <button type="submit" class="btn btn-dark" style="background: #1e293b; color: white; border-radius: 15px; width: 100px; font-weight: 700;">Cari</button>
            </form>
        </div>

        <div class="table-responsive">
            <!-- Menambahkan Garis (Bordered Table) -->
            <table class="table table-bordered" style="border: 2px solid #e2e8f0; border-radius: 15px; overflow: hidden;">
                <thead>
                    <tr style="background: #f1f5f9; color: #475569; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                        <th width="1%" class="text-center" style="border: 2px solid #e2e8f0; padding: 15px;">No</th>
                        <th width="8%" class="text-center" style="border: 2px solid #e2e8f0; padding: 15px;">ID</th>
                        <th style="border: 2px solid #e2e8f0; padding: 15px;">Nama Pelanggan</th>
                        <th style="border: 2px solid #e2e8f0; padding: 15px;">WhatsApp / HP</th>
                        <th width="20%" style="border: 2px solid #e2e8f0; padding: 15px;">Alamat Lengkap</th>
                        <th style="border: 2px solid #e2e8f0; padding: 15px;">Item Terakhir</th> 
                        <th width="10%" class="text-center" style="border: 2px solid #e2e8f0; padding: 15px;">Total</th>
                        <th width="12%" class="text-center" style="border: 2px solid #e2e8f0; padding: 15px;">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (isset($_GET['cari']) && $_GET['cari'] != "") {
                        $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
                        $data = mysqli_query($koneksi,"SELECT * FROM pelanggan WHERE nama LIKE '%$cari%' OR hp LIKE '%$cari%' OR alamat LIKE '%$cari%' ORDER BY id DESC");
                    } else {
                        $data = mysqli_query($koneksi,"SELECT * FROM pelanggan ORDER BY id DESC");
                    }

                    while ($d = mysqli_fetch_assoc($data)) {
                        $pakaian = mysqli_query($koneksi,"SELECT GROUP_CONCAT(DISTINCT pakaian.pakaian_jenis SEPARATOR ', ') AS jenis, SUM(pakaian.pakaian_jumlah) AS total FROM transaksi LEFT JOIN pakaian ON transaksi.transaksi_id = pakaian.pakaian_transaksi WHERE transaksi.transaksi_pelanggan = '$d[id]'");
                        $p = mysqli_fetch_assoc($pakaian);
                    ?>
                    <!-- Menggunakan Background Selang Seling agar tidak pajet -->
                    <tr style="background: <?= ($no % 2 == 0) ? '#ffffff' : '#fcfdfe'; ?>;">
                        <td class="text-center" style="vertical-align: middle; border: 1px solid #e2e8f0; font-weight: 700; color: #94a3b8;"><?= $no++; ?></td>
                        <td class="text-center" style="vertical-align: middle; border: 1px solid #e2e8f0;">
                            <span class="label label-info" style="border-radius: 5px; font-weight: 800;">ID-<?= $d['id']; ?></span>
                        </td>
                        <td style="vertical-align: middle; border: 1px solid #e2e8f0; font-weight: 800; color: #1e293b;"><?= $d['nama']; ?></td>
                        <td style="vertical-align: middle; border: 1px solid #e2e8f0;">
                            <a href="https://wa.me<?= $d['hp']; ?>" target="_blank" style="color: #10b981; font-weight: 700; text-decoration: none;">
                                <i class="glyphicon glyphicon-phone"></i> <?= $d['hp']; ?>
                            </a>
                        </td>
                        <td style="vertical-align: middle; border: 1px solid #e2e8f0; font-size: 13px; color: #64748b;"><?= $d['alamat']; ?></td>
                        <td style="vertical-align: middle; border: 1px solid #e2e8f0;">
                            <small class="text-primary" style="font-weight: 600;"><?= $p['jenis'] ? $p['jenis'] : '-'; ?></small>
                        </td>
                        <td class="text-center" style="vertical-align: middle; border: 1px solid #e2e8f0;">
                            <b style="color: #6366f1;"><?= $p['total'] ? $p['total'].' pcs' : '0'; ?></b>
                        </td>
                        <td class="text-center" style="vertical-align: middle; border: 1px solid #e2e8f0;">
                            <div class="btn-group">
                                <a href="pelanggan_edit.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-default" style="border-radius: 5px; color: #6366f1;"><i class="glyphicon glyphicon-edit"></i></a>
                                <a href="pelanggan_hapus.php?id=<?= $d['id']; ?>" class="btn btn-sm btn-default" style="border-radius: 5px; color: #ef4444;" onclick="return confirm('Hapus data pelanggan?')"><i class="glyphicon glyphicon-trash"></i></a>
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
