<?php 
include 'header.php'; 
include 'koneksi.php'; 

// 1. PROSES UPDATE (Satu file, Anti-404)
if (isset($_POST['submit_update'])) {
    $username_baru = mysqli_real_escape_string($koneksi, $_POST['username_baru']);
    $pw_input      = $_POST['pw_baru'];
    
    // Kita gunakan ID dari session agar lebih akurat daripada nama
    $id_admin      = $_SESSION['admin_id']; 

    // Enkripsi MD5 agar sinkron dengan login
    $pw_md5 = md5($pw_input);

    // Query update ke tabel admin
    $sql = "UPDATE admin SET username = '$username_baru', password = '$pw_md5' WHERE id = '$id_admin'";
    $update = mysqli_query($koneksi, $sql);

    if ($update) {
        // Update session agar nama di header langsung berubah
        $_SESSION['username'] = $username_baru;
        echo "<script>alert('Berhasil! Username: $username_baru | Password: $pw_input'); window.location.href='ganti_password.php?pesan=sukses';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal: " . mysqli_error($koneksi) . "');</script>";
    }
}
?>

<div class="container">
    <div style="max-width: 500px; margin: 50px auto;">
        
        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == "sukses"): ?>
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; border: 1px solid #bbf7d0; text-align: center; margin-bottom: 20px;">
                <i class="glyphicon glyphicon-ok"></i> Akun berhasil diperbarui secara otomatis!
            </div>
        <?php endif; ?>

        <div style="background: #ffffff; padding: 40px; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); border-top: 6px solid #6366f1;">
            <div style="text-align: center; margin-bottom: 25px;">
                <h3 style="font-weight: 800; color: #0f172a; margin: 0;">Pengaturan Akun</h3>
                <p style="color: #64748b; font-size: 14px;">Ganti nama & password langsung ke database.</p>
            </div>

            <!-- Action kosong agar memproses ke file ini sendiri -->
            <form method="post" action="">
                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 700; color: #334155; font-size: 12px;">USERNAME BARU</label>
                    <input type="text" name="username_baru" class="form-control" value="<?php echo $_SESSION['username']; ?>" required style="height: 45px; border-radius: 10px;">
                </div>

                <div class="form-group" style="margin-bottom: 25px;">
                    <label style="font-weight: 700; color: #334155; font-size: 12px;">PASSWORD BARU</label>
                    <input type="password" name="pw_baru" class="form-control" placeholder="Ketik password baru.." required style="height: 45px; border-radius: 10px;">
                </div>

                <button type="submit" name="submit_update" style="width: 100%; height: 50px; border-radius: 12px; font-weight: 700; background: #0f172a; color: white; border: none; cursor: pointer; transition: 0.3s;">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
