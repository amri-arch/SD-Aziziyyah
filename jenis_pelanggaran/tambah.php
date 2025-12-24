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
    $nama = $_POST['nama'];
    $poin = $_POST['poin'];

    mysqli_query($koneksi, "
        insert into jenis_pelanggaran (nama_pelanggaran, poin)
        values ('$nama','$poin')
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jenis Pelanggaran</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Tambah Jenis Pelanggaran</h2>

    <form method="post">
        <label>Nama Pelanggaran</label>
        <input type="text" name="nama" required>

        <label>Poin</label>
        <input type="number" name="poin" required>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php"><button type="button">Batal</button></a>
    </form>
</div>

</body>
</html>
