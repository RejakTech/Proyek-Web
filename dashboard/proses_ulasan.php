<?php
session_start();
include '../config/database.php';

if (isset($_POST['kirim_ulasan'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $rating = $_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);

    $query = "INSERT INTO ulasan (id_pesanan, rating, komentar) 
              VALUES ('$id_pesanan', '$rating', '$komentar')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Terima kasih atas ulasan Anda! Transaksi Selesai.');
                window.location = 'warga.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>