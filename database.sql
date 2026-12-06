
CREATE DATABASE IF NOT EXISTS sana_parfum;
USE sana_parfum;

CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(150) NOT NULL
);

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL,
    metode VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id),
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

INSERT INTO produk (nama, kategori, harga, stok, gambar)
SELECT data.nama, data.kategori, data.harga, data.stok, data.gambar
FROM (
    SELECT 'Vanilla Dream' AS nama, 'Gourmand' AS kategori, 129000 AS harga, 20 AS stok, 'vanilla-dream.png' AS gambar
    UNION ALL SELECT 'Sweet Peony', 'Floral', 139000, 15, 'sweet-peony.png'
    UNION ALL SELECT 'Blooming Lily', 'Floral', 129000, 12, 'blooming-lily.png'
    UNION ALL SELECT 'Citrus Breeze', 'Fresh', 129000, 10, 'citrus-breeze.png'
    UNION ALL SELECT 'Midnight Rose', 'Floral', 149000, 12, 'midnight-rose.png'
    UNION ALL SELECT 'White Musk', 'Woody', 120000, 14, 'white-musk.png'
    UNION ALL SELECT 'Cherry Blossom', 'Floral', 135000, 10, 'cherry-blossom.png'
    UNION ALL SELECT 'Coconut Island', 'Fresh', 129000, 15, 'coconut-island.png'
    UNION ALL SELECT 'Baby Powder', 'Powdery', 119000, 18, 'baby-powder.png'
    UNION ALL SELECT 'Mocha Latte', 'Gourmand', 140000, 8, 'mocha-latte.png'
) AS data
WHERE NOT EXISTS (
    SELECT 1 FROM produk WHERE produk.nama = data.nama
);
DROP TRIGGER IF EXISTS kurangi_stok;

DELIMITER $$

CREATE TRIGGER kurangi_stok
AFTER INSERT ON detail_transaksi
FOR EACH ROW
BEGIN
    UPDATE produk
    SET stok = stok - NEW.jumlah
    WHERE id = NEW.produk_id;
END$$

DELIMITER ;