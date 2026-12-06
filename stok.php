
<?php
require_once 'koneksi.php';

$halamanAktif = 'stok';
$pesan = $_GET['pesan'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT id, nama, kategori, harga, stok, gambar
        FROM produk
        ORDER BY nama ASC";

$hasil = $koneksi->query($sql);

if (!$hasil) {
    die('Gagal mengambil data produk: ' . htmlspecialchars($koneksi->error));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Stok - Sana Parfum</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .stok-content {
            padding: 22px;
            min-width: 0;
            color: #654c50;
        }

        .stok-heading {
            margin-bottom: 22px;
        }

        .stok-heading h1 {
            margin: 0 0 7px;
            color: #774f59;
            font-size: 27px;
        }

        .stok-heading p {
            margin: 0;
            color: #92757c;
        }

        .stok-alert {
            padding: 13px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            background: #f9e9e9;
            color: #8d424b;
        }

        .stok-alert.sukses {
            background: #e9f5e9;
            color: #356d43;
        }

        .stok-table-wrap {
            overflow-x: auto;
            background: #fffdfb;
            border: 1px solid #f0dfe1;
            border-radius: 16px;
        }

        .stok-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .stok-table th {
            padding: 15px 12px;
            text-align: left;
            background: #f8e9eb;
            color: #754d57;
            font-size: 13px;
        }

        .stok-table td {
            padding: 14px 12px;
            border-bottom: 1px solid #f3e7e7;
            vertical-align: middle;
        }

        .stok-table tr:last-child td {
            border-bottom: none;
        }

        .stok-table input[type="number"] {
            width: 90px;
            padding: 9px;
            border: 1px solid #e4c7ce;
            border-radius: 8px;
            background: #fff;
            color: #654c50;
        }

        .stok-table input:focus {
            outline: 2px solid #e9b8c5;
        }

        .stok-foto {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 10px;
            background: #f9edef;
        }

        .stok-tanpa-foto {
            width: 58px;
            height: 58px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f9edef;
            color: #a47c86;
            font-size: 11px;
        }

        .stok-form {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            align-items: center;
        }

        .stok-btn {
            padding: 9px 12px;
            border: none;
            border-radius: 8px;
            background: #d98da1;
            color: white;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
        }

        .stok-btn:hover {
            background: #bf7188;
        }

        .stok-btn.edit {
            background: #92717c;
        }

        .stok-btn.edit:hover {
            background: #76545f;
        }

        .stok-angka {
            font-weight: 700;
            color: #80515f;
        }

        .stok-info {
            margin: 0 0 18px;
            padding: 13px 16px;
            background: #fff5f5;
            border: 1px solid #f0dfe1;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.7;
        }

        @media (max-width: 700px) {
            .stok-content {
                padding: 14px;
            }

            .stok-heading h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <?php require 'sidebar.php'; ?>

    <main class="main stok-content">

        <div class="stok-heading">
            <h1>Kelola Stok Produk</h1>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="stok-alert <?= $status === 'sukses' ? 'sukses' : '' ?>">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="stok-table-wrap">
            <table class="stok-table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok Saat Ini</th>
                        <th>Tambah Stok</th>
                        <th>Edit Stok</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($hasil->num_rows > 0): ?>
                    <?php while ($produk = $hasil->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php
                                $gambar = trim((string)($produk['gambar'] ?? ''));
                                $lokasiGambar = 'assets/' . basename($gambar);
                                ?>

                                <?php if ($gambar !== '' && is_file(__DIR__ . '/' . $lokasiGambar)): ?>
                                    <img
                                        class="stok-foto"
                                        src="<?= htmlspecialchars($lokasiGambar, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($produk['nama'], ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                <?php else: ?>
                                    <div class="stok-tanpa-foto">No Image</div>
                                <?php endif; ?>
                            </td>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($produk['nama'], ENT_QUOTES, 'UTF-8') ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($produk['kategori'], ENT_QUOTES, 'UTF-8') ?>
                            </td>

                            <td>
                                Rp <?= number_format((float)$produk['harga'], 0, ',', '.') ?>
                            </td>

                            <td>
                                <span class="stok-angka">
                                    <?= (int)$produk['stok'] ?> botol
                                </span>
                            </td>

                            <td>
                                <form class="stok-form" action="update_stok.php" method="POST">
                                    <input type="hidden" name="id" value="<?= (int)$produk['id'] ?>">
                                    <input type="hidden" name="aksi" value="tambah">

                                    <input
                                        type="number"
                                        name="jumlah"
                                        min="1"
                                        max="1000000"
                                        step="1"
                                        placeholder="+ jumlah"
                                        aria-label="Jumlah stok tambahan"
                                        required
                                    >

                                    <button class="stok-btn" type="submit">
                                        + Tambah
                                    </button>
                                </form>
                            </td>

                            <td>
                                <form
                                    class="stok-form"
                                    action="update_stok.php"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin mengubah stok produk ini?');"
                                >
                                    <input type="hidden" name="id" value="<?= (int)$produk['id'] ?>">
                                    <input type="hidden" name="aksi" value="edit">

                                    <input
                                        type="number"
                                        name="jumlah"
                                        min="0"
                                        max="1000000"
                                        step="1"
                                        value="<?= (int)$produk['stok'] ?>"
                                        aria-label="Jumlah stok akhir"
                                        required
                                    >

                                    <button class="stok-btn edit" type="submit">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:25px">
                            Belum ada produk yang terdaftar.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

    </main>
</div>

</body>
</html>
