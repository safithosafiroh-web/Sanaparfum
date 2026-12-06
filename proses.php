
<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$daftar = $_POST['produk'] ?? [];
$metode = trim($_POST['metode'] ?? '');

$metodeValid = ['Tunai', 'QRIS', 'Transfer Bank'];

if (!in_array($metode, $metodeValid, true)) {
    exit('Metode pembayaran tidak valid. <a href="index.php">Kembali</a>');
}

if (!is_array($daftar) || empty($daftar)) {
    exit('Keranjang masih kosong. <a href="index.php">Kembali</a>');
}

try {
    $koneksi->begin_transaction();

    $items = [];
    $total = 0;

    // Periksa produk dan kunci stok selama transaksi berlangsung.
    $stmt = $koneksi->prepare(
        "SELECT nama, harga, stok
         FROM produk
         WHERE id = ?
         FOR UPDATE"
    );

    foreach ($daftar as $item) {
        if (!is_array($item)) {
            throw new Exception('Format data produk tidak valid.');
        }

        $id = filter_var(
            $item['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $jumlah = filter_var(
            $item['jumlah'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$id || !$jumlah || $jumlah < 1) {
            throw new Exception('ID produk atau jumlah tidak valid.');
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $hasil = $stmt->get_result();
        $produk = $hasil->fetch_assoc();

        if (!$produk) {
            throw new Exception('Produk tidak ditemukan.');
        }

        if ((int)$produk['stok'] < $jumlah) {
            throw new Exception(
                'Stok ' . $produk['nama'] . ' tidak mencukupi.'
            );
        }

        $harga = (float)$produk['harga'];
        $subtotal = $harga * $jumlah;
        $total += $subtotal;

        $items[] = [
            'id' => $id,
            'jumlah' => $jumlah,
            'harga' => $harga,
            'subtotal' => $subtotal
        ];
    }

    $stmt->close();

    // Simpan transaksi utama.
    $stmtTransaksi = $koneksi->prepare(
        "INSERT INTO transaksi (total, metode)
         VALUES (?, ?)"
    );

    $stmtTransaksi->bind_param('ds', $total, $metode);
    $stmtTransaksi->execute();

    $transaksiId = $koneksi->insert_id;
    $stmtTransaksi->close();

    // Simpan detail transaksi.
    // Trigger kurangi_stok mengurangi stok secara otomatis.
    $stmtDetail = $koneksi->prepare(
        "INSERT INTO detail_transaksi
         (transaksi_id, produk_id, jumlah, harga, subtotal)
         VALUES (?, ?, ?, ?, ?)"
    );

    foreach ($items as $item) {
        $idProduk = $item['id'];
        $jumlahProduk = $item['jumlah'];
        $hargaProduk = $item['harga'];
        $subtotalProduk = $item['subtotal'];

        $stmtDetail->bind_param(
            'iiidd',
            $transaksiId,
            $idProduk,
            $jumlahProduk,
            $hargaProduk,
            $subtotalProduk
        );

        $stmtDetail->execute();
    }

    $stmtDetail->close();

    // Simpan seluruh perubahan.
    $koneksi->commit();

    // Tampilkan struk transaksi.
    header('Location: struk.php?id=' . $transaksiId);
    exit;

} catch (Throwable $e) {
    // Batalkan transaksi jika terjadi kesalahan.
    try {
        $koneksi->rollback();
    } catch (Throwable $rollbackError) {
        
    }

    http_response_code(400);

    echo '<!DOCTYPE html>';
    echo '<html lang="id">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Transaksi Gagal - Sana Parfum</title>';
    echo '</head>';
    echo '<body style="font-family:Arial,sans-serif;padding:30px">';
    echo '<h2>Transaksi Gagal</h2>';
    echo '<p>' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '</p>';
    echo '<a href="index.php">Kembali ke Kasir</a>';
    echo '</body>';
    echo '</html>';
}
?>
