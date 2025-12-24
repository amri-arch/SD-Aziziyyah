<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
}
if (!in_array($_SESSION['jabatan'], ['Admin', 'Guru BK'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";
$data = mysqli_query($koneksi, "select * from jenis_pelanggaran");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Jenis Pelanggaran</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <div class="page-header">
        <h2>Data Jenis Pelanggaran</h2>
        <a href="tambah.php"><button type="button">Tambah Jenis Pelanggaran</button></a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pelanggaran</th>
            <th>Poin</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama_pelanggaran'] ?></td>
            <td><?= $d['poin'] ?></td>
            <td>
                <a href="edit.php?id=<?= $d['id_jenis'] ?>">Edit</a> |
                <a href="hapus.php?id=<?= $d['id_jenis'] ?>" 
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="../index.php"><button>Kembali</button></a>
</div>

</body>
</html>
