# Aplikasi Penggajian Karyawan — PayFlow

# PayFlow 
PayFlow adalah aplikasi penggajian karyawan berbasis web yang dibuat sebagai bagian dari project Project Web II. Aplikasi ini menggunakan PHP dan MySQL untuk mengelola data karyawan serta mencatat proses pembayaran gaji.

# Fitur
•	Dashboard ringkasan jumlah karyawan.
•	Ringkasan total penggajian dan transaksi pada bulan berjalan.
•	Menambahkan data karyawan.
•	Menampilkan daftar karyawan.
•	Mencari karyawan melalui fitur pencarian.
•	Menghapus data karyawan.
•	Mencatat penggajian berdasarkan karyawan dan periode.
•	Menghitung gaji bersih dari gaji pokok, tunjangan, dan potongan.
•	Mencegah pencatatan gaji ganda untuk karyawan pada periode yang sama.
•	Menampilkan riwayat penggajian.

# Teknologi
•	PHP
•	MySQL / MariaDB
•	HTML
•	CSS
•	JavaScript
•	XAMPP

# Struktur Folder
penggajian/
├── database.sql
├── hapus_karyawan.php
├── index.php
├── koneksi.php
├── proses_gaji.php
├── style.css
└── tambah_karyawan.php

# Persyaratan

•	XAMPP (Apache dan MySQL aktif)
•	PHP dengan ekstensi MySQLi
•	MySQL atau MariaDB
•	Browser web

# Cara Menjalankan
1.	Clone repository:
git clone https://github.com/florentinalubis/Project-Web-II.git
2.	Masuk ke folder project:
cd Project-Web-II
3.	Pindah ke branch penggajian:
git switch penggajian
4.	Pastikan folder penggajian berada di dalam direktori htdocs XAMPP.
5.	Jalankan Apache dan MySQL melalui XAMPP Control Panel.
6.	Buka phpMyAdmin melalui http://localhost/phpmyadmin.
7.	Import file penggajian/database.sql untuk membuat database dan tabel yang diperlukan.
8.	Buka aplikasi melalui browser:
http://localhost/Project-Web-II/penggajian/

# Database
File database.sql membuat database db_penggajian beserta tabel:
• karyawan: menyimpan nomor induk, nama, jabatan, gaji pokok, dan tunjangan.
• penggajian: menyimpan tanggal, periode, gaji pokok, tunjangan, potongan, dan gaji bersih.
File SQL juga menyediakan beberapa data contoh karyawan.

# Rumus Perhitungan Gaji
Gaji Bersih = Gaji Pokok + Tunjangan - Potongan
Sistem memvalidasi data penggajian dan memastikan satu karyawan tidak menerima pencatatan gaji lebih dari satu kali pada periode yang sama.

# Konfigurasi Database

Pengaturan koneksi terdapat pada file koneksi.php. Konfigurasi bawaan menggunakan:
Host: localhost
Username: root
Password: kosong (default XAMPP)
Database: db_penggajian
Sesuaikan jika konfigurasi MySQL lokal berbeda.

# Pengembang

Nama: Florentina Lubis
NIM: 253303621213
Mata Kuliah: Project Web II
Repository: https://github.com/florentinalubis/Project-Web-II