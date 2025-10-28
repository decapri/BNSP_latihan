<?php
include("../config/koneksi.php");
session_start();

// Ambil data user dari session (jika sudah login)
$username = isset($_SESSION['username']) ? $_SESSION['username'] : ' ';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;


// Cek apakah user mencari sesuatu
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : "";
if ($search) {
  $sql = "SELECT * FROM songs WHERE judul LIKE '%$search%' OR penyanyi LIKE '%$search%' ORDER BY id_song DESC";
} else {
  $sql = "SELECT * FROM songs ORDER BY id_song DESC";
}
$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Lagu</title>
  <style>
    body { background-color: #111; color: #fff; font-family: 'Poppins', sans-serif; }
    .search-bar {
      text-align: center;
      margin: 30px 0;
      color: gainsboro;
      border-color: #111;
      outline: #111;
    }
    .search-bar input {
      width: 90%;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #111; /* garis border awal */
      outline: none; /* hilangkan outline default */
      transition: 0.3s; /* efek smooth saat focus */
    }

    .search-bar button {
      padding: 10px 15px;
      border: none;
      background: #007bff;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      margin-left: 5px;
    }
    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      padding: 20px;
    }
    .card {
      background: #222;
      border-radius: 10px;
      overflow: hidden;
      text-align: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
      transition: transform 0.2s;
    }
    .card:hover { transform: scale(1.03); }
    .card img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
    .card h3 { margin: 10px 0 5px; }
    .card p { margin: 3px 0; font-size: 14px; }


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

    .nav-link:hover,
    .nav-link.active {
      color: #6a5acd !important;
      box-shadow: 0 0 10px rgba(139, 92, 246, 0.6);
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
        <a class="nav-link" href="../view/index.php">Beranda</a>
    </li>
    <li class="nav-item">
        <a class="nav-link active" aria-current="page" href="../models/laguList.php">Lagu</a>
    </li>
    <?php if (isset($_SESSION['username'])): ?>
          <!-- User sudah login -->
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Hi👋 <?= htmlspecialchars($username) ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <?php if ($role === 'admin'): ?>
                <li><a class="dropdown-item" href="../view/tabel.php">Admin</a></li>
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
  <h2 style="text-align:center; margin-top:20px;">🎵 Daftar Lagu</h2>

  <!-- 🔍 Search Bar -->
  <div class="search-bar">
    <form method="GET">
      <input type="text" name="search" placeholder="Cari judul atau penyanyi..." value="<?= htmlspecialchars($search); ?>">
      <button type="submit">Cari</button>
    </form>
  </div>

  <div class="grid">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="card">
          <img src="..\assets\<?php echo $row['cover']; ?>" alt="Cover Lagu">
          <div class="info">
            <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
            <p><b>Penyanyi:</b> <?php echo htmlspecialchars($row['penyanyi']); ?></p>
            <p><b>Tahun:</b> <?php echo $row['tahun']; ?></p>
            <p><b>Kategori:</b> <?php echo $row['kategori']; ?></p>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="text-align:center;">Tidak ada hasil untuk "<b><?= htmlspecialchars($search); ?></b>"</p>
    <?php endif; ?>
  </div>
</body>
</html>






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