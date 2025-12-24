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

$g = mysqli_fetch_array(mysqli_query(
    $koneksi,
    "select * from guru where id_guru='$_GET[id]'"
));

if (isset($_POST['update'])) {
    mysqli_query($koneksi, "
        update guru set
        nip='$_POST[nip]',
        nama_guru='$_POST[nama_guru]',
        jenis_kelamin='$_POST[jenis_kelamin]',
        jabatan='$_POST[jabatan]'
        where id_guru='$_GET[id]'
    ");
    header("location:index.php");
}
?>

<div class="content">
    <h2>Edit Guru</h2>

    <form method="post">
        <table class="form-table">

            <tr>
                <td>NIP</td>
                <td>:</td>
                <td>
                    <input type="text" name="nip" value="<?= $g['nip'] ?>">
                </td>
            </tr>

            <tr>
                <td>Nama Guru</td>
                <td>:</td>
                <td>
                    <input type="text" name="nama_guru" value="<?= $g['nama_guru'] ?>">
                </td>
            </tr>

            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>
                    <select name="jenis_kelamin">
                        <option value="Laki-laki" <?= $g['jenis_kelamin'] == "Laki-laki" ? "selected" : "" ?>>
                            Laki-laki
                        </option>
                        <option value="Perempuan" <?= $g['jenis_kelamin'] == "Perempuan" ? "selected" : "" ?>>
                            Perempuan
                        </option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>
                    <select name="jabatan">
                        <option value="Guru Mapel" <?= $g['jabatan'] == "Guru Mapel" ? "selected" : "" ?>>
                            Guru Mapel
                        </option>
                        <option value="Guru BK" <?= $g['jabatan'] == "Guru BK" ? "selected" : "" ?>>
                            Guru BK
                        </option>
                        <option value="Wali Kelas" <?= $g['jabatan'] == "Wali Kelas" ? "selected" : "" ?>>
                            Wali Kelas
                        </option>
                        <option value="Admin" <?= $g['jabatan'] == "Admin" ? "selected" : "" ?>>
                            Admin
                        </option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Username</td>
                <td>:</td>
                <td>
                    <input type="text" name="username" value="<?= $g['username'] ?>" readonly>
                </td>
            </tr>


            <tr>
                <td colspan="3">
                    <button name="update">Update</button>
                    <a href="index.php"><button type="button">Batal</button></a>
                </td>
            </tr>

        </table>
    </form>
</div>