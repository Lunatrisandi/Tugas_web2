# Penggajian

# Deskripsi

Sistem Penggajian UNPRI merupakan aplikasi berbasis web yang digunakan untuk mengelola data karyawan, absensi, penghitungan gaji, serta pembuatan laporan penggajian secara terintegrasi. Sistem ini dirancang untuk membantu proses administrasi penggajian agar lebih cepat, akurat, dan efisien.

Melalui dashboard yang informatif, administrator dapat memantau jumlah karyawan, total gaji yang dibayarkan, riwayat transaksi, serta status pembayaran gaji setiap periode.

# Fitur

👤 Manajemen Karyawan
Menambah data karyawan
Mengubah data karyawan
Menghapus data karyawan
Melihat daftar seluruh karyawan
📅 Absensi
Pencatatan kehadiran karyawan
Monitoring kehadiran harian
Rekap absensi bulanan
💰 Perhitungan Gaji
Perhitungan gaji berdasarkan data absensi
Perhitungan otomatis total gaji
Pengelolaan komponen gaji
📋 Riwayat Penggajian
Menampilkan riwayat pembayaran gaji
Menyimpan data transaksi penggajian
Melihat detail pembayaran setiap karyawan
⚡ Gaji Massal
Proses pembayaran gaji untuk banyak karyawan sekaligus
Mempercepat proses penggajian bulanan
📊 Dashboard
Total karyawan
Total gaji dibayarkan
Slip gaji bulan berjalan
Statistik kehadiran
Ringkasan transaksi terbaru
📄 Laporan
Laporan penggajian bulanan
Rekap pembayaran gaji
Monitoring status pembayaran

# Teknologi yang digunakan

Frontend
HTML5
CSS3
JavaScript
Bootstrap
Backend
PHP Native
Database
MySQL
Tools Development
Visual Studio Code
XAMPP
Git
GitHub
Browser Support
Google Chrome
Microsoft Edge
Mozilla Firefox

# aStruktur Project

penggajian/
│
├── index.php
├── dashboard.php
│
├── karyawan/
│   ├── index.php
│   ├── tambah.php
│   ├── edit.php
│   └── hapus.php
│
├── absensi/
│   ├── index.php
│   ├── tambah.php
│   └── proses.php
│
├── gaji/
│   ├── hitung_gaji.php
│   ├── proses_gaji.php
│   ├── riwayat_gaji.php
│   └── slip_gaji.php
│
├── laporan/
│   ├── laporan_bulanan.php
│   └── cetak_laporan.php
│
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
│
├── config/
│   └── koneksi.php
│
├── database.sql
│
├── .gitignore
│
└── README.md

# Penjelasan Struktur

Folder/File	Fungsi
dashboard.php	Halaman dashboard utama
karyawan/	Manajemen data karyawan
absensi/	Pengelolaan absensi
gaji/	Penghitungan dan pembayaran gaji
laporan/	Laporan penggajian
assets/	CSS, JavaScript, dan gambar
config/koneksi.php	Koneksi database
database.sql	Struktur database
README.md	Dokumentasi proyek