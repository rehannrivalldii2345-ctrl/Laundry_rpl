<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();


if($_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit;
}

include 'koneksi.php';

$id = $_GET['id'];

$sql = "
    SELECT transaksi.*, pelanggan.* 
    FROM transaksi 
    JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id 
    WHERE transaksi.transaksi_id = '$id'
";
$transaksi = mysqli_query($koneksi, $sql);

if(mysqli_num_rows($transaksi) == 0){
    echo "<div class='alert alert-danger'>Data transaksi tidak ditemukan.</div>";
    exit;
}

$t = mysqli_fetch_array($transaksi);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoice #<?php echo $id; ?> - Family Laundry</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; color: #334155; }
        .invoice-card {
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            margin-top: 40px;
            margin-bottom: 40px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .invoice-header {
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .brand-name {
            font-weight: 800;
            color: #4338ca; /* Indigo Modern */
            letter-spacing: -1px;
            margin: 0;
        }
        .invoice-title {
            text-transform: uppercase;
            letter-spacing: 3px;
            color: #94a3b8;
            font-weight: 700;
            font-size: 14px;
        }
        .table-info th {
            background: #f8fafc;
            color: #64748b;
            text-transform: uppercase;
            font-size: 11px;
            width: 35%;
        }
        .table-pakaian thead {
            background: #4338ca;
            color: #fff;
        }
        .label-status {
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 700;
        }
        .total-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
        }
        @media print {
            .btn-print, .btn-back { display: none; }
            body { background: #fff; }
            .invoice-card { box-shadow: none; border: none; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            
            <div style="margin-top: 20px;">
                <a href="transaksi.php" class="btn btn-default btn-back"><i class="glyphicon glyphicon-arrow-left"></i> Kembali</a>
                <a href="transaksi_invoice_cetak.php?id=<?php echo $id; ?>" target="_blank" class="btn btn-primary pull-right btn-print">
                    <i class="glyphicon glyphicon-print"></i> CETAK INVOICE
                </a>
            </div>

            <div class="invoice-card">
                <div class="invoice-header">
                    <div class="row">
                        <div class="col-xs-6">
                            <h2 class="brand-name">FAMILY LAUNDRY</h2>
                            <p class="text-muted">Salam Bersih, Salam Wangi</p>
                        </div>
                        <div class="col-xs-6 text-right">
                            <span class="invoice-title">Invoice</span>
                            <h3 style="margin-top: 5px; font-weight: 700;">#INV-<?php echo $t['transaksi_id']; ?></h3>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered table-info">
                            <tr>
                                <th>Tanggal Laundry</th>
                                <td><b><?php echo date('d M Y', strtotime($t['transaksi_tgl'])); ?></b></td>
                            </tr>
                            <tr>
                                <th>Informasi Pelanggan</th>
                                <td>
                                    <strong><?php echo $t['nama']; ?></strong><br>
                                    <small><?php echo $t['hp']; ?></small><br>
                                    <small><?php echo $t['alamat']; ?></small>
                                </td>
                            </tr>
                            <tr>
                                <th>Berat Cucian</th>
                                <td><?php echo $t['transaksi_berat']; ?> Kg</td>
                            </tr>
                            <tr>
                                <th>Estimasi Selesai</th>
                                <td><?php echo date('d M Y', strtotime($t['transaksi_tgl_selesai'])); ?></td>
                            </tr>
                            <tr>
                                <th>Status Transaksi</th>
                                <td>
                                    <?php
                                    if($t['transaksi_status']=="0"){
                                        echo "<span class='label label-warning label-status'>DALAM PROSES</span>";
                                    }elseif($t['transaksi_status']=="1"){
                                        echo "<span class='label label-info label-status'>SEDANG DICUCI</span>";
                                    }else{
                                        echo "<span class='label label-success label-status'>SUDAH SELESAI</span>";
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div style="margin-top: 30px;">
                    <h4 style="font-weight: 700; margin-bottom: 15px;"><i class="glyphicon glyphicon-list"></i> Detail Cucian</h4>
                    <table class="table table-bordered table-striped table-pakaian">
                        <thead>
                            <tr>
                                <th>Jenis Pakaian</th>
                                <th class="text-center">Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $total_jumlah = 0;
                            $pakaian = mysqli_query($koneksi, "SELECT * FROM pakaian WHERE pakaian_transaksi='$id'");
                            if(mysqli_num_rows($pakaian) > 0){
                                while($p = mysqli_fetch_array($pakaian)){
                                    $total_jumlah += $p['pakaian_jumlah'];
                                    echo "<tr>
                                            <td>{$p['pakaian_jenis']}</td>
                                            <td class='text-center'>{$p['pakaian_jumlah']} pcs</td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='2' class='text-center'>Tidak ada rincian pakaian</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

              <!-- BAGIAN TOTAL YANG SUDAH DISATUKAN SEPENUHNYA -->
<div class="total-section">
    <div class="row">
        <div class="col-xs-6">
            <p style="margin: 0; color: #64748b;">Total Barang:</p>
            <h4 style="margin: 0 0 10px 0; font-weight: 700;"><?php echo $total_jumlah; ?> Pcs</h4>
        </div>
        <div class="col-xs-6 text-right">
            <?php 
            // Ambil langsung dari database hasil konfirmasi pembayaran
            $total_tagihan = $t['transaksi_harga'];
            $nominal_bayar = $t['transaksi_bayar'];      // hasil dari transaksi_bayar.php
            $kembalian     = $t['transaksi_kembalian'];  // hasil dari transaksi_bayar.php
            ?>
            <p style="margin: 0; color: #64748b;">Total Tagihan:</p>
            <h3 style="margin: 0 0 5px 0; font-weight: 800; color: #4338ca;">
                Rp <?php echo number_format($total_tagihan); ?>
            </h3>
            
            <p style="margin: 0; color: #64748b;">Uang Bayar:</p>
            <h4 style="margin: 0 0 5px 0; font-weight: 700; color: #334155;">
                Rp <?php echo number_format($nominal_bayar); ?>
            </h4>
            
            <p style="margin: 0; color: #64748b;">Uang Kembali:</p>
            <h4 style="margin: 0; font-weight: 700; color: #16a34a;">
                Rp <?php echo number_format($kembalian); ?>
            </h4>
        </div>
    </div>
</div>
