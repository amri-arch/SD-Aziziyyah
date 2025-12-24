<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
}
if (!in_array($_SESSION['jabatan'], ['Admin'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";
$id = $_GET['id'];

$data = mysqli_fetch_array(
    mysqli_query($koneksi, "select * from kelas where id_kelas='$id'")
);

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "
        update kelas set
        nama_kelas='$_POST[nama_kelas]'
        where id_kelas='$id'
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kelas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Edit Kelas</h2>

    <form method="post">
        <input type="text" name="nama_kelas"
               value="<?= $data['nama_kelas'] ?>" required>
        <br><br>
        <button type="submit" name="update">Update</button>
        <a href="index.php">Batal</a>
    </form>
</div>

</body>
</html>
