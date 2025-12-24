<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
}
if (!in_array($_SESSION['jabatan'], ['Admin','Guru Mapel','Wali Kelas','Guru BK'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";
include "../config/config.php";

$siswa = mysqli_query($koneksi, "select * from siswa");
$jenis = mysqli_query($koneksi, "select * from jenis_pelanggaran");
$guru = mysqli_query($koneksi, "select * from guru");


if (isset($_POST['simpan'])) {
    
    $id_siswa = $_POST['id_siswa'];
    $id_jenis = $_POST['id_jenis'];
    $tanggal  = $_POST['tanggal'];
    $ket      = $_POST['keterangan'];
    $id_guru = $_POST['id_guru'];

    // ambil poin
    $jp = mysqli_fetch_array(
        mysqli_query($koneksi, "select poin from jenis_pelanggaran where id_jenis='$id_jenis'")
    );
    $poin = $jp['poin'];

    // simpan pelanggaran
    mysqli_query($koneksi, "
        insert into pelanggaran (id_siswa, id_guru, id_jenis, tanggal, keterangan)
        values ('$id_siswa','$id_guru','$id_jenis','$tanggal','$ket')
    ");

    // update total poin siswa
    mysqli_query($koneksi, "
        update siswa set total_poin = total_poin + $poin
        where id_siswa='$id_siswa'
    ");

    // ambil total poin terbaru siswa
    $cek = mysqli_fetch_array(mysqli_query($koneksi, "
    select total_poin from siswa where id_siswa='$id_siswa'
"));

    $total = $cek['total_poin'];

    // tentukan status berdasarkan poin
    if ($total >= 100) {
        $status = "Panggil Orang Tua";
    } elseif ($total >= 50) {
        $status = "Dipanggil BK";
    } else {
        $status = "Aman";
    }

    // update status siswa
    mysqli_query($koneksi, "
    update siswa set status='$status'
    where id_siswa='$id_siswa'
");


    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Tambah Pelanggaran</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <div class="content">
        <h2>Tambah Pelanggaran</h2>
        <table class="pelanggaran">
            <form method="post">
                <tr>
                    <td>Nama Siswa</td>
                    <td><select name="id_siswa" required>
                            <?php while ($s = mysqli_fetch_array($siswa)) { ?>
                                <option value="<?= $s['id_siswa'] ?>">
                                    <?= $s['nama_siswa'] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Guru Pencatat</td>
                    <td>
                        <select name="id_guru" required>
                            <option value="">-- Pilih Guru --</option>
                            <?php while ($g = mysqli_fetch_array($guru)) { ?>
                                <option value="<?= $g['id_guru'] ?>">
                                    <?= $g['nama_guru'] ?> (<?= $g['jabatan'] ?>)
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Jenis Pelanggaran</td>
                    <td><select name="id_jenis" required>
                            <?php while ($j = mysqli_fetch_array($jenis)) { ?>
                                <option value="<?= $j['id_jenis'] ?>">
                                    <?= $j['nama_pelanggaran'] ?> (<?= $j['poin'] ?> poin)
                                </option>
                            <?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td><input type="date" name="tanggal" required></td>
                </tr>
                <tr>
                    <td>Keterangan</td>
                    <td><textarea name="keterangan"></textarea></td>
                </tr>
        </table>
        <br>
        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php"><button type="button">Batal</button></a>
        </form>
    </div>

</body>

</html>