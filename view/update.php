<?php
session_start();
include("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?pesan=belum_login");
  exit;
}


$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM songs WHERE id_song=$id"));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $judul = $_POST['judul'];
  $penyanyi = $_POST['penyanyi'];
  $tahun = $_POST['tahun'];
  $tanggal_rilis = $_POST['tanggal_rilis'];
  $kategori = $_POST['kategori'];

  // Update cover jika diupload
  if (!empty($_FILES['cover']['name'])) {
    $cover = $_FILES['cover']['name'];
    $tmp = $_FILES['cover']['tmp_name'];
    $folder = "uploads/";
    move_uploaded_file($tmp, $folder . $cover);
  } else {
    $cover = $data['cover'];
  }

  $query = "UPDATE songs SET 
              judul='$judul', 
              penyanyi='$penyanyi', 
              tahun='$tahun', 
              tanggal_rilis='$tanggal_rilis', 
              kategori='$kategori', 
              cover='$cover'
            WHERE id_song=$id";

  mysqli_query($koneksi, $query);
  header("Location: tabel.php");
  exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Lagu</title>
  <link rel="stylesheet" href="global.css">
</head>
<body>
  <div class="container">
    <h2>Edit Lagu</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>Judul Lagu:</label>
      <input type="text" name="judul" value="<?= $data['judul']; ?>" required>

      <label>Penyanyi:</label>
      <input type="text" name="penyanyi" value="<?= $data['penyanyi']; ?>" required>

      <label>Tahun Rilis:</label>
      <input type="number" name="tahun" value="<?= $data['tahun']; ?>" required>

      <label>Tanggal Upload:</label>
      <input type="date" name="tanggal_rilis" value="<?= $data['tanggal_rilis']; ?>" required>

      <label>Kategori:</label>
      <select name="kategori" required>
        <option value="<?= $data['kategori']; ?>"><?= $data['kategori']; ?> (saat ini)</option>
        <option value="Pop">Pop</option>
        <option value="Rock">Rock</option>
        <option value="Jazz">Jazz</option>
        <option value="Dangdut">Dangdut</option>
        <option value="Lainnya">Lainnya</option>
      </select>

      <label>Cover Baru (opsional):</label>
      <input type="file" name="cover" accept="image/*">
      <br><br>
      <button type="submit">Update</button>
    </form>
  </div>
</body>
</html>
