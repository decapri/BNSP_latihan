<?php
session_start();
include("../config/koneksi.php");
 // Pastikan file ini benar dan terhubung ke database

// Cek apakah form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    // Cek data di database
    $query = "SELECT * FROM users WHERE username='$username' LIMIT 1";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);

        // Verifikasi password (gunakan password_hash di register)
        if (password_verify($password, $user['password'])) {
            // Simpan session
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // Redirect sesuai role
            if ($user['role'] === 'admin') {
                header("Location: ../view/tabel.php");
                exit;
            } else {
                header("Location: ../models/laguList.php");
                exit;
            }
        } else {
            header("Location: ../view/login.php?pesan=gagal");
            exit;
        }
    } else {
        header("Location: ../view/index.php?pesan=gagal");
        exit;
    }
} else {
    header("Location: ../view/index.php");
    exit;
}
?>
