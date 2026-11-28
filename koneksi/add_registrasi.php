<?php
include('koneksi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../registrasi.php'); exit; }

$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$no_hp  = trim($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$pass   = $_POST['password'] ?? '';

function balik($pesan) {
    echo "<script>alert(" . json_encode($pesan) . "); window.location='../registrasi.php';</script>";
    exit;
}

if ($nama === '' || $email === '' || $no_hp === '' || $alamat === '' || $pass === '') balik('Semua kolom wajib diisi!');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) balik('Format email tidak valid!');
if (!preg_match('/^\+?[0-9]{8,15}$/', $no_hp)) balik('No. HP harus angka (8-15 digit).');
if (strlen($pass) < 6) balik('Password minimal 6 karakter!');

$password = password_hash($pass, PASSWORD_DEFAULT);

$cek = $conn->prepare("SELECT id_user FROM pembeli WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) balik('Email sudah terdaftar!');

$stmt = $conn->prepare("INSERT INTO pembeli (nama, email, password, no_telp, alamat) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $email, $password, $no_hp, $alamat);

if ($stmt->execute()) {
    echo "<script>alert('Registrasi berhasil, silakan login'); window.location='../login.php';</script>";
} else {
    balik('Registrasi gagal!');
}
$conn->close();
