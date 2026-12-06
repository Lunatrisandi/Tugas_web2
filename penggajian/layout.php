*\]13254678<?php
/**
 * layout.php
 * TAMPILAN BERSAMA: sidebar + header halaman. Dipanggil lewat page_header() dan page_footer() di setiap halaman.
 */
function page_header(string $title, string $active = ''): void {
    $flash = flash();
    // Menu dikelompokkan: FITUR INTI (sesuai soal Tugas ke-2) dan PENGEMBANGAN (tambahan)
    $nav = [
        'Fitur Inti' => [
            'karyawan.php' => ['Data Karyawan', '👥'],
            'gaji.php'     => ['Hitung Gaji', '💰'],
            'riwayat.php'  => ['Riwayat Gaji', '🕘'],
        ],
        'Pengembangan' => [
            'index.php'       => ['Dashboard', '📊'],
            'absensi.php'     => ['Absensi', '🗓️'],
            'gaji_massal.php' => ['Gaji Massal', '⚡'],
            'laporan.php'     => ['Laporan Bulanan', '📄'],
        ],
    ];
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?> | Penggajian</title>
<link rel="stylesheet" href="assets/style.css">
<script>try{document.documentElement.dataset.theme=localStorage.getItem("theme")||"light"}catch(e){}</script>
</head>
<body>
<aside class="sidebar">
  <div class="brand"><span>💼</span> PENGGAJIAN UNPRI<small><?= e(NAMA_PERUSAHAAN) ?></small></div>
  <nav>
    <?php foreach ($nav as $grup => $menu): ?>
      <div class="nav-label"><?= $grup ?></div>
      <?php foreach ($menu as $file => [$label, $icon]): ?>
        <a href="<?= $file ?>" class="<?= $active === $file ? 'active' : '' ?>"><span><?= $icon ?></span> <?= $label ?></a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="user">Masuk sebagai<br><strong><?= e($_SESSION['user']['nama'] ?? '') ?></strong>
    <div class="user-btns"><button type="button" class="btn btn-sm btn-ghost" onclick="var t=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=t;try{localStorage.setItem('theme',t)}catch(e){}">🌙 Tema</button>
    <a href="logout.php" class="btn btn-sm btn-ghost">Keluar</a></div></div>
</aside>
<main class="content">
  <header class="topbar"><h1><?= e($title) ?></h1></header>
  <?php if ($flash): ?><div class="alert toast alert-<?= $flash[1] ?>"><?= e($flash[0]) ?></div><?php endif; ?>
<?php
}
function page_footer(): void { ?>
</main>
</body>
</html>
<?php }
