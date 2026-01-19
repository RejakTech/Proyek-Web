<?php
session_start();
include '../config/database.php';

// Cek akses
if ($_SESSION['role'] != "teknisi") { header("Location: ../auth/login.php"); exit(); }

// 1. Handle tombol Terima/Tolak (Masih pakai GET)
if (isset($_GET['id']) && isset($_GET['aksi'])) {
    $id = $_GET['id'];
    $aksi = $_GET['aksi'];
    
    if ($aksi == 'terima') $status = 'Sedang Dikerjakan';
    elseif ($aksi == 'tolak') $status = 'Dibatalkan';
    
    mysqli_query($conn, "UPDATE pesanan SET status_pesanan='$status' WHERE id_pesanan='$id'");
    header("Location: teknisi.php");
}

// 2. Handle Form Selesai + Biaya (Pakai POST dari Modal)
if (isset($_POST['aksi']) && $_POST['aksi'] == 'selesai_input') {
    $id = $_POST['id_pesanan'];
    $biaya = $_POST['total_biaya'];
    
    // Update status jadi Selesai DAN masukkan total biaya
    $query = "UPDATE pesanan SET status_pesanan='Selesai', total_biaya='$biaya' WHERE id_pesanan='$id'";
    
    if(mysqli_query($conn, $query)){
        header("Location: teknisi.php?pesan=tagihan_terkirim");
    }
}
?>