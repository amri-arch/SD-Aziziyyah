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
$data = mysqli_query($koneksi, "
    select * from kelas
    ORDER BY nama_kelas ASC
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Kelas</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="content">
        <div class="page-header">
            <h2>Data Kelas</h2>
            <a href="tambah.php"><button type="button">Tambah Kelas</button></a>
        </div>

        <table>
            <tr>
                <th>No</th>
                <th>Nama Kelas</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1;
            while ($d = mysqli_fetch_array($data)) { ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $d['nama_kelas'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $d['id_kelas'] ?>">Edit</a>
                        <a href="hapus.php?id=<?= $d['id_kelas'] ?>" class="btn-hapus">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <br>
        <a href="../index.php"><button type="button">Kembali</button></a>
    </div>

</body>

</html>