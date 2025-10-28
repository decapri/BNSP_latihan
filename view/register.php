<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | MIXTAPE</title>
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
            <h3 class="text-center mb-4">Daftar Akun MIXTAPE 🎶</h3>

            <?php if(isset($_GET['pesan'])): ?>
              <?php if($_GET['pesan'] == "duplikat"): ?>
                <div class="alert alert-warning text-center">Username sudah digunakan!</div>
              <?php elseif($_GET['pesan'] == "berhasil"): ?>
                <div class="alert alert-success text-center">Registrasi berhasil! Silakan login.</div>
              <?php elseif($_GET['pesan'] == "gagal"): ?>
                <div class="alert alert-danger text-center">Terjadi kesalahan saat mendaftar.</div>
              <?php endif; ?>
            <?php endif; ?>

            <form method="POST" action="../controller/register_proses.php">
               <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" name="email" class="form-control" required placeholder="Masukkan email">
              </div>
              <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
              </div>
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
              </div>
              <button type="submit" class="btn btn-primary w-100 mt-2">Daftar Sekarang</button>
            </form>

            <p class="text-center mt-3">
              Sudah punya akun? <a href="login.php" class="text-decoration-none">Masuk di sini</a>
            </p>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
