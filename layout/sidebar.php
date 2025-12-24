<div class="sidebar">
    <div class="user-profile" style="text-align: center; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <img src="/sd_aziziyyah/assets/logo.png" alt="Profile" style="width: 60px; height: 60px; object-fit: contain; margin-bottom: 10px; background: white; border-radius: 50%; padding: 5px;">
        <h4 style="margin: 0; color: white; font-size: 16px;"><?= $_SESSION['nama_guru'] ?? 'User' ?></h4>
        <small style="color: #B3E5FC; font-size: 13px;"><?= $_SESSION['jabatan'] ?? 'Guest' ?></small>
    </div>
    
    <h3>MENU</h3>

    <a href="/sd_aziziyyah/index.php">Dashboard</a>

    <p>Data</p>
    <?php if ($_SESSION['jabatan'] == 'Admin') { ?>
        <a href="/sd_aziziyyah/kelas/index.php">Data Kelas</a>
    <?php } ?>
    
    <a href="/sd_aziziyyah/siswa/index.php">Data Siswa</a>

    <?php if ($_SESSION['jabatan'] == 'Admin') { ?>
        <a href="/sd_aziziyyah/guru/index.php">Data Guru</a>
    <?php } ?>

    <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Guru BK'])) { ?>
        <a href="/sd_aziziyyah/jenis_pelanggaran/index.php">Jenis Pelanggaran</a>
    <?php } ?>

    <p>Kedisiplinan Siswa</p>
    <a href="/sd_aziziyyah/absensi/index.php">Absensi</a>
    
    <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Guru BK', 'Wali Kelas'])) { ?>
        <a href="/sd_aziziyyah/absensi/rekap_siswa.php">Rekap Absensi Siswa</a>
    <?php } ?>
    
    <?php if (in_array($_SESSION['jabatan'], ['Admin', 'Guru BK', 'Wali Kelas', 'Guru Mapel'])) { ?>
        <a href="/sd_aziziyyah/pelanggaran/index.php">Pelanggaran</a>
    <?php } ?>

    <p>
        <a href="/sd_aziziyyah/auth/logout.php">Logout</a>
    </p>
</div>