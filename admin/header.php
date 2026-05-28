<?php 
// --- BAGIAN YANG DIPERBAIKI ---
session_start(); // Wajib ada di baris pertama agar tidak blank

// Proteksi halaman: jika belum login, kembalikan ke halaman login
if (!isset($_SESSION['username'])) {
    header("location:../index.php?pesan=belum_login");
    exit();
}
// ------------------------------
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FAMILY LAUNDRY - Panel Admin</title>
    
    <!-- CSS BOOTSTRAP LOKAL -->
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    
    <!-- JQUERY & BOOTSTRAP JS -->
    <script type="text/javascript" src="../assets/js/jquery-4.0.0.min.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>

    <!-- GOOGLE FONTS MODERN -->
    <link href="https://fonts.googleapis.com" rel="stylesheet">

    <style>
        /* 1. BACKGROUND DENGAN FOTO lon.jpeg */
        body { 
            background-image: linear-gradient(rgba(241, 245, 249, 0.90), rgba(241, 245, 249, 0.90)), 
                              url('lon.jpeg'); 
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #1e293b;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* 2. NAVBAR GLASSMORPHISM */
        .navbar-inverse { 
            background: rgba(15, 23, 42, 0.98) !important; 
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: none; 
            border-radius: 0;
            padding: 12px 0;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            transition: all 0.4s ease;
        }

        .navbar-brand { 
            font-weight: 800; 
            color: #ffffff !important; 
            font-size: 20px;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
        }

        .navbar-brand i { 
            color: #6366f1; 
            margin-right: 10px;
            filter: drop-shadow(0 0 10px rgba(99, 102, 241, 0.6));
            animation: pulseFlash 2s infinite;
        }

        /* 3. MENU NAVIGASI */
        .navbar-nav > li > a { 
            font-weight: 600;
            color: #94a3b8 !important;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 12px 20px !important;
            border-radius: 14px;
            margin: 0 5px;
            font-size: 13px;
        }

        .navbar-nav > li > a:hover { 
            color: #ffffff !important;
            background: rgba(99, 102, 241, 0.15) !important;
            transform: translateY(-2px);
        }

        .navbar-nav > li.active > a { 
            color: #ffffff !important;
            background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%) !important;
            box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
        }

        /* STYLING DROPDOWN MENU */
        .dropdown-menu {
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .dropdown-menu > li > a {
            color: #94a3b8 !important;
            padding: 10px 20px;
            border-radius: 10px;
            transition: 0.3s;
            font-weight: 600;
        }
        .dropdown-menu > li > a:hover {
            background: rgba(99, 102, 241, 0.2) !important;
            color: #fff !important;
        }

        /* 4. AREA KONTEN UTAMA */
        .main-content { 
            background: rgba(255, 255, 255, 0.75) !important; 
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 45px; 
            border-radius: 45px; 
            margin-top: 30px; 
            margin-bottom: 50px;
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.1);
            min-height: 580px;
            border: 1px solid rgba(255,255,255,0.6);
            animation: slideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        
        .navbar-text { padding-top: 15px; font-weight: 600; font-size: 12px; }

        /* ANIMASI */
        @keyframes pulseFlash { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(1.1); opacity: 0.8; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }

        /* HOVER DROPDOWN */
        .navbar-nav > li.dropdown:hover > .dropdown-menu { display: block; margin-top: 0; border-radius: 15px; }
    </style>
</head>
<body>

<nav class="navbar navbar-inverse navbar-static-top">
    <div class="container-fluid" style="padding: 0 60px;">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#menu-laundry">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="index.php">
                <i class="glyphicon glyphicon-flash"></i> FAMILY LAUNDRY
            </a>
        </div>

        <div class="collapse navbar-collapse" id="menu-laundry">
            <ul class="nav navbar-nav">
                <li class="<?php if(basename($_SERVER['PHP_SELF']) == 'index.php'){ echo 'active'; } ?>"><a href="index.php">Beranda</a></li>
                <li class="<?php if(basename($_SERVER['PHP_SELF']) == 'pelanggan.php'){ echo 'active'; } ?>"><a href="pelanggan.php">Pelanggan</a></li>
                <li class="<?php if(basename($_SERVER['PHP_SELF']) == 'transaksi.php'){ echo 'active'; } ?>"><a href="transaksi.php">Transaksi</a></li>
                <li class="<?php if(basename($_SERVER['PHP_SELF']) == 'laporan.php'){ echo 'active'; } ?>"><a href="laporan.php">Laporan</a></li>
                
                <!-- MENU PENGATURAN DROPDOWN (HANYA ATUR HARGA) -->
                <li class="dropdown <?php if(basename($_SERVER['PHP_SELF']) == 'harga.php'){ echo 'active'; } ?>">
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                        Pengaturan <span class="caret"></span>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="harga.php"><i class="glyphicon glyphicon-usd" style="margin-right: 10px;"></i> Atur Harga</a></li>
                    </ul>
                </li>

                <li><a href="logout.php" onclick="return confirm('Yakin ingin keluar?')">Keluar</a></li>
            </ul>
            <ul class="nav navbar-nav navbar-right hidden-xs">
                <li><p class="navbar-text">Logged in as: <b style="color: #818cf8;"><?php echo $_SESSION['username']; ?></b></p></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid" style="padding: 0 60px;">
    <div class="main-content">
