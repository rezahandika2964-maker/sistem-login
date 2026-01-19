<?php
session_start();
include 'koneksi.php';

$input_user = $_POST['username'];
$input_pass = $_POST['password'];

$query = "SELECT * FROM user 
          WHERE username='$input_user' 
          AND password='$input_pass'";

$result = mysqli_query($koneksi, $query);

if(mysqli_num_rows($result) > 0){
    $data = mysqli_fetch_assoc($result);

    $_SESSION['username'] = $data['username'];
    $_SESSION['role']     = $data['role'];

    header("Location: beranda.php");
    exit;
} else {
    echo "
        <script>
            alert('Username atau Password salah!');
            window.location='login.php';
        </script>
    ";
}
?>
