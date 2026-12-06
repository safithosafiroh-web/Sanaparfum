
<?php
require_once 'koneksi.php';

function kembaliKeStok($pesan, $status = 'gagal')
{
    header(
        'Location: stok.php?status=' . urlencode($status) .
        '&pesan=' . urlencode($pesan)
    );
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: stok.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
$aksi = $_POST['aksi'] ?? '';

if (!$id || $id < 1) {
    kembaliKeStok('ID produk tidak valid.');
}

if (!in_array($aksi, ['tambah', 'edit'], true)) {
    kembaliKeStok('Jenis perubahan stok tidak valid.');
}

if ($jumlah === false || $jumlah === null || $jumlah < 0) {
    kembaliKeStok('Jumlah stok harus berupa bilangan bulat nonnegatif.');
}

if ($aksi === 'tambah' && $jumlah < 1) {
    kembaliKeStok('Jumlah tambahan stok minimal 1.');
}

if ($jumlah > 1000000) {
    kembaliKeStok('Jumlah stok terlalu besar.');
}

try {
    if ($aksi === 'tambah') {
        // Menambahkan stok sebanyak jumlah yang dimasukkan.
        $stmt = $koneksi->prepare(
            'UPDATE produk SET stok = stok + ? WHERE id = ?'
        );
        $stmt->bind_param('ii', $jumlah, $id);
    } else {
        // Mengatur stok menjadi jumlah akhir yang dimasukkan.
        $stmt = $koneksi->prepare(
            'UPDATE produk SET stok = ? WHERE id = ?'
        );
        $stmt->bind_param('ii', $jumlah, $id);
    }

    $stmt->execute();
    $adaProduk = $stmt->affected_rows;
    $stmt->close();

    $cek = $koneksi->prepare('SELECT id FROM produk WHERE id = ?');
    $cek->bind_param('i', $id);
    $cek->execute();
    $cek->store_result();
    $produkAda = $cek->num_rows > 0;
    $cek->close();

    if (!$produkAda) {
        kembaliKeStok('Produk tidak ditemukan.');
    }

    kembaliKeStok('Stok produk berhasil diperbarui.', 'sukses');

} catch (Throwable $e) {
    kembaliKeStok('Gagal memperbarui stok. Silakan coba lagi.');
}
?>
