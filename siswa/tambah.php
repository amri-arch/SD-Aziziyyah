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
$kelas = mysqli_query($koneksi, "select * from kelas");

if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "
        insert into siswa (nis, nama_siswa, jenis_kelamin, id_kelas)
        values (
            '$_POST[nis]',
            '$_POST[nama_siswa]',
            '$_POST[jk]',
            '$_POST[id_kelas]'
        )
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Tambah Siswa</h2>

    <form method="post">
        <input type="text" name="nis" placeholder="NIS" required><br><br>

        <input type="text" name="nama_siswa" placeholder="Nama Siswa" required><br><br>

        <select name="jk" required>
            <option value="">- Jenis Kelamin -</option>
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
        </select><br><br>

        <select name="id_kelas" required>
            <option value="">- Pilih Kelas -</option>
            <?php while($k=mysqli_fetch_array($kelas)){ ?>
                <option value="<?= $k['id_kelas'] ?>">
                    <?= $k['nama_kelas'] ?>
                </option>
            <?php } ?>
        </select><br><br>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php"><button type="button">Batal</button></a>
    </form>
</div>

</body>
</html>
