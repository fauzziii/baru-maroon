<?php
include '../koneksi.php';

$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = "pembeli"; // default

mysqli_query($conn, "INSERT INTO users (username, password, role) 
VALUES ('$username','$password','$role')");

header("Location: login.php");
?>