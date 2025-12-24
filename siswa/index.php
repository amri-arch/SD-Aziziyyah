<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:../auth/login.php");
    exit;
}
if (!in_array($_SESSION['jabatan'], ['Admin','Wali Kelas','Guru Mapel','Guru BK'])) {
    header("location:../index.php");
    exit;
}

include "../config/koneksi.php";
include "../layout/header.php";
include "../layout/sidebar.php";

$id_kelas = $_GET['id_kelas'] ?? '';

// dropdown kelas
$data_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas ASC");

// query siswa
$query = "
    SELECT siswa.*, kelas.nama_kelas
    FROM siswa
    LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas
";

if ($id_kelas != '') {
    $query .= " WHERE siswa.id_kelas='$id_kelas'";
}

$query .= " ORDER BY kelas.nama_kelas, siswa.nama_siswa ASC";
$data = mysqli_query($koneksi, $query);
?>

<div class="content">
    <div class="page-header">
        <h2>Data Siswa</h2>
        <a href="tambah.php"><button>Tambah Siswa</button></a>
    </div>

    <!-- FILTER KELAS -->

    <!-- FILTER KELAS -->
    <form method="get">
        <label>Pilih Kelas</label>
        <select name="id_kelas" onchange="this.form.submit()">
            <option value="">-- Semua Kelas --</option>
            <?php while ($k = mysqli_fetch_assoc($data_kelas)) { ?>
                <option value="<?= $k['id_kelas']; ?>"
                    <?= ($id_kelas == $k['id_kelas']) ? 'selected' : ''; ?>>
                    <?= $k['nama_kelas']; ?>
                </option>
            <?php } ?>
        </select>
    </form>

    <br>

    <table>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>JK</th>
            <th>Kelas</th>
            <th>Poin</th>
            <th>Aksi</th>
            <th>Status</th>
        </tr>

        <?php $no = 1; while ($d = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d['nis'] ?></td>
            <td><?= $d['nama_siswa'] ?></td>
            <td><?= $d['jenis_kelamin'] ?></td>
            <td><?= $d['nama_kelas'] ?></td>
            <td><?= $d['total_poin'] ?></td>
            <td>
                <?php if ($_SESSION['jabatan'] == 'Admin') { ?>
                    <a href="edit.php?id=<?= $d['id_siswa'] ?>">Edit</a> |
                    <a href="hapus.php?id=<?= $d['id_siswa'] ?>" class="btn-hapus">Hapus</a>
                <?php } ?>
            </td>
            <td>
                <?php
                if ($d['total_poin'] >= 100) {
                    echo "<b style='color:red'>Panggil Orang Tua</b>";
                } elseif ($d['total_poin'] >= 50) {
                    echo "<b style='color:orange'>Dipanggil BK</b>";
                } else {
                    echo "Aman";
                }
                ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
