<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
}
if (!in_array($_SESSION['jabatan'], ['Admin','Wali Kelas','Guru Mapel'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

// ambil parameter
$tgl      = $_GET['tanggal'] ?? date('Y-m-d');
$id_kelas = $_GET['id_kelas'] ?? '';

// ambil data kelas (dropdown)
$data_kelas = mysqli_query($koneksi, "
    SELECT * FROM kelas ORDER BY nama_kelas ASC
");

// query dasar
$query = "
    SELECT 
        absensi.*, 
        siswa.nama_siswa, 
        kelas.nama_kelas
    FROM absensi
    JOIN siswa ON absensi.id_siswa = siswa.id_siswa
    JOIN kelas ON siswa.id_kelas = kelas.id_kelas
    WHERE absensi.tanggal='$tgl'
";

// jika kelas dipilih → tambahkan filter
if ($id_kelas != '') {
    $query .= " AND siswa.id_kelas='$id_kelas'";
}

$query .= " ORDER BY kelas.nama_kelas ASC, siswa.nama_siswa ASC";

$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Absensi</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Absensi Tanggal <?= $tgl ?></h2>

    <!-- FILTER -->
    <form method="get">
        <label>Kelas</label>
        <select name="id_kelas">
            <option value="">-- Semua Kelas --</option>
            <?php while ($k = mysqli_fetch_assoc($data_kelas)) { ?>
                <option value="<?= $k['id_kelas'] ?>"
                    <?= ($id_kelas == $k['id_kelas']) ? 'selected' : '' ?>>
                    <?= $k['nama_kelas'] ?>
                </option>
            <?php } ?>
        </select>

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="<?= $tgl ?>">

        <button type="submit">Tampilkan</button>
    </form>

    <br>

    <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Wali Kelas', 'Guru Mapel'])) { ?>
    <a href="tambah.php?tanggal=<?= $tgl ?>">
        <button type="button">Input Absensi</button>
    </a>
    <?php } ?>

    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Status</th>
            <th>Keterangan</th>
            <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Wali Kelas', 'Guru Mapel'])) { ?>
            <th>Aksi</th>
            <?php } ?>
        </tr>

        <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nama_siswa'] ?></td>
            <td><?= $d['nama_kelas'] ?></td>
            <td><?= $d['status'] ?></td>
            <td><?= $d['keterangan'] ?></td>
            <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Wali Kelas', 'Guru Mapel'])) { ?>
            <td>
                <a href="hapus.php?id=<?= $d['id_absensi'] ?>" class="btn-hapus">
                    Hapus
                </a>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="../index.php">
        <button type="button">Kembali</button>
    </a>
</div>

</body>
</html>
