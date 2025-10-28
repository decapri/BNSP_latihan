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
        $cover = $data['cover'];
    }

    $stmt = $koneksi->prepare("UPDATE songs SET judul=?, penyanyi=?, album=?, tahun=?, tanggal_rilis=?, kategori=?, spotify_link=?, cover=?, lirik=? WHERE id_song=?");
    $stmt->bind_param("sssisssssi", $judul, $penyanyi, $album, $tahun, $tanggal_rilis, $kategori, $spotify_link, $cover, $lirik, $id);

    if ($stmt->execute()) {
        header("Location: tabel.php");
        exit();
    } else {
        $error = "Gagal mengupdate lagu!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Lagu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f7f7f7;
}

.container {
    max-width: 600px;
    margin: 60px auto;
    background: #fff;
    padding: 30px 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    position: relative;
}

h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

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

.form-submit {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

.form-submit .btn {
    width: 40%;
    background-color: #28a745; /* Hijau untuk edit */
    border: none;
}

.form-submit .btn:hover {
    background-color: #218838;
}

p.error {
    color: red;
    text-align: center;
    margin-bottom: 15px;
}

.cover-preview {
    width: 100%;
    max-height: 200px;
    margin-bottom: 15px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #ccc;
}
</style>
</head>
<body>
<div class="container">
    <a href="tabel.php" class="back-btn" title="Kembali">&times;</a>
    <h2>Edit Lagu</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <?php if(isset($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Lagu</label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?= htmlspecialchars($data['judul']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="penyanyi" class="form-label">Penyanyi</label>
            <input type="text" class="form-control" id="penyanyi" name="penyanyi" value="<?= htmlspecialchars($data['penyanyi']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="album" class="form-label">Album (optional)</label>
            <input type="text" class="form-control" id="album" name="album" value="<?= htmlspecialchars($data['album']) ?>">
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun Rilis</label>
            <input type="number" class="form-control" id="tahun" name="tahun" value="<?= htmlspecialchars($data['tahun']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="tanggal_rilis" class="form-label">Tanggal Rilis</label>
            <input type="date" class="form-control" id="tanggal_rilis" name="tanggal_rilis" value="<?= htmlspecialchars($data['tanggal_rilis']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="kategori" class="form-label">Genre</label>
            <select class="form-control" id="kategori" name="kategori" required>
                <option value="">- Pilih Kategori -</option>
                <?php 
                $genres = ['KPOP','POP','R&B','EDM','HipHop'];
                foreach($genres as $g){
                    $sel = ($data['kategori'] == $g) ? 'selected' : '';
                    echo "<option value='$g' $sel>$g</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="spotify_link" class="form-label">Link Spotify (optional)</label>
            <input type="url" class="form-control" id="spotify_link" name="spotify_link" value="<?= htmlspecialchars($data['spotify_link']) ?>">
        </div>

        <div class="mb-3">
            <label for="lirik" class="form-label">Kutipan Lirik (optional)</label>
            <input type="text" class="form-control" id="lirik" name="lirik" value="<?= htmlspecialchars($data['lirik']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Cover</label>
            <?php if(!empty($data['cover'])): ?>
                <img src="../assets/<?= $data['cover'] ?>" class="cover-preview">
            <?php endif; ?>
            <input type="file" class="form-control" name="cover" accept="image/*">
        </div>

        <div class="form-submit">
            <input type="submit" name="update" value="Update Data" class="btn btn-success">
        </div>
    </form>
</div>
</body>
</html>
