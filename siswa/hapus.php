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

mysqli_query($koneksi, "delete from siswa where id_siswa='$id'");
header("location:index.php");
