<?php
session_start();

// Jika belum login, kembalikan ke login
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Beranda</title>
</head>
<body>

<h2>Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
<p>Role Anda: <b><?php echo $_SESSION['role']; ?></b></p>



<!-- MENU BERDASARKAN ROLE -->
<?php if($_SESSION['role'] == 'admin'): ?>
    <p><a href="admin.php"></a></p>
<?php endif; ?>

<?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'editor'): ?>
    <p><a href="editor.php"></a></p>
<?php endif; ?>

<p><a href="beranda.php"></a></p>



<a href="logout.php">Logout</a>

</body>
</html>