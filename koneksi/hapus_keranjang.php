<?php
include('koneksi.php');
include('fungsi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../keranjang.php'); exit; }
wajib_login('../');

$id_user = (int)$_SESSION['id_user'];
$id      = (int)($_POST['id_keranjang'] ?? 0);

$d = $conn->prepare("DELETE FROM keranjang WHERE id_keranjang = ? AND id_user = ?");
$d->bind_param("ii", $id, $id_user);
$d->execute();

header('Location: ../keranjang.php');
