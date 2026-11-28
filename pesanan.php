<?php
include('koneksi/koneksi.php');
include('koneksi/fungsi.php');
wajib_login();

$id_user = (int)$_SESSION['id_user'];

$s = $conn->prepare("SELECT * FROM pesanan WHERE id_user = ? ORDER BY id_pesanan DESC");
$s->bind_param("i", $id_user);
$s->execute();
$pesanan = $s->get_result()->fetch_all(MYSQLI_ASSOC);

$d = $conn->prepare("SELECT nama, harga, jumlah FROM detail_pesanan WHERE id_pesanan = ?");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan Saya - StepUp Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/tambahan.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="page-wrap">
  <h1>Pesanan Saya</h1>

  <?php if (isset($_GET['baru'])): ?>
    <div class="alert alert-success d-flex justify-content-between align-items-center">
      <span>Checkout berhasil! Pesanan #<?= (int)$_GET['baru'] ?> sudah dibuat.</span>
      <a href="cetak_struk.php?id=<?= (int)$_GET['baru'] ?>" target="_blank" class="btn btn-success">
        <i class="fas fa-print"></i> Cetak Struk
      </a>
    </div>
  <?php endif; ?>

  <?php if (!$pesanan): ?>
    <div class="empty-box">Belum ada pesanan.</div>
  <?php endif; ?>

  <?php foreach ($pesanan as $ps): ?>
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><strong>Pesanan #<?= (int)$ps['id_pesanan'] ?></strong> &middot; <?= e(date('d M Y H:i', strtotime($ps['tanggal']))) ?></span>
        <span>
          <span class="badge text-bg-secondary"><?= e($ps['status']) ?></span>
          <a href="cetak_struk.php?id=<?= (int)$ps['id_pesanan'] ?>" target="_blank" class="btn btn-sm btn-outline-dark ms-2">
            <i class="fas fa-print"></i> Struk
          </a>
        </span>
      </div>
      <ul class="list-group list-group-flush">
        <?php
          $d->bind_param("i", $ps['id_pesanan']);
          $d->execute();
          foreach ($d->get_result() as $it): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span><?= e($it['nama']) ?> &times; <?= (int)$it['jumlah'] ?></span>
            <span><?= rupiah($it['harga'] * $it['jumlah']) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="card-footer d-flex justify-content-between">
        <small class="text-muted">Dikirim ke: <?= e($ps['alamat']) ?></small>
        <strong><?= rupiah($ps['total']) ?></strong>
      </div>
    </div>
  <?php endforeach; ?>
</main>
</body>
</html>
