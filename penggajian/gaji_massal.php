<?php
/**
 * gaji_massal.php
 * [PENGEMBANGAN] Proses gaji SEMUA karyawan untuk satu periode sekaligus.
 * Hari hadir & lembur diambil dari absensi; jika belum ada absensi, dianggap hadir penuh tanpa lembur.
 * Karyawan yang sudah digaji pada periode itu otomatis dilewati (tidak ada gaji ganda).
 */
require 'config.php'; require 'layout.php'; require_login();

$periode = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $_POST['periode'] ?? $_GET['periode'] ?? '') ? ($_POST['periode'] ?? $_GET['periode']) : date('Y-m');
$st = $pdo->prepare('SELECT karyawan_id FROM penggajian WHERE periode = ?');
$st->execute([$periode]);
$sudah = $st->fetchAll(PDO::FETCH_COLUMN);

$baris = [];
foreach ($pdo->query('SELECT * FROM karyawan ORDER BY nama')->fetchAll() as $k) {
    $rk = rekap_absensi($pdo, (int)$k['id'], $periode);
    $baris[] = [
        'k' => $k, 'sudah' => in_array($k['id'], $sudah), 'absensi' => (bool)$rk,
        'g' => hitung_gaji($k, $rk ? $rk['hadir'] : HARI_KERJA, $rk ? $rk['lembur'] : 0),
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $n = 0;
    try {
        $pdo->beginTransaction();                       // semua berhasil, atau tidak sama sekali
        foreach ($baris as $b) if (!$b['sudah']) { simpan_penggajian($pdo, $b['k'], $periode, $b['g']); $n++; }
        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        flash('Gagal memproses gaji massal. Tidak ada data yang tersimpan.', 'err');
        header('Location: gaji_massal.php?periode=' . $periode); exit;
    }
    flash($n ? "$n slip gaji " . bulan_id($periode) . ' berhasil diproses.' : 'Semua karyawan sudah digaji pada periode ini.');
    header('Location: riwayat.php?periode=' . $periode); exit;
}
$proses = array_filter($baris, fn($b) => !$b['sudah']);
$total  = array_sum(array_map(fn($b) => $b['g']['gaji_bersih'], $proses));

page_header('Gaji Massal', 'gaji_massal.php'); ?>
<div class="card">
  <div class="toolbar">
    <form method="get" class="inline"><input type="month" name="periode" value="<?= e($periode) ?>"><button class="btn btn-ghost">Pratinjau</button></form>
    <form method="post" class="inline" onsubmit="return confirm('Proses <?= count($proses) ?> slip gaji untuk <?= bulan_id($periode) ?>?')">
      <?= csrf_field() ?><input type="hidden" name="periode" value="<?= e($periode) ?>">
      <button class="btn" <?= $proses ? '' : 'disabled' ?>>⚡ Proses <?= count($proses) ?> Karyawan</button></form>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>Nama</th><th>Sumber data</th><th class="num">Hadir</th><th class="num">Lembur</th><th class="num">Pendapatan</th><th class="num">Potongan</th><th class="num">Gaji Bersih</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($baris as $b): $g = $b['g']; ?>
      <tr class="<?= $b['sudah'] ? 'dim' : '' ?>">
        <td><b><?= e($b['k']['nama']) ?></b></td>
        <td><small class="muted"><?= $b['absensi'] ? 'Dari absensi' : 'Hadir penuh (default)' ?></small></td>
        <td class="num"><?= $g['hari_hadir'] ?></td><td class="num"><?= e($g['jam_lembur']) ?> jam</td>
        <td class="num"><?= rp($g['bruto']) ?></td><td class="num"><?= rp($g['total_potongan']) ?></td><td class="num"><b><?= rp($g['gaji_bersih']) ?></b></td>
        <td><?= $b['sudah'] ? '<span class="badge ok">Sudah digaji</span>' : '<span class="badge wait">Akan diproses</span>' ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><td colspan="6" class="num">Total yang akan dibayarkan</td><td class="num"><?= rp($total) ?></td><td></td></tr></tfoot>
  </table></div>
</div>
<?php page_footer();
