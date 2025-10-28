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
    $tahun = $_POST['tahun'];
    $tanggal_rilis = $_POST['tanggal_rilis'];
    $kategori = $_POST['kategori'];

    // Upload cover jika ada
    if (!empty($_FILES['cover']['name'])) {
        $cover = $_FILES['cover']['name'];
        $tmp = $_FILES['cover']['tmp_name'];
        $folder = "uploads/";
        move_uploaded_file($tmp, $folder . $cover);
    } else {
        $cover = null; // atau bisa set default cover jika mau
    }

    $query = "INSERT INTO songs (judul, penyanyi, tahun, tanggal_rilis, kategori, cover) 
              VALUES ('$judul', '$penyanyi', '$tahun', '$tanggal_rilis', '$kategori', '$cover')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: tabel.php");
        exit();
    } else {
        $error = "Gagal menambahkan lagu!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Lagu</title>
  <link rel="stylesheet" href="global.css">
</head>
<body>
  <div class="container">
    <h2>Tambah Lagu Baru</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST" enctype="multipart/form-data">
      <label>Judul Lagu:</label>
      <input type="text" name="judul" required>

      <label>Penyanyi:</label>
      <input type="text" name="penyanyi" required>

      <label>Tahun Rilis:</label>
      <input type="number" name="tahun" required>

      <label>Tanggal Upload:</label>
      <input type="date" name="tanggal_rilis" required>

      <label>Kategori:</label>
      <select name="kategori" required>
        <option value="" disabled selected>Pilih Kategori</option>
        <option value="Pop">Pop</option>
        <option value="Rock">Rock</option>
        <option value="Jazz">Jazz</option>
        <option value="Dangdut">Dangdut</option>
        <option value="Lainnya">Lainnya</option>
      </select>

      <label>Cover (opsional):</label>
      <input type="file" name="cover" accept="image/*">

      <br><br>
      <button type="submit">Tambah Lagu</button>
    </form>
  </div>
</body>
</html>


<!-- 
GPTTTTTTTT

<?php
session_start();
include("../config/koneksi.php");

// Cek role admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?pesan=belum_login");
    exit;
}

// Proses POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Escape input
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $penyanyi = mysqli_real_escape_string($koneksi, $_POST['penyanyi']);
    $tahun = (int)$_POST['tahun'];
    $tanggal_rilis = $_POST['tanggal_rilis'];
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    // Upload cover
    $cover = null;
    if (!empty($_FILES['cover']['name'])) {
        $cover = time() . "_" . basename($_FILES['cover']['name']);
        $tmp = $_FILES['cover']['tmp_name'];
        $folder = "../assets/uploads/";
        if (!is_dir($folder)) mkdir($folder, 0755, true);
        if (!move_uploaded_file($tmp, $folder . $cover)) {
            $cover = null;
        }
    }

    // Insert ke DB
    $query = "INSERT INTO songs (judul, penyanyi, tahun, tanggal_rilis, kategori, cover) 
              VALUES ('$judul', '$penyanyi', '$tahun', '$tanggal_rilis', '$kategori', '$cover')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: tabel.php");
        exit();
    } else {
        $error = "Gagal menambahkan lagu: " . mysqli_error($koneksi);
    }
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

  form input[type="text"],
  form input[type="number"],
  form input[type="date"],
  form input[type="file"],
  form select {
    width: 100%;
    padding: 10px 12px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    box-sizing: border-box;
    transition: 0.3s;
  }

  form input:focus,
  form select:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px #007bff;
  }

  button.submit-btn {
    width: 100%;
    padding: 12px;
    background: #007bff;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
  }

  button.submit-btn:hover {
    background: #0056b3;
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
<body>
<div class="container">
   Tombol Kembali 
  <a href="tabel.php" class="back-btn" title="Kembali">&times;</a>

  <h2>Tambah Lagu Baru</h2>

  <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Judul Lagu:</label>
    <input type="text" name="judul" required>

    <label>Penyanyi:</label>
    <input type="text" name="penyanyi" required>

    <label>Tahun Rilis:</label>
    <input type="number" name="tahun" required>

    <label>Tanggal Upload:</label>
    <input type="date" name="tanggal_rilis" required>

    <label>Kategori:</label>
    <select name="kategori" required>
      <option value="" disabled selected>Pilih Kategori</option>
      <option value="Pop">Pop</option>
      <option value="Rock">Rock</option>
      <option value="Jazz">Jazz</option>
      <option value="Dangdut">Dangdut</option>
      <option value="Lainnya">Lainnya</option>
    </select>

    <label>Cover (opsional):</label>
    <input type="file" name="cover" accept="image/*" id="coverInput">
    <img id="coverPreview" class="cover-preview" src="#" alt="Preview Cover">

    <button type="submit" class="submit-btn">Tambah Lagu</button>
  </form>
</div>

<script>
  // Preview cover sebelum upload
  const coverInput = document.getElementById('coverInput');
  const coverPreview = document.getElementById('coverPreview');

  coverInput.addEventListener('change', function() {
    const file = this.files[0];
    if(file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        coverPreview.src = e.target.result;
        coverPreview.style.display = 'block';
      }
      reader.readAsDataURL(file);
    } else {
      coverPreview.src = '#';
      coverPreview.style.display = 'none';
    }
  });
</script>
</body>
</html> -->
