<?php
session_start();
include '../config/database.php';

if (isset($_POST['pesan'])) {
    $id_warga = $_SESSION['id']; // ID dari session login warga
    $id_teknisi = $_POST['id_teknisi'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $keluhan = mysqli_real_escape_string($conn, $_POST['keluhan']);
    
    // Status awal adalah 'Menunggu' (sesuai Activity Diagram sebelum dikonfirmasi teknisi)
    $query = "INSERT INTO pesanan (id_warga, id_teknisi, alamat_pengerjaan, keluhan, status_pesanan) 
              VALUES ('$id_warga', '$id_teknisi', '$alamat', '$keluhan', 'Menunggu')";

    if (mysqli_query($conn, $query)) {
        // Redirect kembali ke dashboard dengan pesan sukses
        echo "<script>
                alert('Pesanan Berhasil Dibuat! Menunggu konfirmasi teknisi.');
                window.location = 'warga.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>