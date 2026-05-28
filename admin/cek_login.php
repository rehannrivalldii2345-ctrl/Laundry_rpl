// Di file login kamu:
$username = $_POST['username'];
$password = md5($_POST['password']); // Bagian ini harus pakai md5()

$query = mysqli_query($koneksi, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
