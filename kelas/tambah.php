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

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "
        insert into kelas (nama_kelas)
        values ('$_POST[nama_kelas]')
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kelas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Tambah Kelas</h2>

    <form method="post">
        <input type="text" name="nama_kelas" placeholder="Contoh: VII-A" required>
        <br><br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php"><button type="button">Batal</button></a>
    </form>
</div>

</body>
</html>
