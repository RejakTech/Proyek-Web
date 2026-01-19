<?php
include '../config/database.php';

$username = "admin";
$password = "admin123"; // Password yang kita inginkan

// Enkripsi password (Hashing)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";

if (mysqli_query($conn, $query)) {
    echo "Berhasil! Akun Admin telah dibuat.<br>";
    echo "Username: <b>admin</b><br>";
    echo "Password: <b>admin123</b><br>";
    echo "<br><a href='login.php'>Klik disini untuk Login</a>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>