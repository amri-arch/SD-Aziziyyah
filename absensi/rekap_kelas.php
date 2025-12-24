<!-- <?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$where = "";

// JIKA WALI KELAS → FILTER KELAS SENDIRI
if ($_SESSION['jabatan'] == 'Wali Kelas') {
    $id_kelas = $_SESSION['id_kelas']; // pastikan ini ada di session
    $where = "WHERE kelas.id_kelas = '$id_kelas'";
}

$data = mysqli_query($koneksi, "
    SELECT 
        kelas.nama_kelas,
        SUM(absensi.status='Hadir') AS hadir,
        SUM(absensi.status='Izin') AS izin,
        SUM(absensi.status='Sakit') AS sakit,
        SUM(absensi.status='Alpha') AS alpha
    FROM absensi
    JOIN siswa ON absensi.id_siswa = siswa.id_siswa
    JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    $where
    GROUP BY kelas.id_kelas
    ORDER BY kelas.nama_kelas ASC
");
?>


<div class="content">
    <h2>Rekap Absensi Per Kelas</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Kelas</th>
            <th>Hadir</th>
            <th>Izin</th>
            <th>Sakit</th>
            <th>Alpha</th>
        </tr>

        <?php $no=1; while($d=mysqli_fetch_array($data)){ ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama_kelas'] ?></td>
            <td><?= $d['hadir'] ?></td>
            <td><?= $d['izin'] ?></td>
            <td><?= $d['sakit'] ?></td>
            <td><?= $d['alpha'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="../index.php"><button type="button">Kembali</button></a>
</div> -->
