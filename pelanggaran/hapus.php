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

$id     = $_GET['id'];
$poin   = $_GET['poin'];
$siswa  = $_GET['siswa'];

mysqli_query($koneksi, "delete from pelanggaran where id_pelanggaran='$id'");

mysqli_query($koneksi, "
    update siswa set total_poin = total_poin - $poin
    where id_siswa='$siswa'
");

header("location:index.php");
