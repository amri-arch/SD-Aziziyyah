<?php
session_start();
include "../config/koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$login = mysqli_query($koneksi, "
    SELECT * FROM guru 
    WHERE username='$username' AND password='$password'
");

$cek = mysqli_num_rows($login);

if ($cek > 0) {
    $data = mysqli_fetch_assoc($login);

    $_SESSION['login']     = true;
    $_SESSION['id_guru']   = $data['id_guru'];
    $_SESSION['nama_guru'] = $data['nama_guru'];
    $_SESSION['jabatan']   = $data['jabatan'];

    header("location:../index.php");
} else {
    header("location:login.php?error=1");
}
