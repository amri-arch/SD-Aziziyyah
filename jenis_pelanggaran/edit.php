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
    mysqli_query($koneksi, "select * from jenis_pelanggaran where id_jenis='$id'")
);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $poin = $_POST['poin'];

    mysqli_query($koneksi, "
        update jenis_pelanggaran 
        set nama_pelanggaran='$nama', poin='$poin'
        where id_jenis='$id'
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Jenis Pelanggaran</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Edit Jenis Pelanggaran</h2>

    <form method="post">
        <label>Nama Pelanggaran</label>
        <input type="text" name="nama" value="<?= $data['nama_pelanggaran'] ?>" required>

        <label>Poin</label>
        <input type="number" name="poin" value="<?= $data['poin'] ?>" required>

        <button type="submit" name="update">Update</button>
        <a href="index.php">Batal</a>
    </form>
</div>

</body>
</html>
