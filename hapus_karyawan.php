<?php
require "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindah();
}

$id = filter_var(
    $_POST["id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id) {

    pesan("error", "ID karyawan tidak valid.");

    pindah();
}

try {

    $stmt = $conn->prepare(
        "DELETE FROM karyawan WHERE id = ?"
    );

    $stmt->bind_param("i", $id);

    $stmt->execute();

    pesan(
        $stmt->affected_rows ? "success" : "warning",
        $stmt->affected_rows
            ? "Data karyawan berhasil dihapus."
            : "Data karyawan tidak ditemukan."
    );

} catch (mysqli_sql_exception $ex) {

    if ($ex->getCode() == 1451) {

        pesan(
            "warning",
            "Karyawan tidak dapat dihapus karena sudah memiliki riwayat penggajian."
        );

    } else {

        pesan(
            "error",
            "Data karyawan gagal dihapus."
        );
    }
}

pindah();
?>