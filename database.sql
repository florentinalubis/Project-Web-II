CREATE DATABASE IF NOT EXISTS db_penggajian
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_penggajian;

CREATE TABLE IF NOT EXISTS karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_induk VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(80) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL DEFAULT 0,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS penggajian (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    periode CHAR(7) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL,
    tunjangan DECIMAL(15,2) NOT NULL,
    potongan DECIMAL(15,2) NOT NULL DEFAULT 0,
    gaji_bersih DECIMAL(15,2) NOT NULL,

    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_penggajian_karyawan
    FOREIGN KEY (karyawan_id)
    REFERENCES karyawan(id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

    CONSTRAINT unik_gaji_per_bulan
    UNIQUE (karyawan_id, periode)
) ENGINE=InnoDB;

INSERT IGNORE INTO karyawan
(no_induk, nama, jabatan, gaji_pokok, tunjangan)
VALUES
('KRY001', 'Natasya Putri', 'Manager', 7000000, 1500000),
('KRY002', 'Angkasa Saputra', 'Staff Administrasi', 4000000, 520000),
('KRY003', 'Citra Luvi', 'Kasir', 3500000, 320000);