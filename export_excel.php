<?php
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=rekap_absensi_siswa.xls");

include "config/koneksi.php";

$id_kelas = $_GET['id_kelas'] ?? '';

// filter kelas
$where = "";
if ($id_kelas != '') {
    $where = "WHERE k.id_kelas='$id_kelas'";
}
?>

<style>
    body { font-family: sans-serif; }
    table { width: 100%; border-collapse: collapse; }
    table, th, td { border: 1px solid black; }
    th { background-color: #4f81bd; color: white; text-align: center; }
    h3 { text-align: center; }
</style>

<h3>DATA REKAP ABSENSI SISWA</h3>
<br>

<table border="1">
    <tr>
        <th style="background-color:#4f81bd; color:#ffffff;">No</th>
        <th style="background-color:#4f81bd; color:#ffffff;">Nama Siswa</th>
        <th style="background-color:#4f81bd; color:#ffffff;">Kelas</th>
        <th style="background-color:#4f81bd; color:#ffffff;">Hadir</th>
        <th style="background-color:#4f81bd; color:#ffffff;">Izin</th>
        <th style="background-color:#4f81bd; color:#ffffff;">Sakit</th>
        <th style="background-color:#4f81bd; color:#ffffff;">Alpa</th>
    </tr>

<?php
$no = 1;
$query = mysqli_query($koneksi, "
    SELECT 
        s.nama_siswa,
        k.nama_kelas,
        SUM(IF(a.status='Hadir', 1, 0)) AS hadir,
        SUM(IF(a.status='Izin', 1, 0)) AS izin,
        SUM(IF(a.status='Sakit', 1, 0)) AS sakit,
        SUM(IF(a.status='Alpa', 1, 0)) AS alpha
    FROM siswa s
    JOIN kelas k ON s.id_kelas = k.id_kelas
    LEFT JOIN absensi a ON s.id_siswa = a.id_siswa
    $where
    GROUP BY s.id_siswa
    ORDER BY k.nama_kelas ASC, s.nama_siswa ASC
");

while ($data = mysqli_fetch_assoc($query)) {
?>
<tr>
    <td style="text-align: center;"><?= $no++ ?></td>
    <td><?= $data['nama_siswa'] ?></td>
    <td style="text-align: center;"><?= $data['nama_kelas'] ?></td>
    <td style="text-align: center;"><?= $data['hadir'] ?></td>
    <td style="text-align: center;"><?= $data['izin'] ?></td>
    <td style="text-align: center;"><?= $data['sakit'] ?></td>
    <td style="text-align: center;"><?= $data['alpha'] ?></td>
</tr>
<?php } ?>
</table>
