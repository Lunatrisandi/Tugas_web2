<?php
require 'koneksi.php';

$pesan = "";
$hasil = null;

$barangList =$koneksi->query("SELECT * FROM barang WHERE stok > 0 ORDER BY nama_barang")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartJson =$_POST['cart_data'] ?? '[]';
    $cartItems = json_decode($cartJson, true);
    $bayar = filter_var($_POST['bayar'] ?? null, FILTER_VALIDATE_INT);

    $isInputInvalid = false;
    if (empty($cartItems)) {$isInputInvalid = true;
    }
    if ($bayar === false) {$isInputInvalid = true;
    }
    if ($bayar < 0) {$isInputInvalid = true;
    }

    if ($isInputInvalid) {$pesan = "Keranjang belanja kosong atau pembayaran tidak valid.";
    } else {
        try {
            $koneksi->beginTransaction();

            $totalBelanja = 0;

            foreach ($cartItems as$item) {
                $id = (int)$item['id_barang'];
                $jumlah = (int)$item['jumlah'];

                $stmt =$koneksi->prepare("SELECT * FROM barang WHERE id_barang = ? FOR UPDATE");
                $stmt->execute([$id]);
                $barang =$stmt->fetch();

                if (!$barang) {
                    throw new Exception("Barang tidak ditemukan.");
                }

                if ($jumlah >$barang['stok']) {
                    throw new Exception("Stok tidak mencukupi untuk barang: " . $barang['nama_barang']);
                }

                $totalBelanja += ($barang['harga'] *$jumlah);
            }

            if ($bayar <$totalBelanja) {
                throw new Exception("Uang pembayaran kurang dari total belanja.");
            }

            $kembalian = $bayar -$totalBelanja;

            $stmt =$koneksi->prepare("INSERT INTO penjualan (total, bayar, kembalian) VALUES (?, ?, ?)");
            $stmt->execute([$totalBelanja, $bayar,$kembalian]);
            $idPenjualan =$koneksi->lastInsertId();

            foreach ($cartItems as $item) {$id = (int)$item['id_barang'];$jumlah = (int)$item['jumlah'];$harga = (int)$item['harga'];$subtotal = $harga * $jumlah;

                $stmtDetail =$koneksi->prepare("INSERT INTO detail_penjualan (id_penjualan, id_barang, jumlah, harga, subtotal) VALUES (?, ?, ?, ?, ?)");
                $stmtDetail->execute([$idPenjualan, $id,$jumlah, $harga,$subtotal]);

                $stmtStock =$koneksi->prepare("UPDATE barang SET stok = stok - ? WHERE id_barang = ?");
                $stmtStock->execute([$jumlah,$id]);
            }

            $koneksi->commit();

            $hasil = [
                'total' => $totalBelanja,
                'bayar' => $bayar,
                'kembalian' => $kembalian,
                'items' => $cartItems
            ];
            $pesan = "Transaksi berhasil disimpan!";
        } catch (Exception $e) {
            if ($koneksi->inTransaction()) {$koneksi->rollBack();
            }
            if ($e instanceof PDOException) {$pesan = "Terjadi kesalahan database.";
            } else {
                $pesan =$e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Minimarket Slavia</title>
    <style>
        * { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body { background-color: #f3f4f6; margin: 0; padding: 40px 20px; color: #1f2937; }
        .pos-card { max-width: 650px; margin: 0 auto; background: #ffffff; border-radius: 16px; border: 1px solid #e5e7eb; padding: 28px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .icon-box { background: #ef4444; color: white; width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; font-weight: bold; }
        .title h1 { margin: 0; font-size: 18px; font-weight: 700; }
        .title p { margin: 0; font-size: 13px; color: #6b7280; }
        .badge { background: #dcfce7; color: #16a34a; font-size: 12px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .section-title { font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #111827; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; font-size: 13px; color: #4b5563; margin-bottom: 6px; font-weight: 500; }
        .select-row { display: flex; gap: 10px; }
        select, input[type="number"] { width: 100%; padding: 12px 16px; border: 1px solid #d1d5db; border-radius: 10px; font-size: 14px; outline: none; }
        select:focus, input:focus { border-color: #000; }
        .btn-add { background: #000; color: white; border: none; padding: 0 24px; border-radius: 20px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; white-space: nowrap; }
        .cart-table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 24px; }
        .cart-table th { text-align: left; font-size: 12px; color: #6b7280; padding-bottom: 12px; border-bottom: 1px solid #f3f4f6; font-weight: 500; }
        .cart-table td { padding: 14px 0; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
        .item-name { font-size: 14px; font-weight: 600; }
        .item-price { font-size: 12px; color: #6b7280; margin-top: 2px; }
        .qty-control { display: flex; align-items: center; justify-content: center; gap: 10px; }
        .qty-btn { width: 28px; height: 28px; border-radius: 50%; border: 1px solid #d1d5db; background: white; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: bold; }
        .subtotal { text-align: right; font-size: 14px; font-weight: 600; }
        .summary-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .total-label { font-size: 16px; font-weight: 700; }
        .total-amount { font-size: 20px; font-weight: 800; }
        .change-row { display: flex; justify-content: space-between; align-items: center; margin-top: 20px; }
        .change-label { font-size: 15px; font-weight: 700; }
        .change-amount { font-size: 18px; font-weight: 700; color: #16a34a; }
        .btn-submit { width: 100%; background: #000; color: white; border: none; padding: 14px; border-radius: 20px; font-weight: 600; font-size: 14px; cursor: pointer; margin-top: 20px; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .alert { background: #fef2f2; color: #dc2626; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: #f0fdf4; color: #16a34a; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .nav-link { display: inline-block; margin-top: 16px; color: #4b5563; text-decoration: none; font-size: 13px; }
    </style>
</head>
<body>

<div class="pos-card">
    <div class="header">
        <div class="brand">
            <div class="icon-box">🛒</div>
            <div class="title">
                <h1>MINIMARKET  LUNA</h1>
                <p>Sistem Kasir & Penjualan</p>
            </div>
        </div>
        <span class="badge">Simulasi</span>
    </div>

    <?php if ($pesan): ?>
        <div class="<?= $hasil ? 'alert-success' : 'alert' ?>"><?= htmlspecialchars($pesan) ?></div>
    <?php endif; ?>

    <form method="POST" id="posForm">
        <div class="section-title">Transaksi Penjualan</div>

        <div class="input-group">
            <label>Pilih Barang</label>
            <div class="select-row">
                <select id="selectBarang">
                    <?php foreach ($barangList as$b): ?>
                    <option value="<?= (int)$b['id_barang'] ?>" 
                            data-nama="<?= htmlspecialchars($b['nama_barang']) ?>" 
                            data-harga="<?= (int)$b['harga'] ?>"
                            data-stok="<?= (int)$b['stok'] ?>">
                        <?= htmlspecialchars($b['nama_barang']) ?> - Rp <?= number_format($b['harga'], 0, ',', '.') ?> (Stok: <?=$b['stok'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
                <button type="button" class="btn-add" onclick="tambahBarang()">+ Tambah</button>
            </div>
        </div>

        <table class="cart-table">
            <thead>
                <tr>
                    <th style="width: 50%;">Barang</th>
                    <th style="text-align: center; width: 25%;">Jumlah</th>
                    <th style="text-align: right; width: 25%;">Subtotal</th>
                </tr>
            </thead>
            <tbody id="cartTableBody">
                <tr>
                    <td colspan="3" style="text-align: center; color: #6b7280; padding: 20px;">Belum ada barang dipilih</td>
                </tr>
            </tbody>
        </table>

        <input type="hidden" name="cart_data" id="cartDataInput">

        <div class="summary-row">
            <span class="total-label">Total Belanja</span>
            <span class="total-amount" id="displayTotal">Rp 0</span>
        </div>

        <div class="input-group">
            <label>Uang Pembayaran (Rp)</label>
            <input type="number" name="bayar" id="inputBayar" placeholder="0" min="0" oninput="hitungTotalDanKembalian()" required>
        </div>

        <div class="change-row">
            <span class="change-label">Kembalian</span>
            <span class="change-amount" id="displayKembalian">Rp 0</span>
        </div>

        <button type="submit" class="btn-submit">
            🧾 Proses & Simpan Transaksi
        </button>
    </form>

    <a href="index.php" class="nav-link">← Kembali ke List Barang</a>
</div>

<script>
let cart = [];

function tambahBarang() {
    const select = document.getElementById('selectBarang');
    const selectedOption = select.options[select.selectedIndex];
    if (!selectedOption) return;

    const id_barang = selectedOption.value;
    const nama_barang = selectedOption.getAttribute('data-nama');
    const harga = parseInt(selectedOption.getAttribute('data-harga')) || 0;
    const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;

    let existingItem = cart.find(item => item.id_barang === id_barang);
    if (existingItem) {
        if (existingItem.jumlah < stok) {
            existingItem.jumlah += 1;
        } else {
            alert("Jumlah melebihi stok yang tersedia!");
            return;
        }
    } else {
        if (stok > 0) {
            cart.push({
                id_barang: id_barang,
                nama_barang: nama_barang,
                harga: harga,
                jumlah: 1,
                stok: stok
            });
        } else {
            alert("Stok barang habis!");
            return;
        }
    }
    renderCart();
}

function changeQty(id_barang, delta) {
    let item = cart.find(i => i.id_barang === id_barang);
    if (item) {
        let newQty = item.jumlah + delta;
        if (newQty > item.stok) {
            alert("Jumlah melebihi stok yang tersedia!");
            return;
        }
        if (newQty <= 0) {
            cart = cart.filter(i => i.id_barang !== id_barang);
        } else {
            item.jumlah = newQty;
        }
    }
    renderCart();
}

function formatRupiah(number) {
    return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
}

function renderCart() {
    const tbody = document.getElementById('cartTableBody');
    tbody.innerHTML = '';
    let totalBelanja = 0;

    if (cart.length === 0) {
        tbody.innerHTML = `<tr><td colspan="3" style="text-align: center; color: #6b7280; padding: 20px;">Belum ada barang dipilih</td></tr>`;
    } else {
        cart.forEach(item => {
            let subtotal = item.harga * item.jumlah;
            totalBelanja += subtotal;

            tbody.innerHTML += `
                <tr>
                    <td>
                        <div class="item-name">${item.nama_barang}</div>
                        <div class="item-price">${formatRupiah(item.harga)}</div>
                    </td>
                    <td>
                        <div class="qty-control">
                            <button type="button" class="qty-btn" onclick="changeQty('${item.id_barang}', -1)">-</button>
                            <span style="font-size: 14px; font-weight: 600;">${item.jumlah}</span>
                            <button type="button" class="qty-btn" onclick="changeQty('${item.id_barang}', 1)">+</button>
                        </div>
                    </td>
                    <td class="subtotal">${formatRupiah(subtotal)}</td>
                </tr>
            `;
        });
    }

    document.getElementById('displayTotal').innerText = formatRupiah(totalBelanja);
    document.getElementById('cartDataInput').value = JSON.stringify(cart);

    hitungTotalDanKembalian();
}

function hitungTotalDanKembalian() {
    let totalBelanja = 0;
    cart.forEach(item => {
        totalBelanja += (item.harga * item.jumlah);
    });

    const bayar = parseInt(document.getElementById('inputBayar').value) || 0;
    const kembalian = bayar - totalBelanja;

    if (bayar >= totalBelanja && totalBelanja > 0) {
        document.getElementById('displayKembalian').innerText = formatRupiah(kembalian);
    } else {
        document.getElementById('displayKembalian').innerText = 'Rp 0';
    }
}

<?php if ($hasil): ?>
window.onload = function() {
    window.print();
};
<?php endif; ?>
</script>

</body>
</html>