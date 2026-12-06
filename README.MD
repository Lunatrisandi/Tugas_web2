# MINIMARKET LUNA

# Deskripsi

MINIMARKET LUNA adalah aplikasi kasir dan penjualan berbasis PHP Native dan MySQL yang digunakan untuk mengelola data barang, melakukan transaksi penjualan, menghitung total belanja secara otomatis, mengelola stok barang, serta mencetak struk pembayaran.

Aplikasi ini dibuat untuk membantu proses transaksi di minimarket agar lebih cepat, akurat, dan efisien.

# Fitur
Manajemen Barang Menambah data barang Menampilkan daftar barang Menampilkan harga dan stok barang 💰 Transaksi Penjualan Memilih barang yang akan dibeli Menambahkan barang ke keranjang Mengatur jumlah pembelian Menghitung subtotal otomatis Menghitung total belanja otomatis 💳 Pembayaran Input uang pembayaran Menghitung kembalian otomatis Validasi pembayaran 📉 Manajemen Stok Mengecek ketersediaan stok Mengurangi stok setelah transaksi berhasil 🧾 Cetak Struk Menampilkan detail pembelian Menampilkan total belanja Menampilkan pembayaran dan kembalian Mendukung pencetakan struk transaksi

Teknologi yang digunakan
Frontend HTML5 CSS3 JavaScript Backend PHP Native Database MySQL Koneksi Database PDO (PHP Data Objects) Tools XAMPP Visual Studio Code Git & GitHub

# Struktur Project
kasir_minimarket/
│
├── index.php
│
├── tambah_barang.php
│
├── transaksi.php
│
├── struk.php
│
├── koneksi.php
│
├── database.sql
│
├── README.md
│
└── .gitignore

# Penjelasan File
File Fungsi index.php Menampilkan daftar barang tambah_barang.php Menambah data barang transaksi.php Proses transaksi penjualan struk.php Menampilkan dan mencetak struk koneksi.php Koneksi database MySQL database.sql Struktur dan data database README.md Dokumentasi proyek .gitignore Mengabaikan file tertentu pada Git

_______________________________________________________________________________________________

# Penggajian

# Deskripsi
Sistem Penggajian UNPRI merupakan aplikasi berbasis web yang digunakan untuk mengelola data karyawan, absensi, penghitungan gaji, serta pembuatan laporan penggajian secara terintegrasi. Sistem ini dirancang untuk membantu proses administrasi penggajian agar lebih cepat, akurat, dan efisien.

Melalui dashboard yang informatif, administrator dapat memantau jumlah karyawan, total gaji yang dibayarkan, riwayat transaksi, serta status pembayaran gaji setiap periode.

# Fitur
👤 Manajemen Karyawan Menambah data karyawan Mengubah data karyawan Menghapus data karyawan Melihat daftar seluruh karyawan 📅 Absensi Pencatatan kehadiran karyawan Monitoring kehadiran harian Rekap absensi bulanan 💰 Perhitungan Gaji Perhitungan gaji berdasarkan data absensi Perhitungan otomatis total gaji Pengelolaan komponen gaji 📋 Riwayat Penggajian Menampilkan riwayat pembayaran gaji Menyimpan data transaksi penggajian Melihat detail pembayaran setiap karyawan ⚡ Gaji Massal Proses pembayaran gaji untuk banyak karyawan sekaligus Mempercepat proses penggajian bulanan 📊 Dashboard Total karyawan Total gaji dibayarkan Slip gaji bulan berjalan Statistik kehadiran Ringkasan transaksi terbaru 📄 Laporan Laporan penggajian bulanan Rekap pembayaran gaji Monitoring status pembayaran

# Teknologi yang digunakan
Frontend HTML5 CSS3 JavaScript Bootstrap Backend PHP Native Database MySQL Tools Development Visual Studio Code XAMPP Git GitHub Browser Support Google Chrome Microsoft Edge Mozilla Firefox

# Struktur Project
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
gitignore │ └── README.md

# Penjelasan Struktur
Folder/File Fungsi dashboard.php Halaman dashboard utama karyawan/ Manajemen data karyawan absensi/ Pengelolaan absensi gaji/ Penghitungan dan pembayaran gaji laporan/ Laporan penggajian assets/ CSS, JavaScript, dan gambar config/koneksi.php Koneksi database database.sql Struktur database README.md Dokumentasi proyek