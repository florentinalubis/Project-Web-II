<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_penggajian";

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    exit("Koneksi database gagal. Pastikan MySQL XAMPP aktif dan database db_penggajian sudah dibuat.");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

function rupiah($angka) {
    return "Rp " . number_format(
        (float)$angka,
        0,
        ",",
        "."
    );
}

function pesan($jenis, $isi) {
    $_SESSION["flash"] = [
        "jenis" => $jenis,
        "isi" => $isi
    ];
}

function pindah($url = "index.php") {
    header("Location: " . $url);
    exit;
}
?>