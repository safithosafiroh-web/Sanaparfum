
<?php
require 'koneksi.php';

$hasil = $koneksi->query(
    "SELECT id, tanggal, total, metode FROM transaksi ORDER BY id DESC"
);

if (!$hasil) {
    die("Gagal mengambil transaksi: " . $koneksi->error);
}

$halamanAktif = 'transaksi';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi | Sana Parfum</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <div class="logo">Sana<small>PARFUM</small></div>
    <div class="tagline">Good Scents, Better Days ♡</div>
</header>

<div class="layout">
    <?php require 'sidebar.php'; ?>

    <main class="main">
        <?php if (isset($_GET['sukses'])): ?>
            <div class="notice">
                ✓ Pembayaran berhasil disimpan dan stok telah diperbarui!
            </div>
        <?php endif; ?>

        <section class="panel">
            <h2>Riwayat Transaksi</h2>
            <p>Daftar pembayaran yang tercatat di Sana Parfum.</p>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Metode Pembayaran</th>
                            <th>Total</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($hasil->num_rows === 0): ?>
                        <tr>
                            <td colspan="5">Belum ada transaksi.</td>
                        </tr>
                    <?php else: ?>
                        <?php while ($t = $hasil->fetch_assoc()): ?>
                            <tr>
                                <td>TRX<?= str_pad($t['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                <td><?= htmlspecialchars($t['tanggal']) ?></td>
                                <td><?= htmlspecialchars($t['metode']) ?></td>
                                <td>Rp <?= number_format($t['total'], 0, ',', '.') ?></td>
                                <td>
                                    <a href="transaksi.php?id=<?= (int)$t['id'] ?>">
                                        Lihat detail
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php
            if (isset($_GET['id']) && ctype_digit((string)$_GET['id'])):
                $id = (int)$_GET['id'];

                $stmt = $koneksi->prepare(
                    "SELECT p.nama, d.jumlah, d.harga, d.subtotal
                     FROM detail_transaksi d
                     JOIN produk p ON p.id = d.produk_id
                     WHERE d.transaksi_id = ?"
                );

                $stmt->bind_param('i', $id);
                $stmt->execute();
                $detail = $stmt->get_result();
            ?>
                <h2 style="margin-top:25px">
                    Detail Transaksi TRX<?= str_pad($id, 5, '0', STR_PAD_LEFT) ?>
                </h2>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($detail->num_rows === 0): ?>
                            <tr>
                                <td colspan="4">Detail transaksi tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($d = $detail->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($d['nama']) ?></td>
                                    <td><?= (int)$d['jumlah'] ?></td>
                                    <td>Rp <?= number_format($d['harga'], 0, ',', '.') ?></td>
                                    <td>Rp <?= number_format($d['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php $stmt->close(); ?>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
