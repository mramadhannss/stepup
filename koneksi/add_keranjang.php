<?php
include('koneksi.php');
include('fungsi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../index.php'); exit; }
wajib_login('../');

$id_user  = (int)$_SESSION['id_user'];
$nama     = trim($_POST['nama'] ?? '');
$kategori = trim($_POST['kategori'] ?? '');
$harga    = (int)($_POST['harga'] ?? 0);
$gambar   = trim($_POST['gambar'] ?? '');

if ($nama === '' || $harga <= 0) alert_pindah('Data produk tidak valid.', '../index.php');
if (strpos($gambar, '..') !== false || preg_match('#^(https?:)?//#i', $gambar)) $gambar = '';

// balik ke halaman asal (kalau dari website sendiri)
$ref  = $_SERVER['HTTP_REFERER'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
$balik = ($ref !== '' && parse_url($ref, PHP_URL_HOST) === parse_url('http://' . $host, PHP_URL_HOST))
         ? $ref : '../index.php';

// produk yang sama sudah ada di keranjang user ini?
$c = $conn->prepare("SELECT id_keranjang FROM keranjang WHERE id_user = ? AND nama = ? AND gambar = ?");
$c->bind_param("iss", $id_user, $nama, $gambar);
$c->execute();
$ada = $c->get_result()->fetch_assoc();

if ($ada) {
    $u = $conn->prepare("UPDATE keranjang SET jumlah = jumlah + 1 WHERE id_keranjang = ?");
    $u->bind_param("i", $ada['id_keranjang']);
    $u->execute();
} else {
    $i = $conn->prepare("INSERT INTO keranjang (id_user, nama, kategori, harga, gambar, jumlah) VALUES (?, ?, ?, ?, ?, 1)");
    $i->bind_param("issis", $id_user, $nama, $kategori, $harga, $gambar);
    $i->execute();
}

alert_pindah($nama . ' masuk keranjang.', $balik);
