<?php
/**
 * index.php
 * [PENGEMBANGAN] Dashboard: ringkasan jumlah karyawan, total gaji bulan ini, grafik 6 bulan, transaksi terbaru.
 */
require 'config.php'; require 'layout.php'; require_login();
$bulan = date('Y-m');
$total_k = (int)$pdo->query('SELECT COUNT(*) FROM karyawan')->fetchColumn();
$st = $pdo->prepare('SELECT COUNT(*) c, COALESCE(SUM(gaji_bersih),0) s FROM penggajian WHERE periode = ?');
$st->execute([$bulan]); $now = $st->fetch();
$belum = max(0, $total_k - (int)$now['c']);
$chart = array_reverse($pdo->query('SELECT periode, SUM(gaji_bersih) total FROM penggajian GROUP BY periode ORDER BY periode DESC LIMIT 6')->fetchAll());
$max = max(array_column($chart, 'total') ?: [1]);
try { $hadirHariIni = (int)$pdo->query("SELECT COALESCE(SUM(status='hadir'),0) FROM absensi WHERE tanggal = CURDATE()")->fetchColumn(); }
catch (Throwable $ex) { $hadirHariIni = 0; }   // tabel absensi belum ada -> import ulang database.sql

// Komposisi gaji pada periode terakhir yang ada datanya (untuk grafik donat)
$per = $pdo->query('SELECT MAX(periode) FROM penggajian')->fetchColumn();
$komp = null; $conic = '';
if ($per) {
    $st = $pdo->prepare('SELECT SUM(gaji_bersih) bersih, SUM(pot_bpjs_kes + pot_jht) bpjs, SUM(pot_pph) pph, SUM(pot_absen) absen FROM penggajian WHERE periode = ?');
    $st->execute([$per]); $komp = array_map('floatval', $st->fetch());
    $tot = array_sum($komp) ?: 1; $acc = 0; $parts = [];
    $warna = ['bersih' => '#4f46e5', 'bpjs' => '#06b6d4', 'pph' => '#f59e0b', 'absen' => '#ef4444'];
    foreach ($warna as $key => $c) { $p = $komp[$key] / $tot * 100; $parts[] = "$c " . round($acc, 2) . '% ' . round($acc + $p, 2) . '%'; $acc += $p; }
    $conic = implode(',', $parts);
}
$recent = $pdo->query('SELECT * FROM penggajian ORDER BY id DESC LIMIT 5')->fetchAll();

page_header('Dashboard', 'index.php'); ?>
<div class="grid stats">
  <div class="card stat"><span class="muted">Total Karyawan</span><b><?= $total_k ?></b></div>
  <div class="card stat"><span class="muted">Gaji Dibayar (<?= bulan_id($bulan) ?>)</span><b><?= rp($now['s']) ?></b></div>
  <div class="card stat"><span class="muted">Slip Bulan Ini</span><b><?= (int)$now['c'] ?></b></div>
  <div class="card stat"><span class="muted">Hadir Hari Ini</span><b><?= $hadirHariIni ?> / <?= $total_k ?></b></div>
  <div class="card stat"><span class="muted">Belum Digaji</span><b class="<?= $belum ? 'warn' : '' ?>"><?= $belum ?></b></div>
</div>
<div class="grid two">
  <div class="card">
    <h2>Total Gaji 6 Bulan Terakhir</h2>
    <?php if (!$chart): ?><p class="muted">Belum ada transaksi penggajian.</p><?php endif; ?>
    <div class="bars">
      <?php foreach ($chart as $c): ?>
        <div class="bar"><div class="fill" style="height:<?= max(4, round($c['total'] / $max * 100)) ?>%" title="<?= rp($c['total']) ?>"></div>
        <small><?= e(substr(bulan_id($c['periode']), 0, 3) . ' ' . substr($c['periode'], 2, 2)) ?></small></div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <h2>Transaksi Terbaru</h2>
    <table><tbody>
      <?php foreach ($recent as $r): ?>
        <tr><td><a href="slip.php?id=<?= $r['id'] ?>"><?= e($r['nama']) ?></a><br><small class="muted"><?= bulan_id($r['periode']) ?></small></td>
        <td class="num"><?= rp($r['gaji_bersih']) ?></td></tr>
      <?php endforeach; if (!$recent): ?><tr><td class="muted">Belum ada data.</td></tr><?php endif; ?>
    </tbody></table>
    <p><a class="btn" href="gaji.php">+ Proses Gaji</a></p>
  </div>
</div>
<div class="grid two">
  <div class="card">
    <h2>Komposisi Gaji <?= $per ? bulan_id($per) : '' ?></h2>
    <?php if (!$komp): ?><p class="muted">Belum ada data untuk ditampilkan.</p><?php else: ?>
    <div class="donut-wrap">
      <div class="donut" style="background:conic-gradient(<?= $conic ?>)"></div>
      <ul class="legend">
        <li><i style="background:#4f46e5"></i>Gaji bersih <b><?= rp($komp['bersih']) ?></b></li>
        <li><i style="background:#06b6d4"></i>BPJS <b><?= rp($komp['bpjs']) ?></b></li>
        <li><i style="background:#f59e0b"></i>PPh 21 <b><?= rp($komp['pph']) ?></b></li>
        <li><i style="background:#ef4444"></i>Potongan absen <b><?= rp($komp['absen']) ?></b></li>
      </ul>
    </div><?php endif; ?>
  </div>
  <div class="card">
    <h2>Pintasan</h2>
    <div class="shortcuts">
      <a class="btn" href="absensi.php">🗓️ Isi Absensi Hari Ini</a>
      <a class="btn" href="gaji_massal.php">⚡ Proses Gaji Semua Karyawan</a>
      <a class="btn btn-ghost" href="laporan.php">📄 Lihat Laporan Bulanan</a>
    </div>
  </div>
</div>
<?php page_footer();
