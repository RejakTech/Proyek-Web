<?php
session_start();
include '../config/database.php';

if (isset($_POST['bayar'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $total = $_POST['total'];
    $metode = isset($_POST['metode']) ? $_POST['metode'] : 'Lainnya';
    
    $foto = '';
    $upload_sukses = true;

    // Jika metode bukan Tunai, wajib upload bukti
    if ($metode != 'Tunai') {
        $foto = $_FILES['bukti']['name'];
        $tmp = $_FILES['bukti']['tmp_name'];
        $lokasi_simpan = "../assets/images/" . $foto;
        
        if (!move_uploaded_file($tmp, $lokasi_simpan)) {
            $upload_sukses = false;
        }
    } else {
        $foto = 'tunai.png'; // Placeholder untuk tunai
    }
    
    if($upload_sukses) {
        
        $query = "INSERT INTO transaksi (id_pesanan, total_tagihan, bukti_pembayaran, status_pembayaran) 
                  VALUES ('$id_pesanan', '$total', '$foto', 'Lunas')"; // Anggap langsung lunas untuk mempercepat alur
        
        if (mysqli_query($conn, $query)) {
            echo "<script>
                    alert('Pembayaran Berhasil!');
                    window.location = 'beri_ulasan.php?id=$id_pesanan'; 
                  </script>";
        } else {
            echo "Error DB: " . mysqli_error($conn);
        }

    } else {
        echo "<script>alert('Gagal upload gambar!'); window.history.back();</script>";
    }
}
?>