<?php
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindah();
}

$no_induk = strtoupper(trim($_POST["no_induk"] ?? ""));
$nama = trim($_POST["nama"] ?? "");
$jabatan = trim($_POST["jabatan"] ?? "");

$gaji = filter_var(
    $_POST["gaji_pokok"] ?? null,
    FILTER_VALIDATE_FLOAT
);

$tunjangan = filter_var(
    $_POST["tunjangan"] ?? null,
    FILTER_VALIDATE_FLOAT
);

if (
    $no_induk === "" ||
    $nama === "" ||
    $jabatan === "" ||
    $gaji === false ||
    $tunjangan === false ||
    $gaji <= 0 ||
    $tunjangan < 0
) {
    pesan(
        "error",
        "Data belum lengkap atau nominal gaji tidak valid. Periksa kembali isian."
    );
    pindah();
}

try {

    $stmt = $conn->prepare(
        "INSERT INTO karyawan
        (no_induk, nama, jabatan, gaji_pokok, tunjangan)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssdd",
        $no_induk,
        $nama,
        $jabatan,
        $gaji,
        $tunjangan
    );

    $stmt->execute();

    pesan(
        "success",
        "Data karyawan berhasil ditambahkan."
    );

} catch (mysqli_sql_exception $ex) {

    if ($ex->getCode() == 1062) {

        pesan(
            "warning",
            "Nomor induk karyawan sudah terdaftar. Gunakan nomor induk yang berbeda. Nama yang sama tetap boleh jika nomor induknya berbeda."
        );

    } else {

        pesan(
            "error",
            "Data karyawan gagal disimpan. Periksa kembali database."
        );
    }
}

pindah();
?>