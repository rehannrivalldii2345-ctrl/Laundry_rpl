<?php 
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}
include 'koneksi.php'; 
?>
<!DOCTYPE html>
<html>
<head>
    <title>PRINT OUT - FAMILY LAUNDRY</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 30px; color: #333; }
        .header-box { border-bottom: 3px double #333; padding-bottom: 10px; margin-bottom: 30px; }
        .brand-name { font-weight: 900; font-size: 32px; letter-spacing: 2px; color: #000; margin: 0; }
        .report-title { font-size: 14px; font-weight: bold; text-transform: uppercase; color: #666; margin-top: 5px; }
        
        .info-table { margin-bottom: 20px; font-size: 13px; }
        .info-table th { background: transparent !important; border: none !important; width: 150px; color: #777; }
        .info-table td { border: none !important; font-weight: bold; }

        .main-table thead th { 
            background-color: #f8f9fa !important; 
            color: #000 !important; 
            border-bottom: 2px solid #333 !important; 
            text-transform: uppercase;
            font-size: 12px;
            vertical-align: middle !important;
        }
        .main-table tbody td { font-size: 13px; vertical-align: middle !important; border-bottom: 1px solid #eee !important; }
        
        .total-row { background: #f8f9fa !important; font-size: 16px; }
        .status-badge { font-weight: bold; font-size: 11px; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
            .main-table thead th { -webkit-print-color-adjust: exact; background-color: #f8f9fa !important; }
        }
    </style>
</head>
<body>
    <div class="header-box text-center">
        <h1 class="brand-name"><i class="glyphicon glyphicon-flash"></i> FAMILY LAUNDRY</h1>
        <div class="report-title">Laporan Riwayat Transaksi Pelanggan</div>
        <p style="margin:0; font-size: 12px; color: #888;">Jl. Contoh Alamat No. 123, Kota Anda - Telp: 0812-3456-7890</p>
    </div>

    <?php 
    $dari = $_GET['dari'];
    $sampai = $_GET['sampai'];
    ?>

    <table class="table info-table">
        <tr>
            <th>PERIODE LAPORAN</th>
            <td>: <?php echo date('d M Y', strtotime($dari)); ?> s/d <?php echo date('d M Y', strtotime($sampai)); ?></td>
        </tr>
        <tr>
            <th>TANGGAL CETAK</th>
            <td>: <?php echo date('d F Y, H:i'); ?> WIB</td>
        </tr>
    </table>

    <table class="table table-bordered main-table">
        <thead>
            <tr>
                <th class="text-center" width="1%">No</th>
                <th class="text-center">No. Invoice</th>
                <th>Tgl. Masuk</th>
                <th>Nama Pelanggan</th>
                <th class="text-center">Berat</th>
                <th class="text-right">Total Harga</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $total = 0;
            $data = mysqli_query($koneksi,"SELECT transaksi.*, pelanggan.nama FROM transaksi JOIN pelanggan ON transaksi.transaksi_pelanggan=pelanggan.id WHERE transaksi_tgl BETWEEN '$dari' AND '$sampai' ORDER BY transaksi_id DESC");
            while($d = mysqli_fetch_array($data)){
                $total += $d['transaksi_harga'];
            ?>
            <tr>
                <td class="text-center"><?php echo $no++; ?></td>
                <td class="text-center"><b>#INV-<?php echo $d['transaksi_id']; ?></b></td>
                <td><?php echo date('d/m/Y', strtotime($d['transaksi_tgl'])); ?></td>
                <td><?php echo $d['nama']; ?></td>
                <td class="text-center"><?php echo $d['transaksi_berat']; ?> Kg</td>
                <td class="text-right">Rp <?php echo number_format($d['transaksi_harga'], 0, ',', '.'); ?></td>
                <td class="text-center">
                    <span class="status-badge">
                        <?php 
                        if($d['transaksi_status']=="0") echo "PROSES";
                        else if($d['transaksi_status']=="1") echo "DICUCI";
                        else echo "SELESAI";
                        ?>
                    </span>
                </td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="text-right" style="font-weight: bold; border-right: none;">TOTAL PENDAPATAN</td>
                <td colspan="2" class="text-left" style="font-weight: 900; color: #000; border-left: none;">: Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 50px;">
        <div class="row">
            <div class="col-xs-8"></div>
            <div class="col-xs-4 text-center">
                <p>Dicetak Oleh,</p>
                <br><br><br>
                <p><b>( <?php echo $_SESSION['username']; ?> )</b></p>
                <hr style="width: 150px; border-top: 1px solid #000; margin-top: 0;">
            </div>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>
</html>
