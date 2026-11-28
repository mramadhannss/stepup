<?php
include('koneksi.php');
include('fungsi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../keranjang.php'); exit; }
wajib_login('../');

$id_user = (int)$_SESSION['id_user'];
$id      = (int)($_POST['id_keranjang'] ?? 0);
$aksi    = $_POST['aksi'] ?? '';

// hanya baris keranjang milik user ini
$s = $conn->prepare("SELECT jumlah FROM keranjang WHERE id_keranjang = ? AND id_user = ?");
$s->bind_param("ii", $id, $id_user);
$s->execute();
$row = $s->get_result()->fetch_assoc();

if ($row) {
    $baru = $row['jumlah'] + ($aksi === 'tambah' ? 1 : -1);
    if ($baru <= 0) {
        $d = $conn->prepare("DELETE FROM keranjang WHERE id_keranjang = ? AND id_user = ?");
        $d->bind_param("ii", $id, $id_user);
        $d->execute();
    } else {
        $u = $conn->prepare("UPDATE keranjang SET jumlah = ? WHERE id_keranjang = ? AND id_user = ?");
        $u->bind_param("iii", $baru, $id, $id_user);
        $u->execute();
    }
}
header('Location: ../keranjang.php');
