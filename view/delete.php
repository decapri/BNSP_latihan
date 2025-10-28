<?php
session_start();
include("../config/koneksi.php");

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php?pesan=belum_login");
  exit;
}


$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM songs WHERE id_song='$id'");
header("Location: tabel.php");
exit;
?>
