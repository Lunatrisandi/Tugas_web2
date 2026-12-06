<?php
/**
 * slip.php
 * [PENGEMBANGAN] Slip gaji siap cetak. Tekan tombol Cetak lalu pilih 'Save as PDF'.
 */
require 'config.php'; require_login();
$st = $pdo->prepare('SELECT * FROM penggajian WHERE id = ?'); $st->execute([(int)($_GET['id'] ?? 0)]);
$r = $st->fetch() ?: die('Slip tidak ditemukan.');
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Slip Gaji <?= e($r['nama']) ?> <?= e($r['periode']) ?></title><link rel="stylesheet" href="assets/style.css"></head>
<body class="slip-page">
<div class="no-print slip-actions">
  <a class="btn btn-ghost" href="riwayat.php">← Kembali</a>
  <button class="btn" onclick="window.print()">🖨️ Cetak / Simpan PDF</button>
</div>
<div class="slip card">
  <div class="slip-head"><div><h1><?= e(NAMA_PERUSAHAAN) ?></h1><p class="muted">Slip Gaji Karyawan</p></div>
    <div class="right"><b>Periode</b><br><?= bulan_id($r['periode']) ?></div></div>
  <div class="slip-info">
    <div><span>NIK</span><b><?= e($r['nik']) ?></b></div><div><span>Nama</span><b><?= e($r['nama']) ?></b></div>
    <div><span>Jabatan</span><b><?= e($r['jabatan']) ?></b></div><div><span>Kehadiran</span><b><?= $r['hari_hadir'] ?> hadir / <?= $r['hari_absen'] ?> absen</b></div>
  </div>
  <table class="detail"><tbody>
    <tr class="head"><td colspan="2">Pendapatan</td></tr>
    <tr><td>Gaji Pokok</td><td class="num"><?= rp($r['gaji_pokok']) ?></td></tr>
    <tr><td>Tunjangan Jabatan</td><td class="num"><?= rp($r['tunj_jabatan']) ?></td></tr>
    <tr><td>Uang Makan</td><td class="num"><?= rp($r['uang_makan']) ?></td></tr>
    <tr><td>Lembur (<?= e($r['jam_lembur']) ?> jam)</td><td class="num"><?= rp($r['lembur']) ?></td></tr>
    <tr class="sum"><td>Total Pendapatan</td><td class="num"><?= rp($r['bruto']) ?></td></tr>
    <tr class="head"><td colspan="2">Potongan</td></tr>
    <tr><td>BPJS Kesehatan (1%)</td><td class="num">- <?= rp($r['pot_bpjs_kes']) ?></td></tr>
    <tr><td>BPJS JHT (2%)</td><td class="num">- <?= rp($r['pot_jht']) ?></td></tr>
    <tr><td>Potongan Absen</td><td class="num">- <?= rp($r['pot_absen']) ?></td></tr>
    <tr><td>PPh 21 (simulasi)</td><td class="num">- <?= rp($r['pot_pph']) ?></td></tr>
    <tr class="sum"><td>Total Potongan</td><td class="num">- <?= rp($r['total_potongan']) ?></td></tr>
    <tr class="total"><td>GAJI BERSIH (Take Home Pay)</td><td class="num"><?= rp($r['gaji_bersih']) ?></td></tr>
  </tbody></table>
  <div class="sign"><div>Karyawan<br><br><br>( <?= e($r['nama']) ?> )</div><div>Bagian Keuangan<br><br><br>( ______________ )</div></div>
  <p class="muted small center">Diproses pada <?= date('d/m/Y H:i', strtotime($r['created_at'])) ?> · Dokumen ini dicetak dari sistem.</p>
</div>
</body></html>
