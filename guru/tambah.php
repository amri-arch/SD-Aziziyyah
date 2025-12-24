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

if(isset($_POST['simpan'])){
    mysqli_query($koneksi, "
        insert into guru (nip, nama_guru, jenis_kelamin, jabatan, username, password) values(
            '$_POST[nip]',
            '$_POST[nama_guru]',
            '$_POST[jenis_kelamin]',
            '$_POST[jabatan]',
            '$_POST[username]',
            md5('$_POST[password]')
        )
    ");
    header("location:index.php");
}
?>

<div class="content">
<h2>Tambah Guru</h2>

<form method="post">
<table class="form-table">
    <tr>
        <td>NIP</td>
        <td>:</td>
        <td><input type="text" name="nip"></td>
    </tr>
    <tr>
        <td>Nama Guru</td>
        <td>:</td>
        <td><input type="text" name="nama_guru"></td>
    </tr>
    <tr>
        <td>Jenis Kelamin</td>
        <td>:</td>
        <td>
            <select name="jenis_kelamin">
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Jabatan</td>
        <td>:</td>
        <td>
            <select name="jabatan">
                <option value="Guru Mapel">Guru Mapel</option>
                <option value="Guru BK">Guru BK</option>
                <option value="Wali Kelas">Wali Kelas</option>
                <option value="Admin">Admin</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Username</td>
        <td>:</td>
        <td><input type="text" name="username"></td>
    </tr>
    <tr>
        <td>Password</td>
        <td>:</td>
        <td><input type="password" name="password"></td>
    </tr>
    <tr>
        <td colspan="3">
            <button name="simpan">Simpan</button>
            <a href="index.php"><button type="button">Batal</button></a>
        </td>
    </tr>
</table>
</form>
</div>

