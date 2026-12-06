
<?php
require "koneksi.php";

// Mengatur zona waktu Indonesia
date_default_timezone_set("Asia/Jakarta");

// Memastikan data dikirim melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindah();
}

// Mengambil ID karyawan
$id = filter_var(
    $_POST["karyawan_id"] ?? null,
    FILTER_VALIDATE_INT
);

// Mengambil tanggal penggajian
$tanggal = $_POST["tanggal"] ?? "";

// Mengambil potongan gaji
$potongan = filter_var(
    $_POST["potongan"] ?? null,
    FILTER_VALIDATE_FLOAT
);

// Validasi tanggal
$dt = DateTime::createFromFormat("!Y-m-d", $tanggal);

// Memeriksa kelengkapan data
if (
    !$id ||
    !$dt ||
    $dt->format("Y-m-d") !== $tanggal ||
    $potongan === false ||
    $potongan < 0
) {
    pesan(
        "error",
        "Data penggajian tidak valid. Periksa karyawan, tanggal, dan potongan."
    );

    pindah();
}

// ======================================
// VALIDASI BULAN PENGGAJIAN
// ======================================

// Mengambil bulan dan tahun sekarang
$bulanSekarang = date("Y-m");

// Mengambil bulan dan tahun penggajian
$bulanPenggajian = $dt->format("Y-m");

// Menolak penggajian bulan mendatang
if ($bulanPenggajian > $bulanSekarang) {

    pesan(
        "warning",
        "Penggajian untuk bulan " .
        $dt->format("m/Y") .
        " belum dapat diproses karena bulan tersebut belum tiba."
    );

    pindah();
}

// ======================================
// PROSES PENGGAJIAN
// ======================================

try {

    $conn->begin_transaction();

    // Mengambil data karyawan
    $stmt = $conn->prepare(
        "SELECT no_induk, nama, gaji_pokok, tunjangan
        FROM karyawan
        WHERE id = ?
        FOR UPDATE"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $karyawan = $stmt->get_result()->fetch_assoc();

    // Memeriksa karyawan
    if (!$karyawan) {

        $conn->rollback();

        pesan(
            "error",
            "Karyawan tidak ditemukan. Silakan pilih karyawan yang tersedia."
        );

        pindah();
    }

    // Mengambil gaji pokok dan tunjangan
    $gaji = (float)$karyawan["gaji_pokok"];
    $tunjangan = (float)$karyawan["tunjangan"];

    // Memeriksa potongan
    if ($potongan > $gaji + $tunjangan) {

        $conn->rollback();

        pesan(
            "warning",
            "Potongan tidak boleh lebih besar dari total gaji pokok dan tunjangan."
        );

        pindah();
    }

    // Mengambil periode penggajian
    $periode = substr($tanggal, 0, 7);

    // Menghitung gaji bersih
    $bersih = $gaji + $tunjangan - $potongan;

    // Menyimpan transaksi penggajian
    $simpan = $conn->prepare(
        "INSERT INTO penggajian
        (
            karyawan_id,
            tanggal,
            periode,
            gaji_pokok,
            tunjangan,
            potongan,
            gaji_bersih
        )
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $simpan->bind_param(
        "issdddd",
        $id,
        $tanggal,
        $periode,
        $gaji,
        $tunjangan,
        $potongan,
        $bersih
    );

    $simpan->execute();

    // Menyimpan transaksi
    $conn->commit();

    pesan(
        "success",
        "Penggajian " .
        $karyawan["nama"] .
        " (" .
        $karyawan["no_induk"] .
        ") berhasil disimpan. Gaji bersih: " .
        rupiah($bersih)
    );

} catch (mysqli_sql_exception $ex) {

    $conn->rollback();

    // Memeriksa penggajian ganda
    if ($ex->getCode() == 1062) {

        pesan(
            "warning",
            "Gaji karyawan ini sudah diproses untuk bulan tersebut. Satu karyawan hanya boleh menerima satu transaksi gaji dalam satu bulan."
        );

    } else {

        pesan(
            "error",
            "Penggajian gagal disimpan. Silakan periksa data dan koneksi database."
        );
    }
}

// Kembali ke halaman utama
pindah();

?>
