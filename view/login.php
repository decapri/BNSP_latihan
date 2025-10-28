<?php
session_start();
if (isset($_SESSION['role'])) {
  // Jika sudah login, langsung arahkan sesuai role
  if ($_SESSION['role'] === 'admin') {
    header("Location:../view/tabel.php");
  } else {
    header("Location:../models/laguList.php");
  }
  exit;
}
?>

<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | MIXTAPE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background: white;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: "Poppins", sans-serif;
      }
      .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      }
      .btn-primary {
        background: linear-gradient(135deg, #6a5acd, #ff90b3);
        border: none;
      }
      .btn-primary:hover {
        opacity: 0.9;
      }
    </style>
  </head>

  <body>
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-5">
          <div class="card p-4 shadow">
            <h3 class="text-center mb-4">LOGIN ke MIXTAPE 🎧</h3>

            <?php if(isset($_GET['pesan'])): ?>
              <?php if($_GET['pesan'] == "gagal"): ?>
                <div class="alert alert-danger text-center">Login gagal! Username atau password salah.</div>
              <?php elseif($_GET['pesan'] == "logout"): ?>
                <div class="alert alert-success text-center">Logout berhasil.</div>
              <?php elseif($_GET['pesan'] == "belum_login"): ?>
                <div class="alert alert-warning text-center">Silakan login terlebih dahulu.</div>
              <?php endif; ?>
            <?php endif; ?>

            <form method="POST" action="../controller/login_proses.php">
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="username" name="username" class="form-control" required placeholder="Masukkan username kamu">
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
              </div>
              <button type="submit" class="btn btn-primary w-100 mt-2">Masuk</button>
            </form>

            <p class="text-center mt-3">
              Belum punya akun? <a href="register.php" class="text-decoration-none">Daftar Sekarang</a>
            </p>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
