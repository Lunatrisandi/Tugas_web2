<?php
/**
 * gaji.php
 * [FITUR INTI 4, 5, 6] Menghitung gaji otomatis, menampilkan rincian gaji & potongan, lalu menyimpan transaksi ke database.
 */
require 'config.php'; require 'layout.php'; require_login();
$karyawan = $pdo->query('SELECT * FROM karyawan ORDER BY nama')->fetchAll();
$kid     = (int)($_POST['karyawan_id'] ?? $_GET['karyawan_id'] ?? 0);
$periode = $_POST['periode'] ?? date('Y-m');
$hadir   = (int)($_POST['hari_hadir'] ?? HARI_KERJA);
$lembur  = (float)($_POST['jam_lembur'] ?? 0);
$hasil = null; $emp = null; $err = ''; $info = '';

if ($kid) {
    $st = $pdo->prepare('SELECT * FROM karyawan WHERE id = ?'); $st->execute([$kid]); $emp = $st->fetch();
}
// ALUR: (1) validasi input -> (2) hitung_gaji() di config.php -> (3) cek belum pernah digaji
//       -> (4) tombol "Hitung" hanya menampilkan rincian, tombol "Simpan" menyimpan ke database.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['aksi'] ?? '') === 'ambil') {          // isi otomatis dari data absensi
        $rk = ($emp && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) ? rekap_absensi($pdo, $kid, $periode) : null;
        if ($rk) { $hadir = min(HARI_KERJA, $rk['hadir']); $lembur = $rk['lembur']; $info = "Diambil dari absensi: $hadir hari hadir, $lembur jam lembur."; }
        else $err = 'Belum ada data absensi untuk karyawan dan periode ini.';
    }
    elseif (!$emp) $err = 'Pilih karyawan terlebih dahulu.';
    elseif (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode)) $err = 'Periode tidak valid.';
    elseif ($hadir < 0 || $hadir > HARI_KERJA) $err = 'Hari hadir harus 0 - ' . HARI_KERJA . '.';
    elseif ($lembur < 0 || $lembur > 100) $err = 'Jam lembur harus 0 - 100.';
    else {
        $hasil = hitung_gaji($emp, $hadir, $lembur);   // selalu dihitung ulang di server
        $cek = $pdo->prepare('SELECT id FROM penggajian WHERE karyawan_id = ? AND periode = ?');
        $cek->execute([$kid, $periode]); $ada = $cek->fetch();
        if ($ada && ($_POST['aksi'] ?? '') === 'simpan') {
            $err = 'Gaji ' . $emp['nama'] . ' untuk ' . bulan_id($periode) . ' sudah pernah diproses.';
        } elseif (($_POST['aksi'] ?? '') === 'simpan') {
            simpan_penggajian($pdo, $emp, $periode, $hasil);
            flash('Penggajian berhasil disimpan.');
            header('Location: slip.php?id=' . $pdo->lastInsertId()); exit;
        } elseif ($ada) {
            $err = 'Perhatian: gaji periode ini sudah pernah diproses, tombol simpan akan ditolak.';
        }
    }
}
page_header('Proses Gaji', 'gaji.php'); ?>
<div class="grid two">
  <div class="card">
    <h2>Input Penggajian</h2>
    <?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
    <?php if ($info): ?><div class="alert alert-ok"><?= e($info) ?></div><?php endif; ?>
    <form method="post" class="form-grid">
      <?= csrf_field() ?>
      <label>Karyawan
        <select name="karyawan_id" required>
          <option value="">— pilih —</option>
          <?php foreach ($karyawan as $k): ?><option value="<?= $k['id'] ?>" <?= $kid == $k['id'] ? 'selected' : '' ?>><?= e($k['nik'] . ' - ' . $k['nama']) ?></option><?php endforeach; ?>
        </select></label>
      <label>Periode<input type="month" name="periode" value="<?= e($periode) ?>" required></label>
      <label>Hari Hadir (maks. <?= HARI_KERJA ?>)<input type="number" name="hari_hadir" min="0" max="<?= HARI_KERJA ?>" value="<?= $hadir ?>" required></label>
      <label>Jam Lembur<input type="number" name="jam_lembur" min="0" max="100" step="0.5" value="<?= e($lembur) ?>"></label>
      <div class="form-actions">
        <button class="btn btn-ghost" name="aksi" value="ambil" formnovalidate>🗓️ Ambil dari absensi</button>
        <button class="btn btn-ghost" name="aksi" value="hitung">Hitung</button>
        <button class="btn" name="aksi" value="simpan">Hitung &amp; Simpan</button>
      </div>
    </form>
    <details class="rumus"><summary>📘 Lihat rumus perhitungan</summary>
      <ul>
        <li><b>Pendapatan</b> = gaji pokok + tunjangan + (uang makan × hari hadir) + lembur</li>
        <li><b>Lembur</b> = gaji pokok ÷ <?= JAM_BULANAN ?> × 1,5 × jam lembur</li>
        <li><b>Potongan</b> = BPJS Kes 1% + JHT 2% + absen (gaji pokok ÷ <?= HARI_KERJA ?> × hari absen) + PPh 21 simulasi</li>
        <li><b>Gaji bersih</b> = pendapatan − total potongan</li>
      </ul></details>
  </div>
  <div class="card">
    <h2>Rincian Gaji</h2>
    <?php if (!$hasil): ?><p class="muted">Pilih karyawan lalu klik <b>Hitung</b> untuk melihat rincian.</p>
    <?php else: ?>
      <p><b><?= e($emp['nama']) ?></b> · <?= e($emp['jabatan']) ?> · <?= bulan_id($periode) ?></p>
      <table class="detail"><tbody>
        <tr class="head"><td colspan="2">Pendapatan</td></tr>
        <tr><td>Gaji Pokok</td><td class="num"><?= rp($hasil['gaji_pokok']) ?></td></tr>
        <tr><td>Tunjangan Jabatan</td><td class="num"><?= rp($hasil['tunj_jabatan']) ?></td></tr>
        <tr><td>Uang Makan (<?= $hasil['hari_hadir'] ?> hari)</td><td class="num"><?= rp($hasil['uang_makan']) ?></td></tr>
        <tr><td>Lembur (<?= e($hasil['jam_lembur']) ?> jam)</td><td class="num"><?= rp($hasil['lembur']) ?></td></tr>
        <tr class="sum"><td>Total Pendapatan</td><td class="num"><?= rp($hasil['bruto']) ?></td></tr>
        <tr class="head"><td colspan="2">Potongan</td></tr>
        <tr><td>BPJS Kesehatan (1%)</td><td class="num">- <?= rp($hasil['pot_bpjs_kes']) ?></td></tr>
        <tr><td>BPJS JHT (2%)</td><td class="num">- <?= rp($hasil['pot_jht']) ?></td></tr>
        <tr><td>Absen (<?= $hasil['hari_absen'] ?> hari)</td><td class="num">- <?= rp($hasil['pot_absen']) ?></td></tr>
        <tr><td>PPh 21 (simulasi)</td><td class="num">- <?= rp($hasil['pot_pph']) ?></td></tr>
        <tr class="sum"><td>Total Potongan</td><td class="num">- <?= rp($hasil['total_potongan']) ?></td></tr>
        <tr class="total"><td>GAJI BERSIH</td><td class="num"><?= rp($hasil['gaji_bersih']) ?></td></tr>
      </tbody></table>
    <?php endif; ?>
  </div>
</div>
<?php page_footer();
