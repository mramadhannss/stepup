<?php
// fungsi bantu (dipakai keranjang, pesanan, struk, dan file di folder koneksi)
function rupiah($angka) {
    return 'Rp ' . number_format((int)$angka, 0, ',', '.');
}

function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// path gambar ada spasi, jadi di-encode per segmen
function img_url($path) {
    return implode('/', array_map('rawurlencode', explode('/', $path)));
}

// tampilkan alert lalu pindah halaman (gaya sama kayak ceklogin.php)
function alert_pindah($pesan, $url) {
    echo "<script>alert(" . json_encode($pesan) . "); window.location=" . json_encode($url) . ";</script>";
    exit;
}

function wajib_login($prefix = '') {
    if (!isset($_SESSION['id_user'])) {
        alert_pindah('Login dulu ya.', $prefix . 'login.php');
    }
}
