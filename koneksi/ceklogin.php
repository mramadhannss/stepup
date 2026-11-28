<?php
include('koneksi.php');   // session_start() sudah ada di koneksi.php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../login.php'); exit; }

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT id_user, nama, password FROM pembeli WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama']    = $user['nama'];
        header("Location: ../index.php");
        exit;
    }
}

echo "<script>alert('Email atau Password salah!'); window.location='../login.php';</script>";

$stmt->close();
$conn->close();
