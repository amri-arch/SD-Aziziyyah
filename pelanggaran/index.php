<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
}
if (!in_array($_SESSION['jabatan'], ['Admin','Guru BK','Wali Kelas','Guru Mapel'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$data = mysqli_query($koneksi, "
    select pelanggaran.*, siswa.nama_siswa, jenis_pelanggaran.nama_pelanggaran, jenis_pelanggaran.poin
    from pelanggaran
    join siswa on pelanggaran.id_siswa = siswa.id_siswa
    join jenis_pelanggaran on pelanggaran.id_jenis = jenis_pelanggaran.id_jenis
    order by tanggal desc
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggaran</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <div class="page-header">
        <h2>Data Pelanggaran Siswa</h2>
        <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Guru BK','Guru Mapel','Wali Kelas'])) { ?>
            <a href="tambah.php"><button type="button">Tambah Pelanggaran</button></a>
        <?php } ?>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Pelanggaran</th>
            <th>Poin</th>
            <th>Tanggal</th>
            <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Guru BK'])) { ?>
                <th>Aksi</th>
            <?php } ?>
        </tr>

        <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama_siswa'] ?></td>
            <td><?= $d['nama_pelanggaran'] ?></td>
            <td><?= $d['poin'] ?></td>
            <td><?= $d['tanggal'] ?></td>
            <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Guru BK'])) { ?>
            <td>
                <a class="btn-hapus"
                   href="hapus.php?id=<?= $d['id_pelanggaran'] ?>&poin=<?= $d['poin'] ?>&siswa=<?= $d['id_siswa'] ?>">
                   Hapus
                </a>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="../index.php"><button type="button">Kembali</button></a>
</div>

</body>
</html>
