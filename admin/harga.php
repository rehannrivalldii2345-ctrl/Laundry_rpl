<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<?php 
// 1. LOGIKA PROSES SIMPAN (Langsung di sini)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_harga'])) {
    $harga = $_POST['harga'];
    
    // Cek apakah tabel sudah ada isinya atau belum
    $cek = mysqli_query($koneksi, "SELECT * FROM harga");
    if(mysqli_num_rows($cek) > 0){
        // Jika ada, lakukan UPDATE
        mysqli_query($koneksi, "UPDATE harga SET harga_per_kilo='$harga'");
    } else {
        // Jika kosong, lakukan INSERT (Agar user tidak perlu ke database)
        mysqli_query($koneksi, "INSERT INTO harga (harga_per_kilo) VALUES ('$harga')");
    }
    
    echo "<script>window.location.href='harga.php?pesan=berhasil'</script>";
}

// 2. AMBIL DATA HARGA (Jika kosong tampilkan 0)
$query = mysqli_query($koneksi, "SELECT harga_per_kilo FROM harga");
$data = mysqli_fetch_array($query);
$harga_sekarang = ($data) ? $data['harga_per_kilo'] : 0;
?>

<div class="container">
    <div style="max-width: 500px; margin: 60px auto;">
        <!-- Card Container -->
        <div style="background: #ffffff; padding: 40px; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); border: 1px solid #f1f5f9; position: relative; overflow: hidden;">
            
            <!-- Dekorasi background atas -->
            <div style="position: absolute; top: 0; left: 0; right: 0; height: 6px; background: linear-gradient(to right, #2563eb, #7c3aed);"></div>

            <div style="text-align: center; margin-bottom: 30px;">
                <div style="background: #f0f7ff; width: 70px; height: 70px; line-height: 70px; border-radius: 20px; display: inline-block; margin-bottom: 20px; transform: rotate(-5deg); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.1);">
                    <i class="glyphicon glyphicon-tag" style="font-size: 28px; color: #2563eb;"></i>
                </div>
                <h3 style="font-weight: 800; color: #0f172a; margin: 0; letter-spacing: -0.5px;">Tarif Laundry</h3>
                <p style="color: #64748b; margin-top: 8px; font-size: 14px;">Update harga layanan per kilo secara real-time.</p>
            </div>  
            
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "berhasil"): ?>
                <div class="alert" style="background: #ecfdf5; color: #065f46; border-radius: 12px; border: 1px solid #d1fae5; text-align: center; padding: 12px; margin-bottom: 20px; animation: slideDown 0.5s ease;">
                    <i class="glyphicon glyphicon-ok-circle"></i> Harga berhasil diperbarui!
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="form-group" style="margin-bottom: 30px;">
                    <label style="color: #334155; font-weight: 700; margin-bottom: 12px; display: block; font-size: 13px; text-transform: uppercase; letter-spacing: 1px;">Harga Per Kilogram (IDR)</label>
                    
                    <div class="input-group" style="box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
                        <span class="input-group-addon" style="background: #f8fafc; border: 2px solid #e2e8f0; border-right: none; border-radius: 12px 0 0 12px; font-weight: 700; color: #64748b; padding: 0 20px;">Rp</span>
                        <input type="number" class="form-control" name="harga" 
                               value="<?php echo $harga_sekarang; ?>" 
                               style="height: 55px; border: 2px solid #e2e8f0; border-radius: 0 12px 12px 0; font-weight: 700; font-size: 18px; color: #1e293b; padding-left: 15px;" 
                               required placeholder="0">
                    </div>
                </div>

                <button type="submit" name="update_harga" class="btn btn-primary" style="width: 100%; height: 55px; border-radius: 12px; font-weight: 700; font-size: 16px; background: #2563eb; border: none; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3); transition: all 0.3s; margin-bottom: 15px;">
                    Simpan Tarif Baru
                </button>
                
                <a href="index.php" style="display: block; text-align: center; color: #94a3b8; font-weight: 600; text-decoration: none; font-size: 14px;">
                    <i class="glyphicon glyphicon-arrow-left"></i> Kembali ke Dashboard
                </a>
            </form>
        </div>
    </div>
</div>

<style>
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .btn-primary:hover {
        background: #1d4ed8 !important;
        transform: translateY(-2px);
        box-shadow: 0 15px 20px -3px rgba(37, 99, 235, 0.4) !important;
    }
    input:focus {
        border-color: #2563eb !important;
        outline: none;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1) !important;
    }
</style>

<?php include 'footer.php'; ?>
