<?php
include '../config/database.php';

if (isset($_POST['register'])) {
    $role = $_POST['role'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp   = mysqli_real_escape_string($conn, $_POST['nomor_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password

    // Validasi Duplikasi (Cek apakah No HP sudah terdaftar)
    // Sesuai Activity Diagram: "Akun Sudah Terdaftar?"
    $table = ($role == 'teknisi') ? 'teknisi' : 'warga';
    $cek = mysqli_query($conn, "SELECT * FROM $table WHERE nomor_hp = '$hp'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Nomor HP sudah terdaftar!'); window.history.back();</script>";
    } else {
        // Query Simpan Data
        if ($role == 'teknisi') {
            $jasa = mysqli_real_escape_string($conn, $_POST['jenis_jasa']);
            $query = "INSERT INTO teknisi (nama, nomor_hp, alamat, jenis_jasa, password) 
                      VALUES ('$nama', '$hp', '$alamat', '$jasa', '$password')";
        } else {
            $query = "INSERT INTO warga (nama, nomor_hp, alamat, password) 
                      VALUES ('$nama', '$hp', '$alamat', '$password')";
        }

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>