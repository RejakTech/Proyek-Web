<?php
session_start();
include '../config/database.php';

if (isset($_POST['login'])) {
    $identifier = mysqli_real_escape_string($conn, $_POST['identifier']);
    $password = $_POST['password'];

    // Cek di tabel warga
    $queryWarga = "SELECT * FROM warga WHERE nomor_hp='$identifier'";
    $resultWarga = mysqli_query($conn, $queryWarga);

    if (mysqli_num_rows($resultWarga) > 0) {
        $data = mysqli_fetch_assoc($resultWarga);
        if (password_verify($password, $data['password'])) {
            $_SESSION['status'] = "login";
            $_SESSION['role'] = 'warga';
            $_SESSION['id'] = $data['id_warga'];
            $_SESSION['nama'] = $data['nama'];
            header("Location: ../dashboard/warga.php");
            exit();
        }
    }

    // Cek di tabel teknisi
    $queryTeknisi = "SELECT * FROM teknisi WHERE nomor_hp='$identifier'";
    $resultTeknisi = mysqli_query($conn, $queryTeknisi);

    if (mysqli_num_rows($resultTeknisi) > 0) {
        $data = mysqli_fetch_assoc($resultTeknisi);
        if (password_verify($password, $data['password'])) {
            $_SESSION['status'] = "login";
            $_SESSION['role'] = 'teknisi';
            $_SESSION['id'] = $data['id_teknisi'];
            $_SESSION['nama'] = $data['nama'];
            header("Location: ../dashboard/teknisi.php");
            exit();
        }
    }

    // Cek di tabel admin
    $queryAdmin = "SELECT * FROM admin WHERE username='$identifier'";
    $resultAdmin = mysqli_query($conn, $queryAdmin);

    if (mysqli_num_rows($resultAdmin) > 0) {
        $data = mysqli_fetch_assoc($resultAdmin);
        if (password_verify($password, $data['password'])) {
            $_SESSION['status'] = "login";
            $_SESSION['role'] = 'admin';
            $_SESSION['id'] = $data['id_admin'];
            $_SESSION['nama'] = $data['username'];
            header("Location: ../admin/dashboard.php");
            exit();
        }
    }
    
    // Jika tidak ditemukan atau password salah
    header("Location: login.php?pesan=gagal");
    exit();
}
?>