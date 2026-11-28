<?php
include('koneksi/koneksi.php');
include('koneksi/fungsi.php');
wajib_login();

$id_user = (int)$_SESSION['id_user'];
$s = $conn->prepare("SELECT * FROM keranjang WHERE id_user = ? ORDER BY id_keranjang DESC");
$s->bind_param("i", $id_user);
$s->execute();
$items = $s->get_result()->fetch_all(MYSQLI_ASSOC);

$total = 0;
foreach ($items as $it) $total += $it['harga'] * $it['jumlah'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang - StepUp Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/tambahan.css">
</head>
<body>
<?php include 'navbar.php'; ?>
<main class="page-wrap">
  <h1>Keranjang Belanja</h1>

  <?php if (!$items): ?>
    <div class="empty-box">
      <p>Keranjang kamu masih kosong.</p>
      <a href="index.php" class="btn btn-dark">Mulai belanja</a>
    </div>
  <?php else: ?>
    <?php foreach ($items as $it): ?>
      <div class="cart-row">
        <img src="<?= e(img_url($it['gambar'])) ?>" alt="<?= e($it['nama']) ?>">
        <div class="info">
          <h3><?= e($it['nama']) ?></h3>
          <div class="text-muted small"><?= e($it['kategori']) ?> &middot; <?= rupiah($it['harga']) ?></div>
        </div>
        <div class="qty">
          <form method="POST" action="koneksi/update_keranjang.php">
            <input type="hidden" name="id_keranjang" value="<?= (int)$it['id_keranjang'] ?>">
            <input type="hidden" name="aksi" value="kurang">
            <button type="submit">&minus;</button>
          </form>
          <strong><?= (int)$it['jumlah'] ?></strong>
          <form method="POST" action="koneksi/update_keranjang.php">
            <input type="hidden" name="id_keranjang" value="<?= (int)$it['id_keranjang'] ?>">
            <input type="hidden" name="aksi" value="tambah">
            <button type="submit">+</button>
          </form>
        </div>
        <div style="width:130px;text-align:right"><strong><?= rupiah($it['harga'] * $it['jumlah']) ?></strong></div>
        <form method="POST" action="koneksi/hapus_keranjang.php" onsubmit="return confirm('Hapus barang ini?')">
          <input type="hidden" name="id_keranjang" value="<?= (int)$it['id_keranjang'] ?>">
          <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
        </form>
      </div>
    <?php endforeach; ?>

    <div class="cart-total">
      <span>Total</span>
      <span><?= rupiah($total) ?></span>
    </div>
    <form method="POST" action="koneksi/checkout.php" class="mt-3 text-end">
      <button type="submit" class="btn btn-dark btn-lg">Checkout</button>
    </form>
  <?php endif; ?>
</main>
</body>
</html>
