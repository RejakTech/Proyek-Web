<?php
session_start();
include '../config/database.php';

// Pastikan user sudah login dan memiliki peran sebagai warga
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'warga') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id_teknisi'])) { 
    header("Location: warga.php"); 
    exit();
}

$id_teknisi = mysqli_real_escape_string($conn, $_GET['id_teknisi']);

// Ambil data teknisi dan ratingnya
$query_teknisi = "SELECT t.*, AVG(u.rating) as rata_rating 
                  FROM teknisi t
                  LEFT JOIN pesanan p ON t.id_teknisi = p.id_teknisi
                  LEFT JOIN ulasan u ON p.id_pesanan = u.id_pesanan
                  WHERE t.id_teknisi = ?
                  GROUP BY t.id_teknisi";
$stmt = mysqli_prepare($conn, $query_teknisi);
mysqli_stmt_bind_param($stmt, "i", $id_teknisi);
mysqli_stmt_execute($stmt);
$result_teknisi = mysqli_stmt_get_result($stmt);
$data_teknisi = mysqli_fetch_assoc($result_teknisi);

if (!$data_teknisi) {
    echo "<script>alert('Teknisi tidak ditemukan!'); window.location='warga.php';</script>";
    exit();
}
$foto_profil = !empty($data_teknisi['foto_profil']) ? $data_teknisi['foto_profil'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - TeknisiKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_form_pesan.css">
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <a href="javascript:history.back()" class="text-decoration-none text-muted mb-3 d-block"><i class="fas fa-arrow-left me-2"></i>Batal dan Kembali</a>
            <div class="card card-pesan">
                <div class="row g-0">
                    <!-- Kolom Info Teknisi -->
                    <div class="col-lg-5 teknisi-info-section text-center">
                        <h4 class="fw-bold mb-4">Anda Memesan Teknisi:</h4>
                        <img src="../assets/images/<?php echo htmlspecialchars($foto_profil); ?>" class="rounded-circle img-teknisi mb-3 mx-auto d-block" alt="Foto Teknisi">
                        <h5 class="mb-1"><?php echo htmlspecialchars($data_teknisi['nama']); ?></h5>
                        <p class="opacity-75 mb-2"><?php echo htmlspecialchars($data_teknisi['jenis_jasa']); ?></p>
                        <span class="badge bg-warning text-dark mb-4"><i class="fas fa-star me-1"></i><?php echo number_format($data_teknisi['rata_rating'] ?? 0, 1); ?></span>
                        <hr class="border-light opacity-50">
                        <p class="small opacity-75 mt-3">Setelah pesanan dibuat, teknisi akan segera menghubungi Anda untuk konfirmasi. Pastikan nomor HP Anda aktif.</p>
                    </div>
                    
                    <!-- Kolom Form Isian -->
                    <div class="col-lg-7 form-section">
                         <h4 class="fw-bold mb-4">Lengkapi Detail Pesanan:</h4>
                        <form action="proses_pesan.php" method="POST">
                            <input type="hidden" name="id_teknisi" value="<?php echo $id_teknisi; ?>">
                            
                            <div class="mb-3">
                                <label for="alamat" class="form-label"><i class="fas fa-map-location-dot me-2"></i>Alamat Pengerjaan</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3" required placeholder="Contoh: Jl. Pahlawan No. 123, Kel. Suka Maju..."></textarea>
                                <div class="form-text">Isi dengan alamat lengkap untuk memudahkan teknisi.</div>
                            </div>

                            <div class="mb-4">
                                <label for="keluhan" class="form-label"><i class="fas fa-triangle-exclamation me-2"></i>Jelaskan Keluhan Anda</label>
                                <textarea id="keluhan" name="keluhan" class="form-control" rows="4" required placeholder="Contoh: AC tidak dingin sama sekali, hanya keluar angin..."></textarea>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="pesan" class="btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesanan Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>