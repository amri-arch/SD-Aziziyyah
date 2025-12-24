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
$tanggal  = $_GET['tanggal'] ?? date('Y-m-d');
$id_kelas = $_GET['id_kelas'] ?? '';

// ambil data kelas untuk dropdown
$data_kelas = mysqli_query($koneksi, "
    SELECT * FROM kelas ORDER BY nama_kelas ASC

");

// simpan absensi
if (isset($_POST['simpan'])) {
    $tanggal  = $_POST['tanggal'];
    $id_kelas = $_POST['id_kelas'];

    foreach ($_POST['status'] as $id_siswa => $status) {

        // cek apakah absensi sudah ada
        $cek = mysqli_query($koneksi, "
        SELECT * FROM absensi
        WHERE id_siswa='$id_siswa'
        AND tanggal='$tanggal'
    ");

        if (mysqli_num_rows($cek) > 0) {
            // kalau sudah ada → lewati
            continue;
        }

        $ket = $_POST['keterangan'][$id_siswa];

        mysqli_query($koneksi, "
        INSERT INTO absensi (id_siswa, tanggal, status, keterangan)
        VALUES ('$id_siswa', '$tanggal', '$status', '$ket')
    ");
    }

    header("location:index.php?tanggal=$tanggal");
    exit;
}

// ambil siswa jika kelas dipilih
if ($id_kelas != '') {
    $siswa = mysqli_query($koneksi, "
        SELECT * FROM siswa
        WHERE id_kelas='$id_kelas'
        ORDER BY nama_siswa ASC
    ");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Input Absensi</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="content">
        <h2>Input Absensi</h2>

        <!-- FORM FILTER -->
        <form method="GET">
            <label>Kelas</label>
            <select name="id_kelas" required>
                <option value="">-- Pilih Kelas --</option>
                <?php while ($k = mysqli_fetch_assoc($data_kelas)) { ?>
                    <option value="<?= $k['id_kelas']; ?>"
                        <?= ($id_kelas == $k['id_kelas']) ? 'selected' : ''; ?>>
                        <?= $k['nama_kelas']; ?>
                    </option>
                <?php } ?>
            </select>

            <label>Tanggal</label>
            <input type="date" name="tanggal" value="<?= $tanggal ?>">

            <button type="submit">Tampilkan</button>
        </form>

        <br>

        <!-- FORM ABSENSI -->
        <?php if ($id_kelas != '') { ?>
            <form method="POST">
                <input type="hidden" name="tanggal" value="<?= $tanggal ?>">
                <input type="hidden" name="id_kelas" value="<?= $id_kelas ?>">

                <table>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Status</th>
                        <th>Keterangan</th>
                    </tr>

                    <?php while ($s = mysqli_fetch_assoc($siswa)) { ?>
                        <tr>
                            <td><?= $s['nama_siswa'] ?></td>
                            <td>
                                <select name="status[<?= $s['id_siswa'] ?>]">
                                    <option value="Hadir">Hadir</option>
                                    <option value="Izin">Izin</option>
                                    <option value="Sakit">Sakit</option>
                                    <option value="Alpa">Alpa</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="keterangan[<?= $s['id_siswa'] ?>]">
                            </td>
                        </tr>
                    <?php } ?>
                </table>

                <br>
                <button type="submit" name="simpan">Simpan Absensi</button>
                <a href="index.php?tanggal=<?= $tanggal ?>">
                    <button type="button">Batal</button>
                </a>
            </form>
        <?php } else { ?>
            <p><b>Silakan pilih kelas terlebih dahulu.</b></p>
        <?php } ?>

    </div>

</body>

</html>