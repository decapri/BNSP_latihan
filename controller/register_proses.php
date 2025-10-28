<?php
include("../config/koneksi.php");


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = "client"; // default role

    // Cek username sudah ada atau belum
    $check = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    if (mysqli_num_rows($check) > 0) {
        header("Location: ../view/register.php?pesan=duplikat");
        exit;
    }

    // Simpan ke database
    $query = "INSERT INTO users (email, username, password, role) VALUES ('$email', '$username', '$hash', '$role')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../view/login.php?pesan=berhasil");
    } else {
        header("Location: ../view/register.php?pesan=gagal");
    }
}
?>
