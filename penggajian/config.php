<?php
/**
 * config.php
 * KONFIGURASI + FUNGSI BANTU: koneksi database (PDO), session, CSRF, format rupiah, dan RUMUS HITUNG GAJI (hitung_gaji).
 */
// ===== Konfigurasi =====
const DB_HOST = 'localhost';
const DB_NAME = 'db_penggajian';
const DB_USER = 'root';
const DB_PASS = '';
const NAMA_PERUSAHAAN = 'UNPRIMOTOVERSE';
const HARI_KERJA = 22;      // hari kerja per bulan
const JAM_BULANAN = 173;    // pembagi upah per jam
const PTKP_BULANAN = 4500000; // simulasi PTKP TK/0 (54 jt / 12)

session_start();
try {
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $ex) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP aktif dan database.sql sudah diimport.');
}

// ===== Helper =====
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function bulan_id(string $periode): string {
    $b = ['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
          '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'];
    [$y, $m] = explode('-', $periode);
    return ($b[$m] ?? $m) . ' ' . $y;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Token keamanan (CSRF) tidak valid. Muat ulang halaman.');
    }
}
function require_login(): void {
    if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
}
function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/**
 * Perhitungan gaji (versi pembelajaran, BUKAN perhitungan pajak resmi).
 * Pendapatan : gaji pokok + tunjangan jabatan + (uang makan x hari hadir) + lembur
 * Potongan   : BPJS Kes 1% + JHT 2% (dari gaji pokok) + potongan absen + PPh21 simulasi
 */
function hitung_gaji(array $k, int $hadir, float $jam_lembur): array {
    $hadir  = max(0, min(HARI_KERJA, $hadir));
    $absen  = HARI_KERJA - $hadir;
    $pokok  = (float)$k['gaji_pokok'];
    $tunj   = (float)$k['tunj_jabatan'];
    $makan  = (float)$k['uang_makan'] * $hadir;
    $lembur = round($pokok / JAM_BULANAN * 1.5 * max(0, $jam_lembur));
    $bruto  = $pokok + $tunj + $makan + $lembur;

    $bpjs_kes  = round($pokok * 0.01);
    $jht       = round($pokok * 0.02);
    $pot_absen = round($pokok / HARI_KERJA * $absen);
    $kena      = $bruto - $bpjs_kes - $jht - $pot_absen;
    $pph       = round(max(0, $kena - PTKP_BULANAN) * 0.05);
    $total_pot = $bpjs_kes + $jht + $pot_absen + $pph;

    return [
        'hari_hadir' => $hadir, 'hari_absen' => $absen, 'jam_lembur' => $jam_lembur,
        'gaji_pokok' => $pokok, 'tunj_jabatan' => $tunj, 'uang_makan' => $makan, 'lembur' => $lembur,
        'bruto' => $bruto, 'pot_bpjs_kes' => $bpjs_kes, 'pot_jht' => $jht,
        'pot_absen' => $pot_absen, 'pot_pph' => $pph,
        'total_potongan' => $total_pot, 'gaji_bersih' => $bruto - $total_pot,
    ];
}

/** Rekap absensi 1 karyawan pada 1 periode (YYYY-MM). Mengembalikan null jika belum ada data. */
function rekap_absensi(PDO $pdo, int $kid, string $periode): ?array {
    $awal  = $periode . '-01';
    $akhir = date('Y-m-t', strtotime($awal));
    $st = $pdo->prepare("SELECT COUNT(*) total, COALESCE(SUM(status='hadir'),0) hadir, COALESCE(SUM(jam_lembur),0) lembur
                         FROM absensi WHERE karyawan_id = ? AND tanggal BETWEEN ? AND ?");
    $st->execute([$kid, $awal, $akhir]);
    $r = $st->fetch();
    return $r['total'] > 0 ? ['hadir' => (int)$r['hadir'], 'lembur' => (float)$r['lembur']] : null;
}

/** Simpan 1 transaksi penggajian (data karyawan disalin sebagai snapshot). Mengembalikan id baru. */
function simpan_penggajian(PDO $pdo, array $k, string $periode, array $g): int {
    $pdo->prepare('INSERT INTO penggajian (karyawan_id, nik, nama, jabatan, periode, hari_hadir, hari_absen, jam_lembur, gaji_pokok, tunj_jabatan, uang_makan, lembur, bruto, pot_bpjs_kes, pot_jht, pot_absen, pot_pph, total_potongan, gaji_bersih)
                   VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)')
        ->execute([$k['id'], $k['nik'], $k['nama'], $k['jabatan'], $periode, $g['hari_hadir'], $g['hari_absen'], $g['jam_lembur'],
            $g['gaji_pokok'], $g['tunj_jabatan'], $g['uang_makan'], $g['lembur'], $g['bruto'],
            $g['pot_bpjs_kes'], $g['pot_jht'], $g['pot_absen'], $g['pot_pph'], $g['total_potongan'], $g['gaji_bersih']]);
    return (int)$pdo->lastInsertId();
}
