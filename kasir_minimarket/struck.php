<?php
include 'koneksi.php';

$id = (int) $_GET['id'];

$trx = mysqli_fetch_assoc(mysqli_query($conn,
  "SELECT * FROM transaksi WHERE id_transaksi = $id"));

$detail = mysqli_query($conn,
  "SELECT b.nama_barang, d.jumlah, d.subtotal
   FROM detail_transaksi d
   JOIN barang b ON b.id_barang = d.id_barang
   WHERE d.id_transaksi = $id");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Struk</title>
  <style>
    body { font-family: monospace; width: 300px; margin: auto; }
    table { width: 100%; }
    .kanan { text-align: right; }
    hr { border: 1px dashed #000; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body onload="window.print()">
  <h3 style="text-align:center">MINIMARKET LUNA</h3>
  <p style="text-align:center"><?= date('d/m/Y H:i') ?></p>
  <hr>
  <table>
    <?php while ($d = mysqli_fetch_assoc($detail)) { ?>
    <tr>
      <td><?= $d['nama_barang'] ?> x<?= $d['jumlah'] ?></td>
      <td class="kanan">Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
    </tr>
    <?php } ?>
  </table>
  <hr>
  <table>
    <tr><td>Total Belanja</td>
        <td class="kanan">Rp <?= number_format($trx['total'], 0, ',', '.') ?></td></tr>
    <tr><td>Bayar</td>
        <td class="kanan">Rp <?= number_format($trx['bayar'], 0, ',', '.') ?></td></tr>
    <tr><td>Kembalian</td>
        <td class="kanan">Rp <?= number_format($trx['kembalian'], 0, ',', '.') ?></td></tr>
  </table>
  <hr>
  <p style="text-align:center">Terima kasih!</p>
  <a class="no-print" href="transaksi.php">← Kembali ke Transaksi</a>
</body>
</html>