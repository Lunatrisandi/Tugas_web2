<?php
/**
 * riwayat.php
 * [FITUR INTI 7] Menampilkan riwayat penggajian (bisa difilter per bulan / nama).
 */
require 'config.php'; require 'layout.php'; require_login();
$periode = $_GET['periode'] ?? '';
$q = trim($_GET['q'] ?? '');
$sql = 'SELECT * FROM penggajian WHERE (nama LIKE :q OR nik LIKE :q)';
$par = [':q' => "%$q%"];
if (preg_match('/^\d{4}-\d{2}$/', $periode)) { $sql .= ' AND periode = :p'; $par[':p'] = $periode; }
$st = $pdo->prepare($sql . ' ORDER BY periode DESC, nama');
$st->execute($par); $rows = $st->fetchAll();
$total = array_sum(array_column($rows, 'gaji_bersih'));

page_header('Riwayat Penggajian', 'riwayat.php'); ?>
<div class="card">
  <div class="toolbar">
    <form method="get" class="inline">
      <input type="month" name="periode" value="<?= e($periode) ?>">
      <input name="q" value="<?= e($q) ?>" placeholder="Cari nama / NIK…">
      <button class="btn btn-ghost">Filter</button> <a class="btn btn-ghost" href="riwayat.php">Reset</a>
    </form>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Periode</th><th>NIK</th><th>Nama</th><th class="num">Pendapatan</th><th class="num">Potongan</th><th class="num">Gaji Bersih</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= bulan_id($r['periode']) ?></td><td><?= e($r['nik']) ?></td><td><b><?= e($r['nama']) ?></b></td>
        <td class="num"><?= rp($r['bruto']) ?></td><td class="num"><?= rp($r['total_potongan']) ?></td>
        <td class="num"><b><?= rp($r['gaji_bersih']) ?></b></td>
        <td><a class="btn btn-sm" href="slip.php?id=<?= $r['id'] ?>">Slip</a></td></tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="7" class="muted center">Belum ada riwayat penggajian.</td></tr><?php endif; ?>
    </tbody>
    <?php if ($rows): ?><tfoot><tr><td colspan="5" class="num">Total (<?= count($rows) ?> slip)</td><td class="num"><?= rp($total) ?></td><td></td></tr></tfoot><?php endif; ?>
  </table></div>
</div>
<?php page_footer();
