
<?php
$koneksi = new mysqli("localhost", "root", "", "sana_parfum");

if ($koneksi->connect_error) {
    die("Koneksi database gagal: " . $koneksi->connect_error);
}

$koneksi->set_charset("utf8mb4");
?>
