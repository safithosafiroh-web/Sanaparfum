
<?php
require 'koneksi.php';

if (!isset($_GET['id']) || !ctype_digit((string)$_GET['id'])) {
    exit('Nomor transaksi tidak valid.');
}

$id = (int) $_GET['id'];

$stmt = $koneksi->prepare(
    "SELECT id, tanggal, total, metode
     FROM transaksi
     WHERE id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$transaksi = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$transaksi) {
    exit('Transaksi tidak ditemukan.');
}

$stmt = $koneksi->prepare(
    "SELECT p.nama, d.jumlah, d.harga, d.subtotal
     FROM detail_transaksi d
     JOIN produk p ON p.id = d.produk_id
     WHERE d.transaksi_id = ?"
);
$stmt->bind_param('i', $id);
$stmt->execute();
$detail = $stmt->get_result();

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Sana Parfum</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 25px;
            background: #eee5e1;
            color: #49332e;
            font-family: Arial, sans-serif;
        }

        .struk {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
            padding: 25px;
            background: #fffaf7;
            border: 1px solid #e1d2cc;
            border-radius: 12px;
        }

        .kepala {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 1px dashed #b47770;
        }

        .logo {
            margin: 0;
            font-family: Georgia, serif;
            font-size: 34px;
            color: #75483f;
        }

        .parfum {
            margin-top: 4px;
            letter-spacing: 5px;
            font-size: 10px;
        }

        .pesan {
            margin-top: 12px;
            font-size: 12px;
            font-style: italic;
            color: #98675b;
        }

        .info {
            padding: 12px 0;
            border-bottom: 1px dashed #d8c3ba;
            font-size: 12px;
            line-height: 1.8;
        }

        .baris-info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        table {
            width: 100%;
            margin: 12px 0;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            padding: 8px 2px;
            text-align: left;
            vertical-align: top;
        }

        th:last-child, td:last-child {
            text-align: right;
        }

        thead {
            border-bottom: 1px solid #d8c3ba;
        }

        .total {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 0;
            border-top: 1px dashed #b47770;
            font-size: 15px;
        }

        .ucapan {
            margin-top: 15px;
            padding-top: 12px;
            text-align: center;
            border-top: 1px dashed #b47770;
            font-size: 12px;
            line-height: 1.8;
        }

        .aksi {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin: 20px auto;
        }

        .aksi a, .aksi button {
            padding: 10px 14px;
            border: 0;
            border-radius: 7px;
            background: #b47770;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .aksi a {
            background: #79564d;
        }

        @media print {
            @page {
                size: 80mm auto;
                margin: 5mm;
            }

            body {
                padding: 0;
                background: white;
            }

            .struk {
                max-width: none;
                width: 100%;
                padding: 4px;
                border: none;
                border-radius: 0;
            }

            .aksi {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="struk">
    <header class="kepala">
        <h1 class="logo">Sana</h1>
        <div class="parfum">PARFUM</div>
        <div class="pesan">Good Scents, Better Days ♡</div>
        <p>STRUK PEMBAYARAN</p>
    </header>

    <div class="info">
        <div class="baris-info">
            <span>No. Transaksi</span>
            <strong>TRX<?= str_pad($transaksi['id'], 5, '0', STR_PAD_LEFT) ?></strong>
        </div>
        <div class="baris-info">
            <span>Tanggal</span>
            <span><?= htmlspecialchars($transaksi['tanggal']) ?></span>
        </div>
        <div class="baris-info">
            <span>Metode</span>
            <strong><?= htmlspecialchars($transaksi['metode']) ?></strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Parfum</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($p = $detail->fetch_assoc()): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($p['nama']) ?><br>
                    <small><?= rupiah($p['harga']) ?>/pcs</small>
                </td>
                <td><?= (int)$p['jumlah'] ?></td>
                <td><?= rupiah($p['subtotal']) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <div class="total">
        <strong>TOTAL BAYAR</strong>
        <strong><?= rupiah($transaksi['total']) ?></strong>
    </div>

    <div class="ucapan">
        Terima kasih sudah berbelanja ♡<br>
        Semoga harimu seharum parfum pilihanmu!
    </div>
</div>

<div class="aksi">
    <button onclick="window.print()">Cetak Struk</button>
    <a href="index.php">Kembali ke Kasir</a>
</div>
</body>
</html>
