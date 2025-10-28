<?php
session_start();
include("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?pesan=belum_login");
  exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $_POST['judul'];
    $penyanyi = $_POST['penyanyi'];
    $album = $_POST['album'];
    $tahun = $_POST['tahun'];
    $tanggal_rilis = $_POST['tanggal_rilis'];
    $kategori = $_POST['kategori'];
    $spotify_link = $_POST['spotify_link'];
    $lirik = $_POST['lirik'];

    // Upload cover jika ada
    if (!empty($_FILES['cover']['name'])) {
        $cover = $_FILES['cover']['name'];
        $tmp = $_FILES['cover']['tmp_name'];
        $folder = "../assets/";
        move_uploaded_file($tmp, $folder . $cover);
    } else {
        $cover = null; // atau bisa set default cover jika mau
    }
$query = "INSERT INTO songs 
    (judul, penyanyi, album, tahun, tanggal_rilis, kategori, spotify_link, cover, lirik) 
    VALUES 
    ('$judul', '$penyanyi', '$album', '$tahun', '$tanggal_rilis', '$kategori', '$spotify_link', '$cover', '$lirik')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: tabel.php");
        exit();
    } else {
        $error = "Gagal menambahkan lagu!";
    }
            $stmt = $koneksi->prepare("INSERT INTO songs (judul, penyanyi, album, tahun, tanggal_rilis, kategori, spotify_link, cover) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("sssissss", $judul, $penyanyi, $album, $tahun, $tanggal_rilis, $kategori, $spotify_link, $lirik, $cover);
      $stmt->execute();

}

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Lagu</title>
  <style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f7f7f7;
    margin: 0;
    padding: 0;
  }

  .container {
    max-width: 500px;
    margin: 80px auto 50px;
    background: #fff;
    padding: 30px 30px 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
  }

  h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
  }

  /* Tombol Kembali */
  .back-btn {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 30px;
    height: 30px;
    font-size: 18px;
    line-height: 28px;
    text-align: center;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
  }
  .back-btn:hover {
    background: #c82333;
  }

  form label {
    display: block;
    margin-bottom: 5px;
    font-weight: 500;
    color: #555;
  }

  .form-submit {
    display: flex;               /* Mengaktifkan Flexbox */
    justify-content: end;     /* Tengah horizontal */         /* Jarak bawah */
}

.form-submit .btn {
    width: 25%;                /* Lebar tombol bisa diubah */
}


  p.error {
    color: red;
    text-align: center;
    margin-bottom: 15px;
  }

  /* Preview Cover */
  .cover-preview {
    width: 100%;
    max-height: 200px;
    margin-bottom: 15px;
    display: none;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ccc;
  }
</style>
</head>
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<div class="container">
  <a href="tabel.php" class="back-btn" title="Kembali">&times;</a>
</head>
<body>
  <form action="" method="POST" enctype="multipart/form-data">
    <?php if(isset($error)): ?>
      <p class="error"><?= $error ?></p>
    <?php endif; ?>

    <div class="mb-3 row" style="margin-top: 50px;">
        <label for="judul" class="col-sm-2 col-form-label">Judul Lagu</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="judul" name="judul" value="<?= isset($judul) ? htmlspecialchars($judul) : '' ?>" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="penyanyi" class="col-sm-2 col-form-label">Penyanyi</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="penyanyi" name="penyanyi" value="<?= isset($penyanyi) ? htmlspecialchars($penyanyi) : '' ?>" required>
        </div>
    </div>

    <!-- Album opsional -->
    <div class="mb-3 row">
        <label for="album" class="col-sm-2 col-form-label">Album (optional)</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="album" name="album" value="<?= isset($album) ? htmlspecialchars($album) : '' ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="tahun" class="col-sm-2 col-form-label">Tahun Rilis</label>
        <div class="col-sm-10">
            <input type="number" class="form-control" id="tahun" name="tahun" value="<?= isset($tahun) ? htmlspecialchars($tahun) : '' ?>" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="tanggal_rilis" class="col-sm-2 col-form-label">Tanggal Rilis</label>
        <div class="col-sm-10">
            <input type="date" class="form-control" id="tanggal_rilis" name="tanggal_rilis" value="<?= isset($tanggal_rilis) ? htmlspecialchars($tanggal_rilis) : '' ?>" required>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="kategori" class="col-sm-2 col-form-label">Genre</label>
        <div class="col-sm-10">
            <select class="form-control" name="kategori" id="kategori" required>
                <option value="">- Pilih Kategori -</option>
                <?php 
                $genres = ['KPOP','POP','R&B','EDM','HipHop'];
                foreach($genres as $g){
                    $sel = (isset($kategori) && $kategori == $g) ? 'selected' : '';
                    echo "<option value='$g' $sel>$g</option>";
                }
                ?>
            </select>
        </div>
    </div>

    <div class="mb-3 row">
        <label for="spotify_link" class="col-sm-2 col-form-label">Link Spotify (optional)</label>
        <div class="col-sm-10">
            <input type="url" class="form-control" id="spotify_link" name="spotify_link" value="<?= isset($spotify_link) ? htmlspecialchars($spotify_link) : '' ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label for="lirik" class="col-sm-2 col-form-label">Kutipan Lirik (optional)</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="lirik" name="lirik" value="<?= isset($lirik) ? htmlspecialchars($lirik) : '' ?>">
        </div>
    </div>

    <div class="mb-3 row">
        <label class="col-sm-2 col-form-label">Cover</label>
        <div class="col-sm-10">
            <input type="file" name="cover" accept="image/*">
        </div>
    </div>

    <div class="form-submit">
    <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary">
</div>
</form>
</body>
</html>


