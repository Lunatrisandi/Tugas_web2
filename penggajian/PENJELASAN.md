# Penjelasan Sistem Penggajian (mudah dipahami)

## 1. Fitur soal Tugas ke-2 → file yang mengerjakannya
| # | Fitur di soal | File | Keterangan |
|---|---|---|---|
| 1 | Menampilkan daftar karyawan | `karyawan.php` | Tabel + pencarian + status gaji bulan ini |
| 2 | Menambahkan data karyawan | `karyawan_form.php` | Form + validasi, NIK tidak boleh kembar |
| 3 | Menghapus data karyawan | `karyawan.php` | Tombol Hapus (POST + CSRF + konfirmasi) |
| 4 | Menghitung gaji otomatis | `config.php` → `hitung_gaji()` | Semua rumus ada di SATU fungsi |
| 5 | Rincian gaji dan potongan | `gaji.php` | Tombol **Hitung** menampilkan rincian |
| 6 | Menyimpan transaksi ke database | `gaji.php` | Tombol **Hitung & Simpan** → tabel `penggajian` |
| 7 | Riwayat penggajian | `riwayat.php` | Filter bulan / nama, ada total |

**Pengembangan (sesuai saran di soal):** login admin (`login.php`), dashboard + grafik donat (`index.php`),
absensi harian & rekap (`absensi.php`), lembur otomatis, gaji massal satu klik (`gaji_massal.php`),
slip gaji PDF (`slip.php`), laporan bulanan + CSV (`laporan.php`), mode gelap, pencegahan gaji ganda, CSRF.

## 2. Alur sistem
```
Login → Data Karyawan → Absensi harian → Hitung Gaji / Gaji Massal → Simpan → Slip Gaji
                                   ↓                        ↓
                              Rincian & potongan     Riwayat → Laporan Bulanan
```

## 3. Struktur database (ERD sederhana)
```
users            karyawan (1) ───────< (N) absensi (status, jam_lembur; UNIQUE karyawan+tanggal)
                        karyawan (1) ───────< (N) penggajian
-----            ---------------            -----------------
id               id  PK                     id PK
username         nik (unik)                 karyawan_id FK  (UNIQUE bersama periode)
password_hash    nama, jabatan              nik, nama, jabatan   ← salinan (snapshot)
nama             tgl_masuk                  periode (YYYY-MM)
                 gaji_pokok                 hari_hadir, hari_absen, jam_lembur
                 tunj_jabatan               gaji_pokok ... gaji_bersih
                 uang_makan
```
- `UNIQUE (karyawan_id, periode)` = satu karyawan tidak bisa digaji dua kali di bulan yang sama.
- Data karyawan disalin ke tabel `penggajian` agar riwayat tetap utuh saat karyawan dihapus.

## 4. Rumus (versi pembelajaran)
- Pendapatan = gaji pokok + tunjangan jabatan + (uang makan × hari hadir) + lembur
- Lembur = gaji pokok ÷ 173 × 1,5 × jam
- Potongan = BPJS Kesehatan 1% + JHT 2% + absen (gaji pokok ÷ 22 × hari absen) + PPh 21 simulasi
- PPh 21 simulasi = 5% × (penghasilan − BPJS − absen − PTKP Rp4.500.000), minimal 0
- Gaji bersih = pendapatan − total potongan
- Konstanta (22 hari, 173 jam, PTKP) bisa diubah di bagian atas `config.php`.

## 5. Contoh hitungan (Siti, hadir 22 hari, lembur 0)
Pokok 6.000.000 + tunjangan 750.000 + makan 22×35.000 (770.000) = **7.520.000**
Potongan: BPJS Kes 60.000 + JHT 120.000 + PPh 5% × (7.520.000−180.000−4.500.000)= 142.000 → **322.000**
Gaji bersih = **7.198.000**

## 6. Keamanan yang sudah diterapkan
Prepared statement (anti SQL Injection) · `htmlspecialchars` via `e()` (anti XSS) · token CSRF ·
`password_hash` · hapus hanya lewat POST · validasi di server · cegah gaji ganda.

## 7. Kemungkinan pertanyaan dosen
- *Kenapa pakai PDO?* → prepared statement, aman dari SQL Injection.
- *Kenapa rincian disimpan, bukan dihitung ulang?* → tarif/gaji bisa berubah; riwayat harus tetap sesuai saat dibayar.
- *Bagaimana mencegah gaji ganda?* → UNIQUE KEY di database + pengecekan di `gaji.php`.
- *Apakah PPh 21-nya resmi?* → Tidak, simulasi sederhana; aslinya memakai skema TER sesuai peraturan pajak.
