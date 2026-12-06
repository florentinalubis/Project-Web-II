
<?php
require_once 'koneksi.php';

// Menghitung total karyawan
$totalKaryawan = $conn->query(
    "SELECT COUNT(*) AS total FROM karyawan"
)->fetch_assoc()['total'];

// Menghitung total gaji bulan ini
$totalGaji = $conn->query("
    SELECT COALESCE(SUM(gaji_bersih), 0) AS total
    FROM penggajian
    WHERE periode = DATE_FORMAT(CURDATE(), '%Y-%m')
")->fetch_assoc()['total'];

// Menghitung transaksi bulan ini
$totalTransaksi = $conn->query("
    SELECT COUNT(*) AS total
    FROM penggajian
    WHERE periode = DATE_FORMAT(CURDATE(), '%Y-%m')
")->fetch_assoc()['total'];

// Mengambil data karyawan
$karyawan = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

// Mengambil pilihan karyawan untuk penggajian
$pilihan = $conn->query(
    "SELECT * FROM karyawan ORDER BY nama ASC"
);

// Mengambil riwayat penggajian
$riwayat = $conn->query("
    SELECT p.*, k.no_induk, k.nama, k.jabatan
    FROM penggajian p
    JOIN karyawan k ON p.karyawan_id = k.id
    ORDER BY p.tanggal DESC, p.id DESC
    LIMIT 100
");

// Mengambil notifikasi
$pesan = $_SESSION['pesan'] ?? '';
$tipe = $_SESSION['tipe'] ?? 'success';

unset($_SESSION['pesan'], $_SESSION['tipe']);

// Fungsi keamanan output HTML
function h($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PayFlow - Sistem Penggajian</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="app">

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <!-- LOGO -->
        <div class="brand">

            <div class="brand-icon">P</div>

            <div>
                <strong>PayFlow</strong>
                <small>PAYROLL SYSTEM</small>
            </div>

        </div>

        <!-- MENU -->
        <div class="menu-label">
            MENU UTAMA
        </div>

        <nav class="navigation">

            <a href="#dashboard" class="nav-link active">
                <span>⌂</span>
                Dashboard
            </a>

            <a href="#karyawan" class="nav-link">
                <span>♙</span>
                Data Karyawan
            </a>

            <a href="#tambah" class="nav-link">
                <span>＋</span>
                Tambah Karyawan
            </a>

            <a href="#penggajian" class="nav-link">
                <span>▤</span>
                Penggajian
            </a>

            <a href="#riwayat" class="nav-link">
                <span>◷</span>
                Riwayat Gaji
            </a>

        </nav>

        <!-- BAGIAN BAWAH SIDEBAR -->
        <div class="sidebar-bottom">

            <!-- STATUS SISTEM -->
            <div class="help-card system-card">

                <div class="system-status">
                    <span class="status-dot"></span>
                    SYSTEM ACTIVE
                </div>

                <div class="system-icon">
                    ✦
                </div>

                <strong>Payroll Management</strong>

                <p>
                    Sistem informasi pengelolaan data
                    dan penggajian karyawan.
                </p>

                <div class="system-version">
                    PAYFLOW • VERSION 1.0
                </div>

            </div>

            <!-- PROFIL ADMIN -->
            <div class="profile">

                <div class="avatar">A</div>

                <div>
                    <strong>Administrator</strong>
                    <small>Admin Payroll</small>
                </div>

            </div>

        </div>

    </aside>


    <!-- ================= KONTEN UTAMA ================= -->

    <main class="main-content" id="dashboard">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="breadcrumb">
                Pages / <strong>Dashboard</strong>
            </div>

            <div class="top-actions">

                <div class="search-box">

                    <span>⌕</span>

                    <input
                        type="search"
                        id="searchTable"
                        placeholder="Cari karyawan..."
                    >

                </div>

                <div class="top-avatar">
                    A
                </div>

            </div>

        </header>


        <div class="content">

            <!-- ================= NOTIFIKASI ================= -->

            <?php if ($pesan): ?>

                <div class="alert alert-<?= h($tipe); ?>">
                    <?= h($pesan); ?>
                </div>

            <?php endif; ?>


            <!-- ================= SELAMAT DATANG ================= -->

            <section class="welcome">

                <div>

                    <span class="eyebrow">
                        PAYROLL OVERVIEW
                    </span>

                    <h1>
                        Selamat datang, Administrator! 👋
                    </h1>

                    <p>
                        Berikut ringkasan pengelolaan
                        penggajian karyawan.
                    </p>

                </div>

                <div class="date-box">

                    <span>HARI INI</span>

                    <strong>
                        <?= date('d M Y'); ?>
                    </strong>

                </div>

            </section>


            <!-- ================= STATISTIK ================= -->

            <section class="stats">

                <!-- TOTAL KARYAWAN -->
                <div class="stat-card purple">

                    <div class="stat-top">

                        <span>Total Karyawan</span>

                        <div class="stat-icon">
                            ♙
                        </div>

                    </div>

                    <h2>
                        <?= number_format($totalKaryawan); ?>
                    </h2>

                    <p>
                        Jumlah karyawan terdaftar
                    </p>

                </div>


                <!-- TOTAL GAJI -->
                <div class="stat-card pink">

                    <div class="stat-top">

                        <span>Total Gaji Bulan Ini</span>

                        <div class="stat-icon">
                            Rp
                        </div>

                    </div>

                    <h2>
                        <?= rupiah($totalGaji); ?>
                    </h2>

                    <p>
                        Total gaji yang telah diproses
                    </p>

                </div>


                <!-- TRANSAKSI -->
                <div class="stat-card blue">

                    <div class="stat-top">

                        <span>Transaksi Bulan Ini</span>

                        <div class="stat-icon">
                            ▤
                        </div>

                    </div>

                    <h2>
                        <?= number_format($totalTransaksi); ?>
                    </h2>

                    <p>
                        Transaksi penggajian berhasil
                    </p>

                </div>

            </section>


            <!-- ================= QUICK ACTION ================= -->

            <section class="quick-actions">

                <div>

                    <span class="eyebrow">
                        QUICK ACTIONS
                    </span>

                    <h2>
                        Kelola Penggajian
                    </h2>

                    <p>
                        Pilih aktivitas yang ingin kamu lakukan.
                    </p>

                </div>

                <div class="action-buttons">

                    <a href="#tambah"
                       class="action-button primary">

                        ＋ Tambah Karyawan

                    </a>

                    <a href="#penggajian"
                       class="action-button secondary">

                        ▤ Proses Gaji

                    </a>

                </div>

            </section>


            <!-- ================= TAMBAH KARYAWAN ================= -->

            <section class="panel" id="tambah">

                <div class="panel-heading">

                    <div>

                        <span class="eyebrow">
                            EMPLOYEE MANAGEMENT
                        </span>

                        <h2>
                            Tambah Karyawan
                        </h2>

                        <p>
                            Masukkan informasi karyawan baru.
                        </p>

                    </div>

                    <div class="panel-symbol">
                        ♙
                    </div>

                </div>


                <form action="tambah_karyawan.php"
                      method="POST">

                    <div class="form-grid">

                        <!-- NOMOR INDUK -->
                        <div class="form-group">

                            <label>
                                Nomor Induk Karyawan
                            </label>

                            <input
                                type="text"
                                name="no_induk"
                                placeholder="Contoh: KRY001"
                                required
                            >

                        </div>


                        <!-- NAMA -->
                        <div class="form-group">

                            <label>
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                placeholder="Masukkan nama karyawan"
                                required
                            >

                        </div>


                        <!-- JABATAN DROPDOWN -->
                        <div class="form-group">

                            <label>
                                Jabatan
                            </label>

                            <select name="jabatan" required>

                                <option value="">
                                    -- Pilih Jabatan --
                                </option>

                                <option value="Direktur">
                                    Direktur
                                </option>

                                <option value="Manager">
                                    Manager
                                </option>

                                <option value="Supervisor">
                                    Supervisor
                                </option>

                                <option value="HRD">
                                    HRD
                                </option>

                                <option value="Staff Administrasi">
                                    Staff Administrasi
                                </option>

                                <option value="Staff Keuangan">
                                    Staff Keuangan
                                </option>

                                <option value="Staff Marketing">
                                    Staff Marketing
                                </option>

                                <option value="Staff IT">
                                    Staff IT
                                </option>

                                <option value="Staff Operasional">
                                    Staff Operasional
                                </option>

                                <option value="Customer Service">
                                    Customer Service
                                </option>

                                <option value="Kasir">
                                    Kasir
                                </option>

                                <option value="Lainnya">
                                    Lainnya
                                </option>

                            </select>

                        </div>


                        <!-- GAJI POKOK -->
                        <div class="form-group">

                            <label>
                                Gaji Pokok (Rp)
                            </label>

                            <input
                                type="number"
                                name="gaji_pokok"
                                min="0"
                                placeholder="Contoh: 5000000"
                                required
                            >

                        </div>


                        <!-- TUNJANGAN -->
                        <div class="form-group">

                            <label>
                                Tunjangan (Rp)
                            </label>

                            <input
                                type="number"
                                name="tunjangan"
                                min="0"
                                value="0"
                                required
                            >

                        </div>

                    </div>


                    <!-- TOMBOL -->
                    <div class="form-footer">

                        <button
                            type="reset"
                            class="btn-light"
                        >
                            Reset
                        </button>

                        <button
                            type="submit"
                            class="btn-primary"
                        >
                            ＋ Simpan Karyawan
                        </button>

                    </div>

                </form>

            </section>


            <!-- ================= PENGGAJIAN ================= -->

            <section class="panel" id="penggajian">

                <div class="panel-heading">

                    <div>

                        <span class="eyebrow">
                            PAYROLL PROCESS
                        </span>

                        <h2>
                            Proses Penggajian
                        </h2>

                        <p>
                            Pilih karyawan dan masukkan
                            detail pembayaran.
                        </p>

                    </div>

                    <div class="panel-symbol">
                        ▤
                    </div>

                </div>


                <form action="proses_gaji.php"
                      method="POST">

                    <div class="form-grid">

                        <!-- PILIH KARYAWAN -->
                        <div class="form-group">

                            <label>
                                Pilih Karyawan
                            </label>

                            <select name="karyawan_id" required>

                                <option value="">
                                    -- Pilih Karyawan --
                                </option>

                                <?php while ($k = $pilihan->fetch_assoc()): ?>

                                    <option value="<?= h($k['id']); ?>">

                                        <?= h($k['no_induk']); ?> -
                                        <?= h($k['nama']); ?>
                                        (<?= h($k['jabatan']); ?>)

                                    </option>

                                <?php endwhile; ?>

                            </select>

                        </div>


                        <!-- TANGGAL -->
                        <div class="form-group">

                            <label>
                                Tanggal Penggajian
                            </label>

                            <input
                                type="date"
                                name="tanggal"
                                value="<?= date('Y-m-d'); ?>"
                                required
                            >

                        </div>


                        <!-- POTONGAN -->
                        <div class="form-group">

                            <label>
                                Potongan Gaji (Rp)
                            </label>

                            <input
                                type="number"
                                name="potongan"
                                min="0"
                                value="0"
                                required
                            >

                        </div>

                    </div>


                    <div class="notice">

                        ⓘ Setiap karyawan hanya dapat menerima
                        satu kali gaji dalam satu bulan.

                    </div>


                    <div class="form-footer">

                        <button
                            type="submit"
                            class="btn-primary"
                        >
                            Proses Pembayaran →
                        </button>

                    </div>

                </form>

            </section>


            <!-- ================= DATA KARYAWAN ================= -->

            <section class="panel" id="karyawan">

                <div class="panel-heading">

                    <div>

                        <span class="eyebrow">
                            EMPLOYEE DIRECTORY
                        </span>

                        <h2>
                            Data Karyawan
                        </h2>

                        <p>
                            Daftar seluruh karyawan yang terdaftar.
                        </p>

                    </div>

                    <span class="count-badge">

                        <?= number_format($totalKaryawan); ?>
                        Karyawan

                    </span>

                </div>


                <div class="table-wrap">

                    <table id="employeeTable">

                        <thead>

                            <tr>

                                <th>No.</th>
                                <th>No. Induk</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Gaji Pokok</th>
                                <th>Tunjangan</th>
                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php $no = 1; ?>

                            <?php if ($karyawan->num_rows > 0): ?>

                                <?php while ($row = $karyawan->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <?= $no++; ?>
                                        </td>

                                        <td>

                                            <span class="id-badge">
                                                <?= h($row['no_induk']); ?>
                                            </span>

                                        </td>

                                        <td>

                                            <strong>
                                                <?= h($row['nama']); ?>
                                            </strong>

                                        </td>

                                        <td>
                                            <?= h($row['jabatan']); ?>
                                        </td>

                                        <td>
                                            <?= rupiah($row['gaji_pokok']); ?>
                                        </td>

                                        <td>
                                            <?= rupiah($row['tunjangan']); ?>
                                        </td>

                                        <td>

                                            <form
                                                action="hapus_karyawan.php"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus karyawan ini?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= h($row['id']); ?>"
                                                >

                                                <button
                                                    class="btn-delete"
                                                    type="submit"
                                                >
                                                    Hapus
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="7" class="empty">

                                        Belum ada data karyawan.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- ================= RIWAYAT GAJI ================= -->

            <section class="panel" id="riwayat">

                <div class="panel-heading">

                    <div>

                        <span class="eyebrow">
                            PAYROLL HISTORY
                        </span>

                        <h2>
                            Riwayat Penggajian
                        </h2>

                        <p>
                            Daftar transaksi pembayaran gaji karyawan.
                        </p>

                    </div>

                    <div class="panel-symbol">
                        ◷
                    </div>

                </div>


                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>

                                <th>No.</th>
                                <th>Tanggal</th>
                                <th>Periode</th>
                                <th>No. Induk</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Gaji Pokok</th>
                                <th>Tunjangan</th>
                                <th>Potongan</th>
                                <th>Gaji Bersih</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php $no = 1; ?>

                            <?php if ($riwayat->num_rows > 0): ?>

                                <?php while ($g = $riwayat->fetch_assoc()): ?>

                                    <tr>

                                        <td>
                                            <?= $no++; ?>
                                        </td>

                                        <td>
                                            <?= date(
                                                'd-m-Y',
                                                strtotime($g['tanggal'])
                                            ); ?>
                                        </td>

                                        <td>

                                            <span class="id-badge">
                                                <?= h($g['periode']); ?>
                                            </span>

                                        </td>

                                        <td>
                                            <?= h($g['no_induk']); ?>
                                        </td>

                                        <td>

                                            <strong>
                                                <?= h($g['nama']); ?>
                                            </strong>

                                        </td>

                                        <td>
                                            <?= h($g['jabatan']); ?>
                                        </td>

                                        <td>
                                            <?= rupiah($g['gaji_pokok']); ?>
                                        </td>

                                        <td>
                                            <?= rupiah($g['tunjangan']); ?>
                                        </td>

                                        <td>
                                            <?= rupiah($g['potongan']); ?>
                                        </td>

                                        <td class="salary">

                                            <?= rupiah($g['gaji_bersih']); ?>

                                        </td>

                                    </tr>

                                <?php endwhile; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="10" class="empty">

                                        Belum ada riwayat penggajian.

                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- ================= FOOTER ================= -->

            <footer class="footer">

                <span>
                    © <?= date('Y'); ?> PayFlow Payroll System
                </span>

                <span>
                    Made with care ♡
                </span>

            </footer>

        </div>

    </main>

</div>


<!-- ================= JAVASCRIPT PENCARIAN ================= -->

<script>

const searchInput = document.getElementById('searchTable');

searchInput.addEventListener('input', function () {

    const keyword = this.value.toLowerCase();

    const rows = document.querySelectorAll(
        '#employeeTable tbody tr'
    );

    rows.forEach(row => {

        row.style.display =
            row.textContent.toLowerCase().includes(keyword)
                ? ''
                : 'none';

    });

});

</script>

</body>
</html>
