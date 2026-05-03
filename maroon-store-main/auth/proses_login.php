<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($data);

if ($user && password_verify($password, $user['password'])) {

    $_SESSION['login'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];

    // 🔥 BEDAIN ROLE
    if ($user['role'] == 'admin') {
        header("Location: indexx.php"); // dashboard admin
    } else {
        header("Location: ../index.php"); // halaman user
    }

} else {
    echo "Login gagal!";
}
?>