<?php
session_start();
include '../config/database.php';

// Cek akses admin
if ($_SESSION['role'] != "admin") { header("Location: ../auth/login.php"); exit(); }

if (isset($_GET['id']) && isset($_GET['role'])) {
    $id = $_GET['id'];
    $role = $_GET['role'];

    if ($role == 'teknisi') {
        // Hapus Foto Profil & Galeri (Opsional: Hapus file fisik jika ingin lebih rapi)
        $query = "DELETE FROM teknisi WHERE id_teknisi='$id'";
    } elseif ($role == 'warga') {
        $query = "DELETE FROM warga WHERE id_warga='$id'";
    }

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil dihapus permanen!'); window.location='dashboard.php?page=pengguna';</script>";
    } else {
        echo "<script>alert('Gagal menghapus data! Pastikan tidak ada transaksi terkait.'); window.location='dashboard.php?page=pengguna';</script>";
    }
}
?>