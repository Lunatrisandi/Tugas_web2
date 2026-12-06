<?php
/**
 * karyawan_form.php
 * [FITUR INTI 2] Menambah data karyawan (juga dipakai untuk edit jika ada ?id=).
 */
require 'config.php'; require 'layout.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
$d = ['nik'=>'','nama'=>'','jabatan'=>'','tgl_masuk'=>date('Y-m-d'),'gaji_pokok'=>'','tunj_jabatan'=>0,'uang_makan'=>0];
if ($id) {
    $st = $pdo->prepare('SELECT * FROM karyawan WHERE id = ?'); $st->execute([$id]);
    $d = $st->fetch() ?: die('Karyawan tidak ditemukan.');
}
$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = [
        'nik' => trim($_POST['nik'] ?? ''), 'nama' => trim($_POST['nama'] ?? ''), 'jabatan' => trim($_POST['jabatan'] ?? ''),
        'tgl_masuk' => $_POST['tgl_masuk'] ?? '', 'gaji_pokok' => (int)($_POST['gaji_pokok'] ?? 0),
        'tunj_jabatan' => (int)($_POST['tunj_jabatan'] ?? 0), 'uang_makan' => (int)($_POST['uang_makan'] ?? 0),
    ];
    if ($d['nik'] === '' || strlen($d['nik']) > 20) $err[] = 'NIK wajib diisi (maks. 20 karakter).';
    if ($d['nama'] === '') $err[] = 'Nama wajib diisi.';
    if ($d['jabatan'] === '') $err[] = 'Jabatan wajib diisi.';
    if (!strtotime($d['tgl_masuk'])) $err[] = 'Tanggal masuk tidak valid.';
    if ($d['gaji_pokok'] <= 0) $err[] = 'Gaji pokok harus lebih dari 0.';
    if ($d['tunj_jabatan'] < 0 || $d['uang_makan'] < 0) $err[] = 'Tunjangan tidak boleh negatif.';
    if (!$err) {
        $cek = $pdo->prepare('SELECT id FROM karyawan WHERE nik = ? AND id <> ?'); $cek->execute([$d['nik'], $id]);
        if ($cek->fetch()) $err[] = 'NIK sudah dipakai karyawan lain.';
    }
    if (!$err) {
        $p = [$d['nik'], $d['nama'], $d['jabatan'], $d['tgl_masuk'], $d['gaji_pokok'], $d['tunj_jabatan'], $d['uang_makan']];
        if ($id) {
            $pdo->prepare('UPDATE karyawan SET nik=?, nama=?, jabatan=?, tgl_masuk=?, gaji_pokok=?, tunj_jabatan=?, uang_makan=? WHERE id=?')->execute([...$p, $id]);
        } else {
            $pdo->prepare('INSERT INTO karyawan (nik, nama, jabatan, tgl_masuk, gaji_pokok, tunj_jabatan, uang_makan) VALUES (?,?,?,?,?,?,?)')->execute($p);
        }
        flash('Data karyawan berhasil disimpan.');
        header('Location: karyawan.php'); exit;
    }
}
page_header($id ? 'Edit Karyawan' : 'Tambah Karyawan', 'karyawan.php'); ?>
<div class="card narrow">
  <?php foreach ($err as $m): ?><div class="alert alert-err"><?= e($m) ?></div><?php endforeach; ?>
  <form method="post" class="form-grid">
    <?= csrf_field() ?>
    <label>NIK<input name="nik" value="<?= e($d['nik']) ?>" required></label>
    <label>Nama Lengkap<input name="nama" value="<?= e($d['nama']) ?>" required></label>
    <label>Jabatan<input name="jabatan" value="<?= e($d['jabatan']) ?>" required></label>
    <label>Tanggal Masuk<input type="date" name="tgl_masuk" value="<?= e($d['tgl_masuk']) ?>" required></label>
    <label>Gaji Pokok (Rp)<input type="number" min="1" name="gaji_pokok" value="<?= e($d['gaji_pokok']) ?>" required></label>
    <label>Tunjangan Jabatan (Rp)<input type="number" min="0" name="tunj_jabatan" value="<?= e($d['tunj_jabatan']) ?>"></label>
    <label>Uang Makan per Hari Hadir (Rp)<input type="number" min="0" name="uang_makan" value="<?= e($d['uang_makan']) ?>"></label>
    <div class="form-actions"><button class="btn">Simpan</button> <a class="btn btn-ghost" href="karyawan.php">Batal</a></div>
  </form>
</div>
<?php page_footer();
