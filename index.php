<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
}


include "config/koneksi.php";
include "config/config.php";
$siswa_bermasalah = mysqli_query($koneksi, "
    select nama_siswa, total_poin
    from siswa
    where total_poin >= 50
    order by total_poin desc
");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <?php include "layout/sidebar.php"; ?>

    <div class="content">
        <h2>Dashboard</h2>
        <p>Selamat datang, <b><?= $_SESSION['nama_guru'] ?></b> (<?= $_SESSION['jabatan'] ?>). <br>Selamat bekerja di Sistem Informasi Absensi & Pelanggaran Siswa.</p>

        <h3>Daftar Siswa Bermasalah</h3>

        <?php if (mysqli_num_rows($siswa_bermasalah) > 0) { ?>
            <table>
                <tr>
                    <th>Nama Siswa</th>
                    <th>Total Poin</th>
                    <th>Status</th>
                </tr>
                <?php while ($s = mysqli_fetch_array($siswa_bermasalah)) { ?>
                    <tr>
                        <td><?= $s['nama_siswa'] ?></td>
                        <td><?= $s['total_poin'] ?></td>
                        <td>
                            <?php
                            if ($s['total_poin'] >= BATAS_POIN_ORTU) {
                                echo "<b style='color:red'>Panggil Orang Tua</b>";
                            } elseif ($s['total_poin'] >= BATAS_POIN_BK) {
                                echo "<b style='color:orange'>Dipanggil BK</b>";
                            }
                            ?>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        <?php } else { ?>
            <p><i>Belum ada siswa melebihi batas poin</i></p>
        <?php } ?>
    </div>
</body>

</html>