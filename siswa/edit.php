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
$id = $_GET['id'];

$siswa = mysqli_fetch_array(
    mysqli_query($koneksi, "select * from siswa where id_siswa='$id'")
);

$kelas = mysqli_query($koneksi, "select * from kelas");

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "
        update siswa set
        nis='$_POST[nis]',
        nama_siswa='$_POST[nama_siswa]',
        jenis_kelamin='$_POST[jk]',
        id_kelas='$_POST[id_kelas]'
        where id_siswa='$id'
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="content">
    <h2>Edit Siswa</h2>

    <form method="post">
        <input type="text" name="nis" value="<?= $siswa['nis'] ?>" required><br><br>

        <input type="text" name="nama_siswa"
               value="<?= $siswa['nama_siswa'] ?>" required><br><br>

        <select name="jk" required>
            <option value="L" <?= $siswa['jenis_kelamin']=='L'?'selected':'' ?>>Laki-laki</option>
            <option value="P" <?= $siswa['jenis_kelamin']=='P'?'selected':'' ?>>Perempuan</option>
        </select><br><br>

        <select name="id_kelas" required>
            <?php while($k=mysqli_fetch_array($kelas)){ ?>
                <option value="<?= $k['id_kelas'] ?>"
                    <?= $siswa['id_kelas']==$k['id_kelas']?'selected':'' ?>>
                    <?= $k['nama_kelas'] ?>
                </option>
            <?php } ?>
        </select><br><br>

        <button type="submit" name="update">Update</button>
        <a href="index.php">Batal</a>
    </form>
</div>

</body>
</html>
