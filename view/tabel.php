<?php
include("../config/koneksi.php");
session_start();

// Ambil data user dari session (jika sudah login)
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'Pengunjung';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : null;


if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?pesan=belum_login");
  exit;
}

// Pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, $_GET['search']) : "";
if ($search) {
  $result = mysqli_query($koneksi, "SELECT * FROM songs WHERE judul LIKE '%$search%' OR penyanyi LIKE '%$search%' ORDER BY id_song DESC");
} else {
  $result = mysqli_query($koneksi, "SELECT * FROM songs ORDER BY id_song DESC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - Kelola Lagu</title>
  <style>

    body { 
      background: #f7f7f7; 
      font-family: 'Poppins', sans-serif;
      position:relative; 
    }
    
    h2{
      padding-top: 50px;
      padding-bottom: 50px;
    }

    .search-bar {
      text-align: center;
      color: gainsboro;
      border-color: #111;
      outline: #111;
    }
    .search-bar input {
      width: 85%;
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

    table {
      width: 90%;
      margin: auto;
      margin-top: 0;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      border-color: #111;

    }
    th{
      background-color: #333;
      color: #fff;
      text-align: center;
      vertical-align: middle;
    } 
    td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: center;
      vertical-align: middle;
    }
    th { background: #333; color: #fff; }
    a.btn {
      padding: 6px 10px;
      border-radius: 5px;
      color: white;
      text-decoration: none;
      font-size: 14px;
    }

       /* Tombol Tambah Lagu */
    .add-container {
      /* text-align: center; */
      margin-top: 20px;
      margin-bottom: 10px;
      margin-left: 70px;
      padding: 5px;
      background: #007bff;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      display: inline-block;
      transition: 0.3s;
    }
    .add:hover {
      background: #0056b3;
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

    .nav-link:hover,
    .nav-link.active {
      color: #6a5acd !important;
      box-shadow: 0 0 10px rgba(139, 92, 246, 0.6);
    }

  
  </style>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
        <img src="..\assets\logo.png" alt="Logo" width="30" height="24" class="d-inline-block align-text-top">
        MIX TAPE
        </a>
    <ul class="nav justify-content-end">
    <ul class="nav nav-pills">
   <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button" aria-expanded="false">
            Hi👋 <?= htmlspecialchars($username) ?></a>
    <ul class="dropdown-menu">
        <?php if ($role === 'admin'): ?>
        <li><a class="dropdown-item" href="tabel.php">Admin</a></li>
        <?php else: ?>
        <li><a class="dropdown-item" href="../models/laguList.php">Client</a></li>
        <?php endif; ?>
      <li><hr class="dropdown-divider"></li>
      <li><a class="dropdown-item" href="../controller/logout.php">Logout</a></li>
    </ul>
  </li>
</ul>
    </li>
</ul>
   </div>
</nav>
</head>



<body>
  <h2 style="text-align:center;">📋 Kelola Data Lagu</h2>

  <!-- Search Bar -->
  <div class="search-bar">
    <form method="GET">
      <input type="text" name="search" placeholder="Cari judul atau penyanyi..." value="<?= htmlspecialchars($search); ?>">
      <button type="submit">Cari</button>
    </form>
  </div>

  <div class="add-container" style="color: #007bff;">
  <a href="../view/create.php" class="btn add">+ Tambah Lagu</a>
  </div>

  <table class="table-bordered">
    <thead>
      <tr style="text-align: center;">
        <th>No</th>
        <th>Cover</th>
        <th>Judul</th>
        <th>Penyanyi</th>
        <th>Album</th>
        <th>Tahun</th>
        <!-- <th>Tanggal Rilis</th> -->
        <th>Kategori</th>
        <th>Spotify</th>
        <th>Lirik</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $no=1; 
      if (mysqli_num_rows($result) > 0): 
        while($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?= $no++; ?></td>
        <td><img src="..\assets\<?= $row['cover']; ?>" width="60"></td>
        <td><?= htmlspecialchars($row['judul']); ?></td>
        <td><?= htmlspecialchars($row['penyanyi']); ?></td>
        <td><?= htmlspecialchars($row['album']); ?></td>
        <td><?= $row['tahun']; ?></td>
        <td><?= htmlspecialchars($row['kategori']); ?></td>
        <td>
        <?php if(!empty($row['spotify_link'])): ?>
            <a href="<?= htmlspecialchars($row['spotify_link']); ?>" target="_blank">Link</a>
        <?php else: ?>
            -
        <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['lirik']); ?></td>
        <td>
  <!-- Tombol Edit -->
  <a href="update.php?id=<?= $row['id_song']; ?>" class="btn edit">
    <img src="../assets/edit.png" alt="Edit" width="20">
  </a>

  <!-- Tombol Delete -->
  <a href="delete.php?id=<?= $row['id_song']; ?>" 
     onclick="return confirm('Hapus data ini?')" 
     class="btn delete">
    <img src="../assets/delete.png" alt="Delete" width="20">
  </a>
</td>
      </tr>
      <?php endwhile; else: ?>
      <tr><td colspan="8">Tidak ada hasil untuk "<b><?= htmlspecialchars($search); ?></b>"</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>