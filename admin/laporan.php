<?php 
include 'header.php'; 
include 'koneksi.php';
?>

<div class="container">
    <div class="row" style="margin-top: 30px; margin-bottom: 50px;">
        <div class="col-md-12">
            <!-- PANEL FILTER -->
            <div class="panel panel-default" style="border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05);">
                <div class="panel-heading" style="background: #fff; border-radius: 15px 15px 0 0; padding: 20px; border-bottom: 1px solid #f1f5f9;">
                    <h4 style="font-weight: 800; color: #1e293b; margin: 0; display: flex; align-items: center;">
                        <i class="glyphicon glyphicon-filter" style="color: #3b82f6; margin-right: 10px;"></i> Filter Periode Laporan
                    </h4>
                </div>
                <div class="panel-body" style="padding: 25px;">
                    <form action="" method="get">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="color: #64748b; font-weight: 600;">Dari Tanggal</label>
                                    <input type="date" name="tgl_dari" class="form-control" style="border-radius: 10px; height: 45px; border: 1px solid #cbd5e1;" required value="<?= isset($_GET['tgl_dari']) ? $_GET['tgl_dari'] : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label style="color: #64748b; font-weight: 600;">Sampai Tanggal</label>
                                    <input type="date" name="tgl_sampai" class="form-control" style="border-radius: 10px; height: 45px; border: 1px solid #cbd5e1;" required value="<?= isset($_GET['tgl_sampai']) ? $_GET['tgl_sampai'] : '' ?>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary btn-block" style="border-radius: 10px; height: 45px; font-weight: 800; background: #3b82f6; border: none;">
                                        <i class="glyphicon glyphicon-search"></i> TAMPILKAN DATA
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php
            if(isset($_GET['tgl_dari']) && isset($_GET['tgl_sampai'])){
                $dari   = mysqli_real_escape_string($koneksi, $_GET['tgl_dari']);
                $sampai = mysqli_real_escape_string($koneksi, $_GET['tgl_sampai']);

                // Ambil Data Terlebih Dahulu agar bisa dihitung
                $query = "SELECT transaksi.*, pelanggan.nama FROM transaksi 
                          INNER JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id
                          WHERE transaksi.transaksi_tgl BETWEEN '$dari' AND '$sampai'
                          ORDER BY transaksi.transaksi_id DESC";
                $data = mysqli_query($koneksi, $query);

                // Siapkan Variabel Penampung Perhitungan
                $total_omzet = 0;
                $total_berat = 0;
                $total_order = mysqli_num_rows($data);
                
                // Simpan hasil query ke array agar bisa di-loop dua kali (Widget & Tabel)
                $rows = [];
                while($row = mysqli_fetch_array($data)){
                    $rows[] = $row;
                    $total_omzet += $row['transaksi_harga'];
                    $total_berat += $row['transaksi_berat'];
                }
            ?>

            <!-- WIDGET RINGKASAN (SINKRON 100%) -->
            <div class="row" style="margin-bottom: 25px;">
                <div class="col-md-4">
                    <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(37, 99, 235, 0.2);">
                        <p style="margin: 0; opacity: 0.8; font-weight: 600;">Total Omzet</p>
                        <h2 style="margin: 5px 0 0 0; font-weight: 800;">Rp <?php echo number_format($total_omzet, 0, ',', '.'); ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: #fff; border: 1px solid #e2e8f0; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                        <p style="margin: 0; color: #64748b; font-weight: 600;">Total Cucian</p>
                        <h2 style="margin: 5px 0 0 0; font-weight: 800; color: #1e293b;"><?php echo $total_berat; ?> <small style="font-size: 15px;">Kg</small></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div style="background: #fff; border: 1px solid #e2e8f0; padding: 25px; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                        <p style="margin: 0; color: #64748b; font-weight: 600;">Jumlah Transaksi</p>
                        <h2 style="margin: 5px 0 0 0; font-weight: 800; color: #1e293b;"><?php echo $total_order; ?> <small style="font-size: 15px;">Order</small></h2>
                    </div>
                </div>
            </div>

            <!-- TABEL HASIL -->
            <div class="panel panel-default" style="border-radius: 15px; border: none; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden;">
                <div class="panel-heading" style="background: #f8fafc; padding: 20px; border-bottom: 1px solid #e2e8f0;">
                    <div class="row" style="display: flex; align-items: center;">
                        <div class="col-md-6">
                            <h4 style="margin: 0; color: #334155; font-weight: 700;">Data Transaksi Terlampir</h4>
                        </div>
                        <div class="col-md-6 text-right">
                            <button onclick="window.print()" class="btn btn-default" style="border-radius: 8px; font-weight: 600;">
                                <i class="glyphicon glyphicon-print"></i> Print
                            </button>
                        </div>
                    </div>
                </div>

                <div class="panel-body" style="padding: 0;">
                    <div class="table-responsive">
                        <table class="table table-hover" style="margin-bottom: 0;">
                            <thead>
                                <tr style="background: #f1f5f9; color: #475569;">
                                    <th class="text-center" style="padding: 15px; border: none;">No</th>
                                    <th style="padding: 15px; border: none;">Invoice</th>
                                    <th style="padding: 15px; border: none;">Tgl. Masuk</th>
                                    <th style="padding: 15px; border: none;">Pelanggan</th>
                                    <th class="text-center" style="padding: 15px; border: none;">Berat</th>
                                    <th style="padding: 15px; border: none;">Total Bayar</th>
                                    <th class="text-center" style="padding: 15px; border: none;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach($rows as $d){
                                ?>
                                <tr style="border-bottom: 1px solid #f1f5f9;">
                                    <td class="text-center" style="padding: 15px;"><?php echo $no++; ?></td>
                                    <td style="padding: 15px;"><b class="text-primary" style="text-transform: uppercase;">#INV-<?php echo $d['transaksi_id']; ?></b></td>
                                    <td style="padding: 15px; color: #64748b;"><?php echo date('d/m/Y', strtotime($d['transaksi_tgl'])); ?></td>
                                    <td style="padding: 15px; font-weight: 700; color: #1e293b;"><?php echo $d['nama']; ?></td>
                                    <td class="text-center" style="padding: 15px;"><?php echo $d['transaksi_berat']; ?> Kg</td>
                                    <td style="padding: 15px; font-weight: 800; color: #10b981;">Rp <?php echo number_format($d['transaksi_harga'], 0, ',', '.'); ?></td>
                                    <td class="text-center" style="padding: 15px;">
                                        <?php 
                                        if($d['transaksi_status']=="0") echo "<span class='label label-warning'>Proses</span>";
                                        elseif($d['transaksi_status']=="1") echo "<span class='label label-info'>Dicuci</span>";
                                        else echo "<span class='label label-success'>Selesai</span>";
                                        ?>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
