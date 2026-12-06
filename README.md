# Aplikasi Kasir Minimarket

Aplikasi Kasir Minimarket merupakan bagian dari project **Project Web II**. Aplikasi ini dibuat menggunakan PHP dan MySQL untuk mengelola data barang serta mencatat transaksi penjualan minimarket.

## Fitur

- Menampilkan daftar barang beserta kode, nama, harga, dan stok.
- Menambahkan barang baru.
- Memvalidasi data barang yang dimasukkan.
- Memilih barang untuk transaksi penjualan.
- Memvalidasi jumlah pembelian dan ketersediaan stok.
- Menghitung total pembayaran dan uang kembalian.
- Menyimpan transaksi dan detail transaksi.
- Mengurangi stok barang secara otomatis setelah transaksi berhasil.
- Menggunakan transaksi database agar perubahan data dapat dibatalkan jika proses gagal.

## Teknologi

- PHP
- MySQL / MariaDB
- HTML
- CSS
- XAMPP

## Struktur Folder

```text
kasir_minimarket/
├── database.sql
├── index.php
├── koneksi.php
├── tambah_barang.php
└── transaksi.php
```

## Persyaratan

- XAMPP (Apache dan MySQL aktif)
- PHP dengan ekstensi MySQLi
- MySQL atau MariaDB
- Browser web

## Cara Menjalankan

1. Clone repository:

   ```bash
   git clone https://github.com/florentinalubis/Project-Web-II.git
   ```

2. Masuk ke folder project:

   ```bash
   cd Project-Web-II
   ```

3. Pindah ke branch aplikasi kasir:

   ```bash
   git switch kasir_minimarket
   ```

4. Pastikan folder `kasir_minimarket` berada di dalam direktori `htdocs` XAMPP.
5. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
6. Buat database MySQL bernama `db_minimarket`.
7. Siapkan tabel `barang`, `penjualan`, dan `detail_penjualan sesuai kolom yang digunakan oleh file PHP.
8. Buka aplikasi melalui browser:

   ```text
   http://localhost/Project-Web-II/kasir_minimarket/
   ```

## Konfigurasi Database

Pengaturan koneksi terdapat pada file `koneksi.php`. Konfigurasi bawaan menggunakan:

- Host: `localhost`
- Username: `root`
- Password: kosong (default XAMPP)
- Database: `db_minimarket`

Sesuaikan konfigurasi tersebut dengan pengaturan MySQL di komputer masing-masing.

> **Catatan database:** File `database.sql` pada branch ini belum berisi struktur tabel. Database dan tabel yang diperlukan harus dibuat terlebih dahulu sebelum aplikasi dijalankan.

## Alur Transaksi

1. Pengguna memilih barang dan memasukkan jumlah pembelian.
2. Sistem memeriksa barang serta ketersediaan stok.
3. Sistem menghitung total belanja dan memvalidasi pembayaran.
4. Jika transaksi berhasil, data penjualan dan detailnya disimpan.
5. Stok barang diperbarui dan sistem menghitung uang kembalian.

## Pengembang

**Nama        :** Florentina Lubis
**NIM         :** 253303621213
**Mata Kuliah :** Project Web II
**Repository  :** https://github.com/florentinalubis/Project-Web-II
