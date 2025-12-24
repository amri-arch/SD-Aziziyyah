<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
    exit;
}
if (!in_array($_SESSION['jabatan'], ['Admin', 'Guru BK', 'Wali Kelas'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

// ambil filter kelas
$id_kelas = isset($_GET['id_kelas']) ? $_GET['id_kelas'] : '';

// kondisi filter
$where = "";
if ($id_kelas != '') {
    $where = "WHERE kelas.id_kelas='$id_kelas'";
}

// query rekap
// query rekap
$data = mysqli_query($koneksi, "
    SELECT 
        siswa.nama_siswa,
        kelas.nama_kelas,
        SUM(IF(absensi.status='Hadir', 1, 0)) AS hadir,
        SUM(IF(absensi.status='Izin', 1, 0)) AS izin,
        SUM(IF(absensi.status='Sakit', 1, 0)) AS sakit,
        SUM(IF(absensi.status='Alpa', 1, 0)) AS alpha
    FROM siswa
    LEFT JOIN absensi ON siswa.id_siswa = absensi.id_siswa
    JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    $where
    GROUP BY siswa.id_siswa
    ORDER BY kelas.nama_kelas ASC, siswa.nama_siswa ASC
");
?>

<div class="content">
    <h2>Rekap Absensi Per Siswa</h2>

    <!-- Filter Kelas -->
    <form method="get">
        <select name="id_kelas">
            <option value="">-- Semua Kelas --</option>
            <?php
            $kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
            while ($k = mysqli_fetch_array($kelas)) {
                $sel = ($id_kelas == $k['id_kelas']) ? 'selected' : '';
                echo "<option value='$k[id_kelas]' $sel>$k[nama_kelas]</option>";
            }
            ?>
        </select>
        <button type="submit">Tampilkan</button>
    </form>

    <br>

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

        <?php $no = 1;
        while ($d = mysqli_fetch_array($data)) { ?>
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

    <br>
    <a href="/sd_aziziyyah/export_excel.php?id_kelas=<?= $id_kelas ?>">
        <button type="button">Export Excel</button>
    </a>
    <a href="/sd_aziziyyah/export_pdf.php?id_kelas=<?= $id_kelas ?>">
        <button type="button">Export PDF</button>
    </a>
    <a href="../index.php">
        <button type="button">Kembali</button>
    </a>
</div>