<?php
include('koneksi.php');
include('fungsi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../keranjang.php'); exit; }
wajib_login('../');

$id_user = (int)$_SESSION['id_user'];

try {
    $conn->begin_transaction();   // semua langkah sukses, atau batal semua

    // alamat kirim
    $a = $conn->prepare("SELECT alamat FROM pembeli WHERE id_user = ?");
    $a->bind_param("i", $id_user);
    $a->execute();
    $alamat = trim((string)($a->get_result()->fetch_assoc()['alamat'] ?? ''));
    if ($alamat === '') {
        throw new RuntimeException('Alamat belum diisi di akun kamu.');
    }

    // isi keranjang
    $k = $conn->prepare("SELECT nama, harga, jumlah FROM keranjang WHERE id_user = ?");
    $k->bind_param("i", $id_user);
    $k->execute();
    $items = $k->get_result()->fetch_all(MYSQLI_ASSOC);
    if (!$items) throw new RuntimeException('Keranjang masih kosong.');

    $total = 0;
    foreach ($items as $it) $total += $it['harga'] * $it['jumlah'];

    // header pesanan
    $ps = $conn->prepare("INSERT INTO pesanan (id_user, total, alamat, status, tanggal) VALUES (?, ?, ?, 'pending', NOW())");
    $ps->bind_param("iis", $id_user, $total, $alamat);
    $ps->execute();
    $id_pesanan = $conn->insert_id;

    // detail pesanan
    $det = $conn->prepare("INSERT INTO detail_pesanan (id_pesanan, nama, harga, jumlah) VALUES (?, ?, ?, ?)");
    foreach ($items as $it) {
        $det->bind_param("isii", $id_pesanan, $it['nama'], $it['harga'], $it['jumlah']);
        $det->execute();
    }

    // kosongkan keranjang
    $hapus = $conn->prepare("DELETE FROM keranjang WHERE id_user = ?");
    $hapus->bind_param("i", $id_user);
    $hapus->execute();

    $conn->commit();
    header('Location: ../pesanan.php?baru=' . $id_pesanan);
} catch (Throwable $err) {
    $conn->rollback();
    $pesan = $err instanceof RuntimeException ? $err->getMessage() : 'Checkout gagal, coba lagi.';
    alert_pindah($pesan, '../keranjang.php');
}
