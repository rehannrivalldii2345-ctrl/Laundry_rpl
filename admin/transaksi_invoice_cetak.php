<?php
session_start();
if($_SESSION['status'] != "login"){
    header("location:../index.php?pesan=belum_login");
    exit;
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CETAK INVOICE - FAMILY LAUNDRY</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; margin: 0; padding: 20px; font-size: 13px; background-color: #f4f4f4; }
        .invoice-container { max-width: 800px; margin: auto; padding: 40px; background: #fff; border: 1px solid #ddd; }
        
        .sub-header { width: 100%; margin-bottom: 20px; font-size: 14px; }
        .sub-header td { color: #666; font-style: italic; }
        .invoice-id { font-size: 24px; font-weight: bold; text-align: right; color: #000; }
        
        .main-info-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .main-info-table td { padding: 12px 15px; border: 1px solid #cbd5e1; vertical-align: middle; }
        .main-info-table td.label-cell { width: 25%; background-color: #f8fafc; font-weight: bold; color: #475569; text-transform: uppercase; font-size: 11px; }
        .main-info-table td.value-cell { width: 75%; font-size: 13px; color: #1e293b; }
        
        .badge-status { display: inline-block; background-color: #22c55e; color: white; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 11px; text-transform: uppercase; }
        .badge-status.belum { background-color: #f59e0b; }

        .section-title { font-size: 16px; font-weight: bold; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
        
        .item-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .item-table th { background: #4f46e5; color: white; font-weight: 600; padding: 12px; text-align: center; font-size: 13px; }
        .item-table td { padding: 12px; border-bottom: 1px solid #e2e8f0; border-left: 1px solid #e2e8f0; border-right: 1px solid #e2e8f0; text-align: center; }
        .item-table tr:nth-child(even) { background-color: #f8fafc; }
        
        .summary-container { width: 100%; margin-top: 20px; display: flex; justify-content: space-between; align-items: flex-start; }
        .summary-left { width: 40%; color: #64748b; font-size: 13px; }
        .summary-left .count-val { font-size: 16px; font-weight: bold; color: #1e293b; margin-top: 5px; }
        .summary-right { width: 50%; text-align: right; }
        .summary-right table { width: 100%; border-collapse: collapse; }
        .summary-right td { padding: 4px 0; font-size: 13px; color: #475569; }
        .summary-right .tagihan-row td { font-size: 22px; font-weight: bold; color: #4f46e5; padding: 8px 0; }
        .summary-right .highlight-text { font-weight: 600; color: #1e293b; }
    </style>
</head>
<body>

<?php 
$id = mysqli_real_escape_string($koneksi, $_GET['id']);
$sql = "SELECT transaksi.*, pelanggan.* FROM transaksi 
        JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id 
        WHERE transaksi.transaksi_id = '$id'";
$data = mysqli_query($koneksi, $sql);

if($t = mysqli_fetch_array($data)){
    $uang_bayar = isset($t['transaksi_bayar']) ? $t['transaksi_bayar'] : 0; 
    $total_tagihan = $t['transaksi_harga'];
    $kembalian = $uang_bayar - $total_tagihan;
?>

<div class="invoice-container">
    <table class="sub-header">
        <tr>
            <td>Salam Bersih, Salam Wangi</td>
            <td class="invoice-id">#INV-<?php echo $t['transaksi_id']; ?></td>
        </tr>
    </table>

    <table class="main-info-table">
        <tr>
            <td class="label-cell">Tanggal Laundry</td>
            <td class="value-cell"><?php echo date('d F Y', strtotime($t['transaksi_tgl'])); ?></td>
        </tr>
        <tr>
            <td class="label-cell">Informasi Pelanggan</td>
            <td class="value-cell">
                <strong><?php echo strtoupper($t['nama']); ?></strong><br>
                <?php echo $t['hp']; ?><br>
                <?php echo $t['alamat']; ?>
            </td>
        </tr>
        <tr>
            <td class="label-cell">Estimasi Selesai</td>
            <td class="value-cell"><?php echo date('d F Y', strtotime($t['transaksi_tgl_selesai'])); ?></td>
        </tr>
        <tr>
            <td class="label-cell">Status Transaksi</td>
            <td class="value-cell">
                <?php 
                if($t['transaksi_status']=="2"){
                    echo "<span class='badge-status'>Sudah Selesai</span>";
                } else {
                    echo "<span class='badge-status belum'>Belum Selesai</span>";
                }
                ?>
            </td>
        </tr>
    </table>

    <div class="section-title">
        <span>📋</span> Detail Cucian
    </div>

    <table class="item-table">
        <thead>
            <tr>
                <th>Jenis Pakaian</th>
                <th>Berat Cucian</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total_pcs = 0;
            $pakaian = mysqli_query($koneksi, "SELECT * FROM pakaian WHERE pakaian_transaksi='$id'");
            while($p = mysqli_fetch_array($pakaian)){
                $total_pcs += $p['pakaian_jumlah'];
                echo "<tr>
                        <td>".$p['pakaian_jenis']."</td>
                        <td>".$t['transaksi_berat']." Kg</td>
                        <td>".$p['pakaian_jumlah']." pcs</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="summary-container">
        <div class="summary-left">
            <div>Total Barang & Berat:</div>
            <div class="count-val">
                <?php echo $total_pcs; ?> Pcs / <?php echo $t['transaksi_berat']; ?> Kg
            </div>
        </div>
        <div class="summary-right">
            <table>
                <tr class="tagihan-row">
                    <td style="text-align: left;">Total Tagihan:</td>
                    <td>Rp <?php echo number_format($total_tagihan); ?></td>
                </tr>
                <tr>
                    <td style="text-align: left;">Uang Bayar:</td>
                    <td class="highlight-text">Rp <?php echo number_format($uang_bayar); ?></td>
                </tr>
                <tr>
                    <td style="text-align: left;">Kembalian:</td>
                    <td class="highlight-text">Rp <?php echo number_format(max(0, $kembalian)); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

<script>
    window.print();
</script>

<?php } ?>
</body>
</html>
