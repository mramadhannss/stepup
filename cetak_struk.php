<?php
require('vendor/fpdf.php');
require('koneksi/koneksi.php');       // session + $conn
require('koneksi/fungsi.php');
wajib_login();
date_default_timezone_set('Asia/Jakarta');   // biar jam cetak sesuai WIB

// FPDF pakai encoding Latin-1, jadi teks UTF-8 (misal tanda ’) dikonversi dulu
function t($teks) {
    return iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', (string)$teks);
}

$id      = (int)($_GET['id'] ?? 0);
$id_user = (int)$_SESSION['id_user'];

// pesanan harus milik user yang login
$q = $conn->prepare(
  "SELECT ps.*, pb.nama, pb.no_telp
   FROM pesanan ps JOIN pembeli pb ON pb.id_user = ps.id_user
   WHERE ps.id_pesanan = ? AND ps.id_user = ?"
);
$q->bind_param("ii", $id, $id_user);
$q->execute();
$ps = $q->get_result()->fetch_assoc();
if (!$ps) {
    die("Pesanan tidak ditemukan.");
}

$d = $conn->prepare("SELECT nama, harga, jumlah FROM detail_pesanan WHERE id_pesanan = ?");
$d->bind_param("i", $id);
$d->execute();
$items = $d->get_result()->fetch_all(MYSQLI_ASSOC);

// tinggi kertas dihitung dari jumlah barang (lebar struk 80 mm)
$tinggi = 95;
foreach ($items as $it) $tinggi += ceil(strlen($it['nama']) / 28) * 4 + 5;
$tinggi += ceil(strlen($ps['alamat']) / 36) * 4;

$pdf = new FPDF('P', 'mm', array(80, $tinggi));
$pdf->SetMargins(5, 5, 5);
$pdf->SetAutoPageBreak(false);
$pdf->AddPage();

// Logo + judul
if (file_exists('iconbrowser/Shoes Icon Browser.jpg')) {
    $pdf->Image('iconbrowser/Shoes Icon Browser.jpg', 5, 5, 12);
}
$pdf->SetFont('Arial', 'B', 13);
$pdf->SetXY(20, 6);
$pdf->Cell(55, 6, 'STEP UP STORE', 0, 1, 'L');
$pdf->SetFont('Arial', '', 8);
$pdf->SetX(20);
$pdf->Cell(55, 4, 'Struk Pembelian', 0, 1, 'L');

// Garis
$pdf->Line(5, 20, 75, 20);

// Info pesanan
$pdf->SetFont('Arial', '', 9);
$pdf->SetXY(5, 23);
$pdf->Cell(22, 5, 'No. Pesanan', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$pdf->Cell(45, 5, '#' . $ps['id_pesanan'], 0, 1);

$pdf->Cell(22, 5, 'Tanggal', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$pdf->Cell(45, 5, date('d-m-Y H:i', strtotime($ps['tanggal'])), 0, 1);

$pdf->Cell(22, 5, 'Pembeli', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$pdf->Cell(45, 5, t($ps['nama']), 0, 1);

$pdf->Cell(22, 5, 'No. HP', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$pdf->Cell(45, 5, t($ps['no_telp']), 0, 1);

$pdf->Ln(1);
$pdf->Line(5, $pdf->GetY(), 75, $pdf->GetY());
$pdf->Ln(2);

// Daftar barang
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(70, 5, 'Barang', 0, 1);
$pdf->SetFont('Arial', '', 9);
foreach ($items as $it) {
    $pdf->MultiCell(70, 4, t($it['nama']), 0, 'L');
    $pdf->Cell(40, 5, $it['jumlah'] . ' x ' . rupiah($it['harga']), 0, 0);
    $pdf->Cell(30, 5, rupiah($it['jumlah'] * $it['harga']), 0, 1, 'R');
    $pdf->Ln(1);
}

$pdf->Line(5, $pdf->GetY(), 75, $pdf->GetY());
$pdf->Ln(2);

// Total
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(30, 6, 'TOTAL', 0, 0);
$pdf->Cell(40, 6, rupiah($ps['total']), 0, 1, 'R');

// Status + alamat
$pdf->SetFont('Arial', '', 9);
$pdf->Ln(2);
$pdf->Cell(22, 5, 'Status', 0, 0);
$pdf->Cell(3, 5, ':', 0, 0);
$pdf->Cell(45, 5, strtoupper($ps['status']), 0, 1);
$pdf->Cell(70, 5, 'Dikirim ke:', 0, 1);
$pdf->MultiCell(70, 4, t($ps['alamat']), 0, 'L');

// Penutup
$pdf->Ln(4);
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(70, 4, 'Terima kasih sudah belanja di StepUp!', 0, 1, 'C');
$pdf->Cell(70, 4, 'Dicetak: ' . date('d-m-Y H:i'), 0, 1, 'C');

$pdf->Output('I', 'struk-pesanan-' . $ps['id_pesanan'] . '.pdf');
