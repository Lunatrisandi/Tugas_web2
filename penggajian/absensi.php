<?php
/**
 * absensi.php
 * [PENGEMBANGAN] Absensi harian (hadir/izin/sakit/alpha + jam lembur) dan rekap bulanan.
 * Rekap ini dipakai otomatis oleh halaman Hitung Gaji dan Gaji Massal.
 */
require 'config.php'; require 'layout.php'; require_login();

function tgl_valid(string $s): bool { $d = DateTime::createFromFormat('Y-m-d', $s); return $d && $d->format('Y-m-d') === $s; }

$tanggal  = $_POST['tanggal'] ?? $_GET['tanggal'] ?? date('Y-m-d');
if (!tgl_valid($tanggal)) $tanggal = date('Y-m-d');
$karyawan = $pdo->query('SELECT id, nik, nama, jabatan FROM karyawan ORDER BY nama')->fetchAll();
$statusList = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpha'];

// --- Simpan absensi satu hari untuk semua karyawan ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = $pdo->prepare('INSERT INTO absensi (karyawan_id, tanggal, status, jam_lembur) VALUES (?,?,?,?)
                         ON DUPLICATE KEY UPDATE status = VALUES(status), jam_lembur = VALUES(jam_lembur)');
    foreach ($karyawan as $k) {
        $s = $_POST['status'][$k['id']] ?? 'hadir';
        if (!isset($statusList[$s])) $s = 'hadir';
        $l = $s === 'hadir' ? max(0, min(12, (float)($_POST['lembur'][$k['id']] ?? 0))) : 0;
        $st->execute([$k['id'], $tanggal, $s, $l]);
    }
    flash('Absensi tanggal ' . date('d/m/Y', strtotime($tanggal)) . ' berhasil disimpan.');
    header('Location: absensi.php?tanggal=' . $tanggal); exit;
}

// Data absensi yang sudah ada pada tanggal ini
$ada = [];
$q = $pdo->prepare('SELECT karyawan_id, status, jam_lembur FROM absensi WHERE tanggal = ?');
$q->execute([$tanggal]);
foreach ($q->fetchAll() as $r) $ada[$r['karyawan_id']] = $r;

// Rekap satu bulan
$bulan = substr($tanggal, 0, 7);
$q = $pdo->prepare("SELECT karyawan_id, SUM(status='hadir') h, SUM(status='izin') i, SUM(status='sakit') s, SUM(status='alpha') a, SUM(jam_lembur) l
                    FROM absensi WHERE tanggal BETWEEN ? AND ? GROUP BY karyawan_id");
$q->execute([$bulan . '-01', date('Y-m-t', strtotime($bulan . '-01'))]);
$rekap = [];
foreach ($q->fetchAll() as $r) $rekap[$r['karyawan_id']] = $r;

page_header('Absensi Karyawan', 'absensi.php'); ?>
<div class="card">
  <div class="toolbar">
    <div class="daynav">
      <a class="btn btn-ghost btn-sm" href="?tanggal=<?= date('Y-m-d', strtotime($tanggal . ' -1 day')) ?>">←</a>
      <form method="get" class="inline"><input type="date" name="tanggal" value="<?= e($tanggal) ?>" onchange="this.form.submit()"></form>
      <a class="btn btn-ghost btn-sm" href="?tanggal=<?= date('Y-m-d', strtotime($tanggal . ' +1 day')) ?>">→</a>
      <a class="btn btn-ghost btn-sm" href="?tanggal=<?= date('Y-m-d') ?>">Hari ini</a>
    </div>
    <button type="button" class="btn btn-ghost" onclick="document.querySelectorAll('.pills .hadir input').forEach(i=>i.checked=true)">✔ Tandai semua hadir</button>
  </div>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">
    <div class="table-wrap"><table>
      <thead><tr><th>Nama</th><th>Status</th><th>Lembur (jam)</th></tr></thead>
      <tbody>
      <?php foreach ($karyawan as $k): $a = $ada[$k['id']] ?? ['status' => 'hadir', 'jam_lembur' => 0]; ?>
        <tr>
          <td><div class="person"><span class="avatar"><?= e(mb_strtoupper(mb_substr($k['nama'], 0, 1))) ?></span><div><b><?= e($k['nama']) ?></b><br><small class="muted"><?= e($k['jabatan']) ?></small></div></div></td>
          <td><div class="pills">
            <?php foreach ($statusList as $v => $lbl): ?>
              <label class="<?= $v ?>"><input type="radio" name="status[<?= $k['id'] ?>]" value="<?= $v ?>" <?= $a['status'] === $v ? 'checked' : '' ?>><span><?= $lbl ?></span></label>
            <?php endforeach; ?></div></td>
          <td><input class="lembur-in" type="number" min="0" max="12" step="0.5" name="lembur[<?= $k['id'] ?>]" value="<?= e($a['jam_lembur']) ?>"></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <p><button class="btn">Simpan Absensi <?= date('d/m/Y', strtotime($tanggal)) ?></button></p>
  </form>
</div>

<div class="card">
  <h2>Rekap Absensi <?= bulan_id($bulan) ?></h2>
  <div class="table-wrap"><table>
    <thead><tr><th>Nama</th><th class="num">Hadir</th><th class="num">Izin</th><th class="num">Sakit</th><th class="num">Alpha</th><th class="num">Lembur</th><th>Kehadiran (<?= HARI_KERJA ?> hari)</th></tr></thead>
    <tbody>
    <?php foreach ($karyawan as $k): $r = $rekap[$k['id']] ?? ['h'=>0,'i'=>0,'s'=>0,'a'=>0,'l'=>0]; ?>
      <tr><td><?= e($k['nama']) ?></td><td class="num"><?= (int)$r['h'] ?></td><td class="num"><?= (int)$r['i'] ?></td><td class="num"><?= (int)$r['s'] ?></td><td class="num"><?= (int)$r['a'] ?></td>
        <td class="num"><?= e($r['l']) ?> jam</td>
        <td><div class="progress"><i style="width:<?= min(100, round($r['h'] / HARI_KERJA * 100)) ?>%"></i></div></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="muted small">Izin, sakit, dan alpha dihitung sebagai tidak hadir (tidak mendapat uang makan dan terkena potongan absen).</p>
</div>
<?php page_footer();
