
<?php
require 'koneksi.php';

$hasil = $koneksi->query("SELECT * FROM produk ORDER BY id");
if (!$hasil) {
    die("Gagal mengambil produk: " . $koneksi->error);
}

$produk = [];
while ($row = $hasil->fetch_assoc()) {
    $produk[] = $row;
}

$halamanAktif = 'kasir';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sana Parfum | Kasir</title>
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
                ✓ Transaksi berhasil! Stok produk sudah diperbarui.
                <a href="transaksi.php">Lihat transaksi</a>
            </div>
        <?php endif; ?>

        <div class="kasir-grid">
            <section class="katalog">
                <div class="section-heading">
                    <h2>Koleksi Parfum</h2>
                    <span class="subheading">Find your signature scent ♡</span>
                </div>

                <input class="search" id="search" type="search"
                       placeholder="⌕ Cari produk parfum...">

                <div class="filters">
                    <button class="filter-active" type="button" onclick="filterKategori('Semua',this)">Semua</button>
                    <button type="button" onclick="filterKategori('Floral',this)">Floral</button>
                    <button type="button" onclick="filterKategori('Fresh',this)">Fresh</button>
                    <button type="button" onclick="filterKategori('Woody',this)">Woody</button>
                    <button type="button" onclick="filterKategori('Gourmand',this)">Gourmand</button>
                    <button type="button" onclick="filterKategori('Powdery',this)">Powdery</button>
                </div>

                <div class="products">
                    <?php foreach ($produk as $p): ?>
                        <article class="product"
                            data-nama="<?= htmlspecialchars(strtolower($p['nama']), ENT_QUOTES, 'UTF-8') ?>"
                            data-kategori="<?= htmlspecialchars($p['kategori'], ENT_QUOTES, 'UTF-8') ?>">

                            <div class="product-photo">
                                <img
                                    src="assets/<?= htmlspecialchars($p['gambar'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($p['nama'], ENT_QUOTES, 'UTF-8') ?>"
                                    onerror="this.style.display='none'">
                            </div>

                            <h3><?= htmlspecialchars($p['nama']) ?></h3>
                            <p>Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                            <span class="stock">Stok <?= (int)$p['stok'] ?></span>

                            <button class="btn btn-tambah" type="button"
                                onclick='tambahKeranjang(
                                    <?= (int)$p['id'] ?>,
                                    <?= json_encode($p['nama']) ?>,
                                    <?= (float)$p['harga'] ?>,
                                    <?= (int)$p['stok'] ?>,
                                    <?= json_encode($p['gambar']) ?>
                                )'
                                <?= $p['stok'] <= 0 ? 'disabled' : '' ?>>
                                + Tambah
                            </button>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="keranjang">
                <h2>Keranjang Belanja</h2>
                <p class="cart-subtitle">Pesanan parfum kamu ♡</p>

                <form action="proses.php" method="POST" id="formKeranjang">
                    <div id="isiKeranjang">
                        <p class="empty-cart">Belum ada parfum dipilih ♡</p>
                    </div>

                    <div class="total">
                        <span>Subtotal</span><strong id="subtotal">Rp 0</strong>
                    </div>
                    <div class="total total-final">
                        <strong>Total Pembayaran</strong><strong id="total">Rp 0</strong>
                    </div>

                    <div id="inputTersembunyi"></div>

                    <div class="checkout">
                        <label for="metode">Metode pembayaran</label>
                        <select name="metode" id="metode" required>
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                        </select>
                        <button class="btn btn-bayar" type="submit">Proses Pembayaran →</button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</div>

<script>
const keranjang = {};
let kategoriAktif = 'Semua';

function rupiah(angka) {
    return 'Rp ' + Number(angka).toLocaleString('id-ID');
}

function tambahKeranjang(id, nama, harga, stok, gambar) {
    if (stok <= 0) {
        alert('Stok produk habis.');
        return;
    }

    if (!keranjang[id]) {
        keranjang[id] = { id, nama, harga, stok, gambar, jumlah: 0 };
    }

    if (keranjang[id].jumlah < stok) {
        keranjang[id].jumlah++;
    } else {
        alert('Jumlah melebihi stok yang tersedia.');
    }

    renderKeranjang();
}

function ubahJumlah(id, perubahan) {
    if (!keranjang[id]) return;

    keranjang[id].jumlah += perubahan;

    if (keranjang[id].jumlah <= 0) {
        delete keranjang[id];
    } else if (keranjang[id].jumlah > keranjang[id].stok) {
        keranjang[id].jumlah = keranjang[id].stok;
        alert('Jumlah melebihi stok yang tersedia.');
    }

    renderKeranjang();
}

function renderKeranjang() {
    const wadah = document.getElementById('isiKeranjang');
    const hidden = document.getElementById('inputTersembunyi');
    wadah.innerHTML = '';
    hidden.innerHTML = '';

    let total = 0;
    let indeks = 0;

    for (const id in keranjang) {
        const p = keranjang[id];
        const subtotal = p.harga * p.jumlah;
        total += subtotal;

        const row = document.createElement('div');
        row.className = 'cart-row';

        const img = document.createElement('img');
        img.src = 'assets/' + p.gambar;
        img.alt = p.nama;
        img.onerror = function () { this.style.display = 'none'; };

        const info = document.createElement('div');
        info.className = 'cart-info';

        const nama = document.createElement('h4');
        nama.textContent = p.nama;

        const harga = document.createElement('p');
        harga.textContent = rupiah(p.harga);

        const qty = document.createElement('div');
        qty.className = 'qty';

        const kurang = document.createElement('button');
        kurang.type = 'button';
        kurang.textContent = '−';
        kurang.onclick = () => ubahJumlah(p.id, -1);

        const jumlah = document.createElement('span');
        jumlah.textContent = p.jumlah;

        const tambah = document.createElement('button');
        tambah.type = 'button';
        tambah.textContent = '+';
        tambah.onclick = () => ubahJumlah(p.id, 1);

        qty.append(kurang, jumlah, tambah);

        const subtotalEl = document.createElement('p');
        subtotalEl.className = 'cart-subtotal';
        subtotalEl.textContent = rupiah(subtotal);

        info.append(nama, harga, qty, subtotalEl);
        row.append(img, info);
        wadah.append(row);

        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = `produk[${indeks}][id]`;
        inputId.value = p.id;

        const inputJumlah = document.createElement('input');
        inputJumlah.type = 'hidden';
        inputJumlah.name = `produk[${indeks}][jumlah]`;
        inputJumlah.value = p.jumlah;

        hidden.append(inputId, inputJumlah);
        indeks++;
    }

    if (indeks === 0) {
        wadah.innerHTML = '<p class="empty-cart">Belum ada parfum dipilih ♡</p>';
    }

    document.getElementById('subtotal').textContent = rupiah(total);
    document.getElementById('total').textContent = rupiah(total);
}

function filterKategori(kategori, tombol) {
    kategoriAktif = kategori;
    document.querySelectorAll('.filters button').forEach(btn => {
        btn.classList.remove('filter-active');
    });
    tombol.classList.add('filter-active');
    cariProduk();
}

function cariProduk() {
    const kata = document.getElementById('search').value.toLowerCase();

    document.querySelectorAll('.product').forEach(item => {
        const cocokNama = item.dataset.nama.includes(kata);
        const cocokKategori = kategoriAktif === 'Semua' ||
            item.dataset.kategori.toLowerCase() === kategoriAktif.toLowerCase();
        item.hidden = !(cocokNama && cocokKategori);
    });
}

document.getElementById('search').addEventListener('input', cariProduk);

document.getElementById('formKeranjang').addEventListener('submit', function(e) {
    if (Object.keys(keranjang).length === 0) {
        e.preventDefault();
        alert('Pilih parfum terlebih dahulu.');
    }
});
</script>
</body>
</html>
