<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StepUp Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>
  <link rel="stylesheet" href="css/main.css">
  <link rel="icon" href="iconbrowser/Shoes Icon Browser.jpg">
</head>
<body>
  <header class="main-header">
    <div class="navbar">
      <div class="left-nav">
        <a href="index.php" class="logo">STEP UP</a>
      </div>

      <div class="center-nav">
        <form action="" method="get">
          <input type="search" name="searchbar" placeholder="Cari sepatu idealmu di sini">
          <button type="submit">Cari</button>
        </form>
      </div>
      <div class="right-nav">
        <?php if (isset($_SESSION['nama'])): ?>
          <a href="pesanan.php">Halo, <?= htmlspecialchars($_SESSION['nama']) ?></a>
          <a href="koneksi/logout.php"><img src="icons/icons8-log-out-30.png"> Logout</a>
        <?php else: ?>
          <a href="login.php"><img src="icons/icons8-log-in-32.png" alt="">Login</a>
        <?php endif; ?>
        <a href="keranjang.php"><img src="icons/icons8-shopping-basket-32.png" alt="">Keranjang</a>
      </div>
    </div>
  </header>
    <main>
      <section class="hero">
        <div id="carouselExampleIndicators" class="carousel slide">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" aria-label="Slide 5"></button>
          </div>
          <div class="carousel-inner">
            <div class="carousel-item active">
              <video class="d-block w-100" autoplay muted loop playsinline>
                <source src="Carousel Produk/Carousel4.mp4" type="video/mp4">
              </video>
            </div>
            <div class="carousel-item">
              <video class="d-block w-100" autoplay muted loop playsinline>
                <source src="Carousel Produk/Carousel8.mp4" type="video/mp4">
              </video>
            </div>
            <div class="carousel-item">
              <video class="d-block w-100" autoplay muted loop playsinline>
                <source src="Carousel Produk/Carousel5.mp4" type="video/mp4">
              </video>
            </div>
            <div class="carousel-item">
              <img src="Carousel Produk/Carousel6.jpg" class="d-block w-100" alt="">
            </div>
            <div class="carousel-item">
              <img src="Carousel Produk/Carousel7.jpg" class="d-block w-100" alt="">
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </section>

      <section class="product" id="katalog">
        <div class="section-head">
          <h2>Men Categories</h2>
        </div>
        <div class="product-grid">
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/Puma Suede.webp" alt="Ballet Shoes Jennie">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Puma Suede </h3>
              <p class="product-price">Rp 2.400.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/adidas Samba White Black.jpg" alt="Sneakers Classic">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Samba White Black</h3>
              <p class="product-price">Rp 1.260.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/Adidas SL2.jpg" alt="Adidas Spezial">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Original SL 72 OG W Silhouette</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/adidas Samba White.jpg" alt="Adidas Superstar Black">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Samba White</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/Adidas Superstar White.jpg" alt="Adidas SL 72 OG W Silhouette">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Originals Superstar White</h3>
              <p class="product-price">Rp 1.280.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/Converse 70 chuck.webp" alt="Sneakers Classic">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Converse 70 Chuck</h3>
              <p class="product-price">Rp 1.729.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Men/New Balance 9060 Brown.webp" alt="Converse 70 Chuck High">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">New Balance 9060 Brown</h3>
              <p class="product-price">Rp 1.399.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="IMages Men/Adidas Spezial.jpg" alt="Adidas Superstar White">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Spezial Blue</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
        </div>
      </section>

      <section class="product" id="katalog">
        <div class="section-head">
          <h2>Women Categories</h2>
        </div>
        <div class="product-grid">
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/Adidas Ballet Shoe Jennie.webp" alt="Ballet Shoes Jennie">
            </div>
            <div class="product-info">
              <p class="product-category">Sport</p>
              <h3 class="product-name">ADIDAS ORIGINALS BY JENNIE SUPERSTAR SQ BALLET SHOES</h3>
              <p class="product-price">Rp 2.400.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/Adidas Samba Ballet.png" alt="Sneakers Classic">
            </div>
            <div class="product-info">
              <p class="product-category">Sport</p>
              <h3 class="product-name">adidas Samba Ballet</h3>
              <p class="product-price">Rp 1.260.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/ADIDAS SAMBA OG W.png" alt="Adidas Spezial">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Samba OG W</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/adidas tokyo women's sneakers - white.jpg" alt="Adidas Superstar Black">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Tokyo Women’s Sneakers - White</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/Converse Chuck Taylor All Star Lift.jpg" alt="Adidas SL 72 OG W Silhouette">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Converse Chuck Taylor All Star Lift</h3>
              <p class="product-price">Rp 1.280.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/NB 983 unisex sneakers - pink.jpg" alt="Sneakers Classic">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">New Balance 983 Unisex Sneakers - Pink</h3>
              <p class="product-price">Rp 1.729.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/HOKA Bondi 9.webp" alt="Converse 70 Chuck High">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">HOKA Bondi 9</h3>
              <p class="product-price">Rp 1.399.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Women/Converse Run Star Trainer.jpg" alt="Adidas Superstar White">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Converse Run Star Trainer</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
        </div>
      </section>

      <section class="product" id="katalog">
        <div class="section-head">
          <h2>Kids Categories</h2>
        </div>
        <div class="product-grid">
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/adidas adistar control 5 led disney kids' play schol sneakers.jpg" alt="Ballet Shoes Jennie">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Adistar Control 5 LED Disney Kids’ Play School Sneakers</h3>
              <p class="product-price">Rp 2.400.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/adidas samba jane c kids' play school sneakers.jpg" alt="Sneakers Classic">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Samba Jane C Kids’ Play School Sneakers</h3>
              <p class="product-price">Rp 1.260.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/Adidas Samba Kids Toy Story.jpg" alt="Adidas Spezial">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Samba Kids Toy Story</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/ADIDAS SAMBA KIDS WHITE.jpg" alt="Adidas Superstar Black">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">adidas Samba Kids White</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/Converse ctas easy-on mystical rainbows unisex's sneakers.jpg" alt="Adidas SL 72 OG W Silhouette">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Converse CTAS Easy-On Mystical Rainbows Unisex Sneakers</h3>
              <p class="product-price">Rp 1.280.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/New Balance 574 Hook & Loop Boys Play School Sneakers.jpg" alt="Sneakers Classic">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Jordan Air Jordan 1 Low</h3>
              <p class="product-price">Rp 1.729.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/Nike jordan spizike low kids' grade school basketball shoes.jpg" alt="Converse 70 Chuck High">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Nike Jordan Spizike Low Kids’ Grade School Basketball Shoes</h3>
              <p class="product-price">Rp 1.399.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
          <article class="product-card">
            <div class="product-img">
              <img src="Images Kids/Skechers Max Run Girl's Lifestyle Shoes.jpg" alt="Adidas Superstar White">
            </div>
            <div class="product-info">
              <p class="product-category">Sneakers</p>
              <h3 class="product-name">Skechers Max Run Girl’s Lifestyle Shoes</h3>
              <p class="product-price">Rp 1.900.000</p>
            </div>
            <div class="keranjang">
              <a href="">Tambah ke Keranjang</a>
            </div>
          </article>
        </div>
      </section>

      <section class="feature">
        <a href="#" class="feature-poster">
          <img src="Features Image Product 1/Adidas Gazelle Spezial Samba.jpg" alt="Adidas Gazelle Spezial Samba">
          <h2>ADIDAS ORIGINAL: SAMBA, GAZELLE, SPEZIAL.</h2>
          <span class="feature-link">Special Release</span>
        </a>

        <div class="feature-products">
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk1.jpg" alt="Adidas Original - Gazelle">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Gazelle</h3>
            <p class="feature-price">Rp 2.070.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk2.jpg" alt="Adidas Original - Gazelle">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Gazelle</h3>
            <p class="feature-price">Rp 1.700.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk3.jpg" alt="Adidas Original - Gazelle">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Gazelle</h3>
            <p class="feature-price">Rp 1.500.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk4.jpg" alt="Adidas Original - Spezial">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Spezial</h3>
            <p class="feature-price">Rp 1.700.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk5.jpg" alt="Adidas Original - Spezial">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Spezial</h3>
            <p class="feature-price">Rp 1.899.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk6.jpg" alt="Adidas Original - Spezial">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Spezial</h3>
            <p class="feature-price">Rp 1.899.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk7.jpg" alt="Adidas Original - Samba">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Samba</h3>
            <p class="feature-price">Rp 2.199.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk8.jpg" alt="Adidas Original - Samba">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Samba</h3>
            <p class="feature-price">Rp 1.760.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
          <article class="feature-card">
            <div class="feature-img">
              <img src="Features Image Product 1/FeatureProduk9.jpg" alt="Adidas Original - Samba">
            </div>
            <p class="feature-brand">Adidas</p>
            <h3 class="feature-name">Adidas Original - Samba</h3>
            <p class="feature-price">Rp 1.999.000</p>
            <a href="" class="feature-keranjang">Tambah ke keranjang</a>
          </article>
        </div>
      </section>
    </main>
    <!-- Footer -->
    <footer class="text-center text-lg-start bg-body-tertiary text-muted">
      <!-- Section: Social media -->
      <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
        <div class="me-5 d-none d-lg-block">
          <span>Get connected with us on social networks:</span>
        </div>
        <div>
          <a href="" class="me-4 text-reset"><i class="fab fa-facebook-f"></i></a>
          <a href="" class="me-4 text-reset"><i class="fab fa-twitter"></i></a>
          <a href="" class="me-4 text-reset"><i class="fab fa-google"></i></a>
          <a href="" class="me-4 text-reset"><i class="fab fa-instagram"></i></a>
          <a href="" class="me-4 text-reset"><i class="fab fa-linkedin"></i></a>
          <a href="" class="me-4 text-reset"><i class="fab fa-github"></i></a>
        </div>
      </section>

      <!-- Section: Links  -->
      <section>
        <div class="container text-center text-md-start mt-5">
          <div class="row mt-3">
            <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
              <h6 class="text-uppercase fw-bold mb-4">
                <i class="fas fa-gem me-3"></i>Step Up
              </h6>
              <p>
                Step into your style. Discover footwear for every moment, every move, and every journey.
              </p>
            </div>
            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
              <h6 class="text-uppercase fw-bold mb-4">SHOP</h6>
              <p><a href="men.html" class="text-reset">Men</a></p>
              <p><a href="women.html" class="text-reset">Women</a></p>
              <p><a href="kids.html" class="text-reset">Kids</a></p>
            </div>
            <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
              <h6 class="text-uppercase fw-bold mb-4">Customer Service</h6>
              <p><a href="contact.html" class="text-reset">Contact Us</a></p>
              <p><a href="faq.html" class="text-reset">FAQ</a></p>
              <p><a href="shipping.html" class="text-reset">Shipping Policy</a></p>
              <p><a href="returns.html" class="text-reset">Returns & Exchanges</a></p>
            </div>
            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
              <h6 class="text-uppercase fw-bold mb-4">Get In Touch</h6>
              <p><i class="fas fa-home me-3"></i> Indonesia, Jakarta, Thamrin</p>
              <p><i class="fas fa-envelope me-3"></i> hello@stepup.com</p>
              <p><i class="fas fa-phone me-3"></i> +62 812-7394-5061</p>
              <p><i class="fas fa-print me-3"></i> +62 859-5331-8544</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Copyright -->
      <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
        © 2026 Copyright:
        <a class="text-reset fw-bold" href="index.html">StepUpStore.com</a>
      </div>
    </footer>
  <script>
    // Tombol "Tambah ke Keranjang": ambil nama, kategori, harga, gambar dari kartu produknya,
    // lalu kirim (POST) ke koneksi/add_keranjang.php
    document.querySelectorAll('.product-card, .feature-card').forEach(function (kartu) {
      var tombol = kartu.querySelector('.keranjang a, .feature-keranjang');
      if (!tombol) return;

      tombol.addEventListener('click', function (e) {
        e.preventDefault();

        var kategori = kartu.querySelector('.product-category, .feature-brand');
        var data = {
          nama:     kartu.querySelector('.product-name, .feature-name').textContent.trim(),
          kategori: kategori ? kategori.textContent.trim() : '',
          harga:    kartu.querySelector('.product-price, .feature-price').textContent.replace(/\D/g, ''),
          gambar:   kartu.querySelector('img').getAttribute('src')
        };

        var form = document.createElement('form');
        form.method = 'POST';
        form.action = 'koneksi/add_keranjang.php';
        for (var k in data) {
          var input = document.createElement('input');
          input.type = 'hidden';
          input.name = k;
          input.value = data[k];
          form.appendChild(input);
        }
        document.body.appendChild(form);
        form.submit();
      });
    });
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>