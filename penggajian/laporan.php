<?php
/**
 * laporan.php
 * [PENGEMBANGAN] Laporan gaji per bulan + ekspor CSV + daftar yang belum digaji.
 */
require 'config.php'; require 'layout.php'; require_login();
$periode = preg_match('/^\d{4}-\d{2}$/', $_GET['periode'] ?? '') ? $_GET['periode'] : date('Y-m');
$st = $pdo->prepare('SELECT * FROM penggajian WHERE periode = ? ORDER BY nama'); $st->execute([$periode]); $rows = $st->fetchAll();
$sum = fn($k) => array_sum(array_column($rows, $k));

if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="laporan-gaji-' . $periode . '.csv"');
    $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF");
    fputcsv($o, ['NIK','Nama','Jabatan','Pendapatan','Potongan','Gaji Bersih']);
    foreach ($rows as $r) fputcsv($o, [$r['nik'], $r['nama'], $r['jabatan'], $r['bruto'], $r['total_potongan'], $r['gaji_bersih']]);
    exit;
}
$belum = $pdo->prepare('SELECT nik, nama FROM karyawan WHERE id NOT IN (SELECT karyawan_id FROM penggajian WHERE periode = ? AND karyawan_id IS NOT NULL) ORDER BY nama');
$belum->execute([$periode]); $belum = $belum->fetchAll();

page_header('Laporan Penggajian Bulanan', 'laporan.php'); ?>
<div class="card">
  <div class="toolbar no-print">
    <form method="get" class="inline"><input type="month" name="periode" value="<?= e($periode) ?>"><button class="btn btn-ghost">Tampilkan</button></form>
    <span><a class="btn btn-ghost" href="?periode=<?= e($periode) ?>&export=csv">⬇ CSV</a> <button class="btn" onclick="window.print()">🖨️ Cetak</button></span>
  </div>
  <h2><?= e(NAMA_PERUSAHAAN) ?> — Laporan Gaji <?= bulan_id($periode) ?></h2>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>NIK</th><th>Nama</th><th>Jabatan</th><th class="num">Pendapatan</th><th class="num">Potongan</th><th class="num">Gaji Bersih</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $i => $r): ?>
      <tr><td><?= $i + 1 ?></td><td><?= e($r['nik']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['jabatan']) ?></td>
        <td class="num"><?= rp($r['bruto']) ?></td><td class="num"><?= rp($r['total_potongan']) ?></td><td class="num"><?= rp($r['gaji_bersih']) ?></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="7" class="muted center">Belum ada data pada periode ini.</td></tr><?php endif; ?>
    </tbody>
    <?php if ($rows): ?><tfoot><tr><td colspan="4" class="num">TOTAL</td><td class="num"><?= rp($sum('bruto')) ?></td><td class="num"><?= rp($sum('total_potongan')) ?></td><td class="num"><?= rp($sum('gaji_bersih')) ?></td></tr></tfoot><?php endif; ?>
  </table></div>
  <?php if ($belum && $rows): ?>
    <div class="alert alert-warn no-print"><b>Belum digaji:</b> <?= e(implode(', ', array_column($belum, 'nama'))) ?></div>
  <?php endif; ?>
</div>
<?php page_footer();
