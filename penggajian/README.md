# Sistem Informasi Penggajian Karyawan (PHP + MySQL)

## Cara menjalankan (XAMPP)
1. Salin folder `penggajian` ke `C:\xampp\htdocs\`.
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih `database.sql` → Go.
4. Buka `http://localhost/penggajian/` → login **admin / admin123** (ganti setelah praktik).
5. Jika MySQL memakai password, ubah `config.php` (DB_USER / DB_PASS).

> Sudah pernah import versi lama? Import `database.sql` lagi — aman, data lama tidak dihapus (hanya menambah tabel `absensi`).

## Fitur
- Login admin (password di-hash, session aman) + proteksi CSRF di semua form POST
- Dashboard: statistik, grafik 6 bulan, transaksi terbaru
- Absensi harian (hadir/izin/sakit/alpha + lembur) dengan rekap bulanan; gaji terisi otomatis dari absensi
- Gaji massal: proses semua karyawan sekaligus dalam satu transaksi database
- Mode gelap, notifikasi toast, grafik donat komposisi gaji
- Karyawan: daftar + pencarian, tambah, edit, hapus (riwayat gaji tetap tersimpan)
- Proses gaji: hitung otomatis, pratinjau rincian, simpan ke database, **cegah penggajian ganda** (UNIQUE karyawan+periode)
- Riwayat dengan filter periode/nama, slip gaji siap cetak / simpan PDF (Ctrl+P → Save as PDF)
- Laporan bulanan + ekspor CSV + daftar karyawan yang belum digaji

## Rumus (versi belajar)
- Pendapatan = gaji pokok + tunjangan + (uang makan × hari hadir) + lembur
- Lembur = gaji pokok / 173 × 1,5 × jam
- Potongan = BPJS Kes 1% + JHT 2% (dari gaji pokok) + absen (gaji pokok/22 × hari absen) + PPh 21 simulasi 5% di atas PTKP Rp4.500.000
- PPh 21 asli memakai skema TER/PMK terbaru → ini hanya simulasi untuk pembelajaran.

## Penjelasan lengkap
Baca **PENJELASAN.md** (pemetaan fitur tugas, ERD, rumus, contoh hitungan).

## Struktur
PENJELASAN.md · config.php · layout.php · login.php · index.php · karyawan.php · karyawan_form.php · gaji.php · riwayat.php · slip.php · laporan.php · assets/style.css · database.sql
