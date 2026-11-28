<?php
// navbar untuk halaman keranjang & pesanan (sama kayak header di index.php)
?>
<header class="main-header">
  <div class="navbar">
    <div class="left-nav">
      <a href="index.php" class="logo">STEP UP</a>
    </div>
    <div class="center-nav"></div>
    <div class="right-nav">
      <?php if (isset($_SESSION['nama'])): ?>
        <a href="pesanan.php">Halo, <?= e($_SESSION['nama']) ?></a>
        <a href="koneksi/logout.php"><img src="icons/icons8-log-out-30.png" alt=""> Logout</a>
      <?php else: ?>
        <a href="login.php"><img src="icons/icons8-log-in-32.png" alt="">Login</a>
      <?php endif; ?>
      <a href="keranjang.php"><img src="icons/icons8-shopping-basket-32.png" alt="">Keranjang</a>
    </div>
  </div>
</header>
