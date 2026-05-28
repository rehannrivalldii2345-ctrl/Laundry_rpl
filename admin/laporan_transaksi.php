<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<div class="container">
    <h3>Laporan Transaksi</h3>
    <form method="get">
        <label>Dari</label>
        <input type="date" name="dari" required>
        <label>Sampai</label>
        <input type="date" name="sampai" required>
        <button type="submit">Tampilkan</button>
    </form>
    <br>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Harga</th>
            <th>Berat</th>
            <th>Total</th>
            <th>Selesai</th>
            <th>Status</th>
        </tr>
        <?php
        $no=1;
        if(isset($_GET['dari']) && isset($_GET['sampai'])){
            $dari=$_GET['dari'];
            $sampai=$_GET['sampai'];
            $data=mysqli_query($koneksi,"SELECT transaksi.*, pelanggan.nama,
                (transaksi.transaksi_harga*transaksi.transaksi_berat) AS total
                FROM transaksi
                JOIN pelanggan ON transaksi.transaksi_pelanggan=pelanggan.id
                WHERE transaksi.transaksi_tgl BETWEEN '$dari' AND '$sampai'");
        } else {
            $data=mysqli_query($koneksi,"SELECT transaksi.*, pelanggan.nama,
                (transaksi.transaksi_harga*transaksi.transaksi_berat) AS total
                FROM transaksi
                JOIN pelanggan ON transaksi.transaksi_pelanggan=pelanggan.id");
        }
        while($d=mysqli_fetch_assoc($data)){
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $d['transaksi_id']; ?></td>
            <td><?php echo $d['transaksi_tgl']; ?></td>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['transaksi_harga']; ?></td>
            <td><?php echo $d['transaksi_berat']; ?></td>
            <td><?php echo $d['total']; ?></td>
            <td><?php echo $d['transaksi_tgl_selesai']; ?></td>
            <td><?php echo $d['transaksi_status']; ?></td>
        </tr>
        <?php } ?>
    </table>
</div>

<?php include 'footer.php'; ?>
