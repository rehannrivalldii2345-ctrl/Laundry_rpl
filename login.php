<<?php
session_start();

// koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "laundry");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// ambil data dari form
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if ($username == '' || $password == '') {
    header("Location: index.php?pesan=kosong");
    exit;
}

// query ke tabel admin
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM admin WHERE username='$username' AND password='$password'"
);

$data = mysqli_fetch_assoc($query);

// cek login
if (!$data) {
    header("Location: index.php?pesan=gagal");
    exit;
}

// set session
$_SESSION['status']   = 'login';
$_SESSION['admin_id'] = $data['id'];
$_SESSION['username'] = $data['username'];

// redirect ke halaman admin
header("Location: admin/index.php");
exit;
?>