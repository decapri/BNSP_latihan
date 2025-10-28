<?php
include("../config/koneksi.php");
session_start();

// Ambil data user dari session (jika sudah login)
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Pengunjung';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
?>


<!DOCTYPE html>
<html lang="en">
  <style>
    body {
      font-family: "Poppins", sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
      scroll-behavior: smooth;
    }

    /* ===== HEADER / NAVBAR ===== */
    .navbar {
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      transition: top 0.4s ease;
      background: rgba(255, 255, 255, 0.9);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      backdrop-filter: blur(10px);
    }

    .navbar-brand {
      font-weight: 600;
      font-size: 1.3rem;
      color: #6a5acd !important;
      
    }

    .nav-link {
      color: #444 !important;
      font-weight: 500;
      transition: 0.3s;
    }

    /* .nav-link:hover,
    .nav-link.active {
      color: #6a5acd !important;
      box-shadow: 0 0 10px rgba(139, 92, 246, 0.6);
    } */

    /* ===== CAROUSEL ===== */
    .carousel-item img {
      height: 75vh;
      width: 100%;
      object-fit: cover;
      filter: brightness(85%);
      padding: 10px;

    }

    .carousel-caption {
      bottom: 50%;
      text-align: center;
    }

    .carousel-caption h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #ffdfef; /* warna lembut kontras */
        text-shadow: 0 4px 8px rgba(0, 0, 0, 0.6);
        margin-bottom: 10px;
    }

    .carousel-caption p {
        font-size: 1.2rem;
        color: #fff;
        font-weight: 500;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
    }

    /* ===== ABOUT SECTION ===== */
    .about {
      margin: 100px auto 60px;
      text-align: center;
      background: white;
      border-radius: 17px;
      padding: 60px 20px;
      width: 80%;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5);
    }

    .about h2 {
      color: #6a5acd;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .about p {
      color: #444;
      font-size: 1rem;
      line-height: 1.7;
    }

    /* ===== FOOTER ===== */
    footer {
      background:white;
      color: black;
      text-align: center;
      padding: 25px 10px;
    }

    .footer-icons img {
      width: 30px;
      margin: 0 10px;
      transition: transform 0.3s;
      filter: brightness(95%);
    }

    .footer-icons img:hover {
      transform: scale(1.1);
      filter: brightness(110%);
    }

    .footer-copy {
      font-size: 0.9rem;
      margin-top: 10px;
      opacity: 0.9;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
      .carousel-item img {
        height: 55vh;
      }
      .carousel-caption h1 {
        font-size: 1.8rem;
      }
    }
  </style>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand">
        <img src="..\assets\logo.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
        MIX TAPE
        </a>
    <ul class="nav justify-content-end">
    <ul class="nav nav-pills">
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="index.php">Beranda</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="../models/laguList.php">Lagu</a>
    </li>
    <?php if (isset($_SESSION['username'])): ?>
          <!-- User sudah login -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Hi👋 <?= htmlspecialchars($username) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if ($role === 'admin'): ?>
                <li><a class="dropdown-item" href="tabel.php">Admin</a></li>
              <?php else: ?>
                <li><a class="dropdown-item" href="../models/laguList.php">Client</a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="../controller/logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <!-- Belum login -->
          <li class="nav-item">
            <a class="nav-link" href="../view/login.php">Login</a>
          </li>
        <?php endif; ?>
</ul>
    </li>
</ul>
   </div>
</nav>
</head>



<body>
<div class="main-content-center">
    <div id="carouselExampleCaptions" class="carousel slide">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 5"></button>
  
</div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../assets/seventeen.jfif" class="d-block w-100" alt="Seventeen">
      <div class="carousel-caption d-none d-md-block">
         <h1>🎵 Annyeong! 👋</h1>
    <p>
      Selamat datang di 
      <strong>MIX TAPE</strong>
    </p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../assets/bp.jfif" class="d-block w-100" alt="Blackpink">
      <div class="carousel-caption d-none d-md-block">
          <h1>🎵 Annyeong! 👋</h1>
    <p>
      Selamat datang di 
      <strong>MIX TAPE</strong>
    </p>
      </div>
    </div>
     <div class="carousel-item">
      <img src="../assets/treasure.jfif" class="d-block w-100" alt="Treasure">
      <div class="carousel-caption d-none d-md-block">
          <h1>🎵 Annyeong! 👋</h1>
    <p>
      Selamat datang di 
      <strong>MIX TAPE</strong>
    </p>
      </div>
    </div>
     <div class="carousel-item">
      <img src="../assets/h2h.jfif" class="d-block w-100" alt="Hearts2Hearts">
      <div class="carousel-caption d-none d-md-block">
          <h1>🎵 Annyeong! 👋</h1>
    <p>
      Selamat datang di 
      <strong>MIX TAPE</strong>
    </p>
      </div>
    </div>
     <div class="carousel-item">
      <img src="../assets/cortis.jfif" class="d-block w-100" alt="Cortis">
      <div class="carousel-caption d-none d-md-block">
          <h1>🎵 Annyeong! 👋</h1>
    <p>
      Selamat datang di 
      <strong>MIX TAPE</strong>
    </p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

  <section class="about">
    <h2>Tentang MIXTAPE</h2>
    <p>
      MIXTAPE dibuat sebagai ruang kreatif untuk para pecinta musik. Kamu bisa menambahkan lagu, membagikan rekomendasi,
      dan berkolaborasi dengan pengguna lain untuk membuat playlist unikmu sendiri.
    </p>
  </section>
</div>
</body>




<footer class="footer">
      <div class="footer-container">
        <p class="footer-text">🎧 Berikan ide & saran lagu favoritmu!</p>

        <div class="footer-icons">
          <!-- Spotify -->
          <a href="https://open.spotify.com/user/3siyfcv5ndy7873wvjnlcs1xl?si=_ASZTX5fR2a8I5csm9DpXA" target="_blank" title="Spotify">
            <img src="../assets/spotify.png" alt="Spotify">
          </a>

          <!-- Instagram -->
          <a href="https://www.instagram.com/destyninth_?igsh=MWp4b3c3dHNhMmJ1bQ==" target="_blank" title="Instagram">
            <img src="../assets/instagram.png" alt="Instagram">
          </a>

          <!-- WhatsApp -->
          <a href="https://wa.me/6281270707067?text=Hai%20saya%20punya%20ide%20lagu%20nih!" target="_blank" title="WhatsApp">
            <img src="../assets/whatsapp.png" alt="WhatsApp">
          </a>
        </div>

        <p class="footer-copy">© <?= date('Y') ?> MIX TAPE — Baddest Universe</p>
      </div>
    </footer>
</html>