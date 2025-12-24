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

$data = mysqli_query($koneksi, "select * from guru");
?>

<div class="content">
    <div class="page-header">
        <h2>Data Guru</h2>
        <a href="tambah.php"><button>Tambah Guru</button></a>
    </div>

<table>
<tr>
    <th>No</th>
    <th>NIP</th>
    <th>Nama Guru</th>
    <th>JK</th>
    <th>Jabatan</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($g=mysqli_fetch_array($data)){ ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $g['nip'] ?></td>
    <td><?= $g['nama_guru'] ?></td>
    <td><?= $g['jenis_kelamin'] ?></td>
    <td><?= $g['jabatan'] ?></td>
    <td>
        <a href="edit.php?id=<?= $g['id_guru'] ?>">Edit</a>
        <a href="hapus.php?id=<?= $g['id_guru'] ?>" class="btn-hapus">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>
</div>
