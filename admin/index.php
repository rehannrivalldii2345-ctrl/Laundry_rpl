<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<style>
    /* 1. ANIMASI & EFFECT */
    @keyframes gradient-shift { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    
    .main-card-home { animation: fadeInUp 0.6s ease-out; }
    
    /* 2. BACKGROUND FOTO (DISETTING SANGAT TAJAM) */
    body { 
        /* Angka 0.2 membuat lapisan putih sangat tipis, FOTO 80% TERLIHAT JELAS */
        background-image: linear-gradient(rgba(241, 245, 249, 0.2), rgba(241, 245, 249, 0.2)), 
                          url('lon.jpeg') !important; 
        background-size: cover !important;
        background-attachment: fixed !important;
        background-position: center !important;
        min-height: 100vh;
        font-family: 'Plus Jakarta Sans', sans-serif; 
    }

    /* 3. EFEK KACA TRANSPARAN (GLASSMORPHISM) */
    .main-content { 
        background: rgba(255, 255, 255, 0.4) !important; /* Dibuat sangat tembus pandang */
        backdrop-filter: blur(8px); /* Blur dikurangi agar foto di belakang tegas */
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 45px;
        padding: 50px;
        margin-top: 40px;
        box-shadow: 0 40px 80px -20px rgba(0,0,0,0.15) !important;
    }

    /* 4. KARTU STATISTIK TEMBUS PANDANG */
    .card-stat-home { 
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        background: rgba(255, 255, 255, 0.3) !important;
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 30px;
        padding: 30px;
        margin-bottom: 20px;
    }
    .card-stat-home:hover { 
        transform: translateY(-10px); 
        background: rgba(255, 255, 255, 0.6) !important;
    }
    
    .bg-midnight-home { 
        background: linear-gradient(-45deg, #1e293b, #334155, #4338ca, #1e1b4b); 
        background-size: 400% 400%; 
        animation: gradient-shift 15s ease infinite; 
        border-radius: 40px;
    }
</style>

<div class="container" style="margin-top: 40px; margin-bottom: 80px;">
    
    <!-- HEADER BANNER -->
    <div class="row" style="margin-bottom: 40px;">
        <div class="col-md-8">
            <div class="bg-midnight-home main-card-home" style="padding: 50px; color: white; box-shadow: 0 25px 50px -12px rgba(67, 56, 202, 0.3); position: relative; overflow: hidden; min-height: 240px;">
                <div style="position: relative; z-index: 2;">
                    <div style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.1); padding: 5px 15px; border-radius: 50px; border: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px;">
                        <span style="width: 8px; height: 8px; background: #10b981; border-radius: 50%; display: inline-block; margin-right: 10px;"></span>
                        <small style="font-weight: 800; letter-spacing: 1px; font-size: 10px;">DASHBOARD ACTIVE</small>
                    </div>
                    <h1 style="font-weight: 900; margin: 0; font-size: 42px; letter-spacing: -2px;">Selamat datang, <?php echo $_SESSION['username']; ?>! 🚀</h1>
                    <?php 
                    $cek_tunggu = mysqli_query($koneksi,"SELECT * FROM transaksi WHERE transaksi_status='0'");
                    $jml_tunggu = mysqli_num_rows($cek_tunggu);
                    ?>
                    <p style="opacity: 0.9; font-size: 18px; margin-top: 10px;">Sistem laundry memantau <b style="color: #fbbf24;"><?php echo $jml_tunggu; ?> antrean</b> hari ini.</p>
                </div>
                <i class="glyphicon glyphicon-send" style="position: absolute; right: -20px; bottom: -20px; font-size: 200px; opacity: 0.05; transform: rotate(-15deg);"></i>
            </div>
        </div>
        
        <!-- JAM DIGITAL -->
        <div class="col-md-4">
            <div class="main-card-home" style="background: rgba(255, 255, 255, 0.45); backdrop-filter: blur(10px); padding: 50px; border-radius: 40px; min-height: 240px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); border: 1px solid rgba(255, 255, 255, 0.4); text-align: center; display: flex; flex-direction: column; justify-content: center;">
                <h5 style="color: #475569; font-weight: 800; text-transform: uppercase; letter-spacing: 2px; font-size: 11px; margin-bottom: 10px;">Waktu Lokal</h5>
                <h2 id="clock" style="font-weight: 900; color: #1e1b4b; margin: 0; font-size: 50px; letter-spacing: -2px;">00:00:00</h2>
                <p style="color: #4338ca; margin-top: 15px; font-weight: 700; font-size: 16px; background: rgba(99, 102, 241, 0.1); display: inline-block; padding: 5px 20px; border-radius: 50px; align-self: center;">
                    <?php echo date('d F Y'); ?>
                </p>
            </div>
        </div>
    </div>

    <!-- QUICK INSIGHTS -->
    <div class="row" style="margin-bottom: 40px;">
        <?php
        $stats = [
            ['Income Bulan Ini', "SELECT SUM(transaksi_harga) FROM transaksi WHERE MONTH(transaksi_tgl)='".date('m')."'", 'Rp', 'export'],
            ['Total Pelanggan', "SELECT * FROM pelanggan", '', 'user'],
            ['Order Berjalan', "SELECT * FROM transaksi WHERE transaksi_status!='2'", '', 'refresh'],
            ['Capaian Target', "SELECT * FROM transaksi WHERE transaksi_status='2' AND transaksi_tgl='".date('Y-m-d')."'", '✓', 'star']
        ];

        foreach ($stats as $s) {
            $query = mysqli_query($koneksi, $s[1]);
            $res = mysqli_fetch_array($query);
            $val = isset($res[0]) ? $res[0] : 0;
            ?>
            <div class="col-md-3">
                <div class="card-stat-home">
                    <div style="color: #94a3b8; position: absolute; right: 20px; top: 20px; font-size: 24px;">
                        <i class="glyphicon glyphicon-<?php echo $s[3]; ?>"></i>
                    </div>
                    <h5 style="color: #64748b; font-weight: 700; margin: 0; font-size: 12px; text-transform: uppercase;"><?php echo $s[0]; ?></h5>
                    <h3 style="font-weight: 900; color: #1e293b; margin: 10px 0 0 0; font-size: 24px;">
                        <?php echo ($s[2] == 'Rp') ? 'Rp '.number_format($val, 0, ',', '.') : $val.' '.$s[2]; ?>
                    </h3>
                </div>
            </div>
        <?php } ?>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="row">
        <div class="col-md-8">
            <div style="background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(15px); border-radius: 40px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); border: 1px solid rgba(255, 255, 255, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                    <h4 style="font-weight: 900; color: #1e293b; margin: 0; font-size: 22px;">Recent Orders</h4>
                    <a href="transaksi.php" style="color: #4338ca; font-weight: 800; text-decoration: none;">LIHAT SEMUA</a>
                </div>
                <div class="table-responsive">
                    <table class="table" style="border-collapse: separate; border-spacing: 0 15px;">
                        <tbody>
                            <?php 
                            $res = mysqli_query($koneksi, "SELECT * FROM transaksi LEFT JOIN pelanggan ON transaksi.transaksi_pelanggan = pelanggan.id ORDER BY transaksi_id DESC LIMIT 4");
                            while($d = mysqli_fetch_array($res)){
                                ?>
                                <tr style="background: rgba(248, 250, 252, 0.6); border-radius: 20px;">
                                    <td style="padding: 20px; border-radius: 20px 0 0 20px; border: none;">
                                        <div style="display: flex; align-items: center;">
                                            <div style="width: 45px; height: 45px; background: #6366f1; color: white; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-weight: 900; margin-right: 15px;">
                                                <?php echo substr($d['nama'] ?? 'M', 0, 1); ?>
                                            </div>
                                            <div>
                                                <span style="display: block; font-weight: 800; color: #1e293b;"><?php echo $d['nama'] ?? 'Member'; ?></span>
                                                <small style="color: #64748b;">#INV-<?php echo $d['transaksi_id']; ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 20px; vertical-align: middle; border: none; font-weight: 600; color: #64748b;">
                                        <?php echo date('d M', strtotime($d['transaksi_tgl'])); ?>
                                    </td>
                                    <td style="padding: 20px; vertical-align: middle; border: none; text-align: right; border-radius: 0 20px 20px 0;">
                                        <?php 
                                        if($d['transaksi_status']=="0") { echo "<span style='padding:8px 15px; border-radius:12px; font-size:10px; font-weight:900; background:#fef3c7; color:#92400e;'>WAITING</span>"; }
                                        elseif($d['transaksi_status']=="1") { echo "<span style='padding:8px 15px; border-radius:12px; font-size:10px; font-weight:900; background:#e0f2fe; color:#075985;'>WASHING</span>"; }
                                        else { echo "<span style='padding:8px 15px; border-radius:12px; font-size:10px; font-weight:900; background:#dcfce7; color:#166534;'>READY</span>"; }
                                        ?>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- QUICK ACTIONS -->
        <div class="col-md-4">
            <div style="background: rgba(255, 255, 255, 0.5); backdrop-filter: blur(15px); border-radius: 40px; padding: 40px; border: 1px solid rgba(255, 255, 255, 0.4);">
                <h4 style="font-weight: 900; color: #1e293b; margin-bottom: 30px; font-size: 20px;">Quick Action</h4>
                <a href="transaksi_tambah.php" style="display: block; background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); padding: 25px; border-radius: 25px; text-decoration: none; margin-bottom: 20px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2);">
                    <div style="display: flex; align-items: center;">
                        <div style="background: rgba(255,255,255,0.2); color: white; width: 45px; height: 45px; border-radius: 14px; text-align: center; line-height: 45px; margin-right: 18px;">
                            <i class="glyphicon glyphicon-plus"></i>
                        </div>
                        <span style="color: white; font-weight: 800; font-size: 16px;">NEW ORDER</span>
                    </div>
                </a>
                <a href="laporan.php" style="display: block; background: rgba(248, 250, 252, 0.8); padding: 25px; border-radius: 25px; text-decoration: none; border: 1px solid #e2e8f0;">
                    <div style="display: flex; align-items: center;">
                        <div style="background: #e2e8f0; color: #475569; width: 45px; height: 45px; border-radius: 14px; text-align: center; line-height: 45px; margin-right: 18px;">
                            <i class="glyphicon glyphicon-stats"></i>
                        </div>
                        <span style="color: #1e293b; font-weight: 800; font-size: 16px;">REPORT</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT JAM -->
<script>
    function updateClock() {
        const now = new Date();
        document.getElementById('clock').textContent = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<?php include 'footer.php'; ?>
