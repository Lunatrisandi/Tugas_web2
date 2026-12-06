<?php
/**
 * karyawan.php
 * [FITUR INTI 1 & 3] Menampilkan daftar karyawan + menghapus karyawan.
 */
require 'config.php'; require 'layout.php'; require_login();

// --- 2. MENGHAPUS KARYAWAN (hanya lewat POST + token CSRF) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    csrf_check();
    $pdo->prepare('DELETE FROM karyawan WHERE id = ?')->execute([(int)$_POST['id']]);
    flash('Data karyawan dihapus. Riwayat gajinya tetap tersimpan.');
    header('Location: karyawan.php'); exit;
}
// --- 1. MENAMPILKAN DAFTAR KARYAWAN (+ pencarian) ---
$q = trim($_GET['q'] ?? '');
$st = $pdo->prepare('SELECT * FROM karyawan WHERE nama LIKE :q OR nik LIKE :q OR jabatan LIKE :q ORDER BY nama');
$st->execute([':q' => "%$q%"]);
$rows = $st->fetchAll();

// Daftar id karyawan yang SUDAH digaji bulan ini (untuk lencana status)
$bulanIni = date('Y-m');
$st = $pdo->prepare('SELECT karyawan_id FROM penggajian WHERE periode = ?');
$st->execute([$bulanIni]);
$sudah = $st->fetchAll(PDO::FETCH_COLUMN);

page_header('Data Karyawan', 'karyawan.php'); ?>
<div class="card">
  <div class="toolbar">
    <form method="get" class="inline"><input name="q" value="<?= e($q) ?>" placeholder="Cari nama / NIK / jabatan…"><button class="btn btn-ghost">Cari</button></form>
    <a class="btn" href="karyawan_form.php">+ Tambah Karyawan</a>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>NIK</th><th>Nama</th><th>Jabatan</th><th>Masuk</th><th>Status <?= date('M') ?></th><th class="num">Gaji Pokok</th><th class="num">Tunjangan</th><th class="num">Uang Makan/hari</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= e($r['nik']) ?></td>
        <td><div class="person"><span class="avatar"><?= e(mb_strtoupper(mb_substr($r['nama'], 0, 1))) ?></span><b><?= e($r['nama']) ?></b></div></td><td><?= e($r['jabatan']) ?></td>
        <td><?= date('d/m/Y', strtotime($r['tgl_masuk'])) ?></td>
        <td><?= in_array($r['id'], $sudah) ? '<span class="badge ok">Sudah digaji</span>' : '<span class="badge wait">Belum</span>' ?></td>
        <td class="num"><?= rp($r['gaji_pokok']) ?></td><td class="num"><?= rp($r['tunj_jabatan']) ?></td><td class="num"><?= rp($r['uang_makan']) ?></td>
        <td class="actions">
          <a class="btn btn-sm" href="gaji.php?karyawan_id=<?= $r['id'] ?>">Gaji</a>
          <a class="btn btn-sm btn-ghost" href="karyawan_form.php?id=<?= $r['id'] ?>">Edit</a>
          <form method="post" class="inline" onsubmit="return confirm('Hapus <?= e(addslashes($r['nama'])) ?>?')">
            <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id'] ?>">
            <button class="btn btn-sm btn-danger">Hapus</button></form>
        </td>
      </tr>
    <?php endforeach; if (!$rows): ?><tr><td colspan="9" class="muted center">Tidak ada data karyawan.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php page_footer();
