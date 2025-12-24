<?php
include "config/koneksi.php";

$id_kelas = $_GET['id_kelas'] ?? '';
$where = "";

if ($id_kelas != '') {
    $where = "WHERE kelas.id_kelas = '$id_kelas'";
}

$data = mysqli_query($koneksi, "
    SELECT 
        siswa.nama_siswa,
        kelas.nama_kelas,
        SUM(absensi.status='Hadir') AS hadir,
        SUM(absensi.status='Izin') AS izin,
        SUM(absensi.status='Sakit') AS sakit,
        SUM(absensi.status='Alpha') AS alpha
    FROM absensi
    JOIN siswa ON absensi.id_siswa = siswa.id_siswa
    JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    $where
    GROUP BY siswa.id_siswa
    ORDER BY kelas.nama_kelas, siswa.nama_siswa
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Absensi Siswa</title>
    <style>
        body { font-family: Arial; }
        h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }
    </style>
</head>

<body onload="window.print()">

<h2>Rekap Absensi Siswa</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama Siswa</th>
        <th>Kelas</th>
        <th>Hadir</th>
        <th>Izin</th>
        <th>Sakit</th>
        <th>Alpha</th>
    </tr>

    <?php $no=1; while($d=mysqli_fetch_assoc($data)){ ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d['nama_siswa'] ?></td>
        <td><?= $d['nama_kelas'] ?></td>
        <td><?= $d['hadir'] ?></td>
        <td><?= $d['izin'] ?></td>
        <td><?= $d['sakit'] ?></td>
        <td><?= $d['alpha'] ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
