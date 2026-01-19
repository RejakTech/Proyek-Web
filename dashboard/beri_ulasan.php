<?php
session_start();
include '../config/database.php';

// Pastikan user sudah login dan memiliki peran sebagai warga
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'warga') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) { 
    header("Location: warga.php"); 
    exit();
}

$id_pesanan = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil info teknisi untuk ditampilkan
$query_info = "SELECT t.nama, t.foto_profil 
               FROM pesanan p
               JOIN teknisi t ON p.id_teknisi = t.id_teknisi
               WHERE p.id_pesanan = ? AND p.id_warga = ?";
$stmt = mysqli_prepare($conn, $query_info);
mysqli_stmt_bind_param($stmt, "ii", $id_pesanan, $_SESSION['id']);
mysqli_stmt_execute($stmt);
$result_info = mysqli_stmt_get_result($stmt);
$info = mysqli_fetch_assoc($result_info);

if (!$info) {
    // Pesanan tidak ditemukan atau bukan milik user ini
    echo "<script>alert('Pesanan tidak valid!'); window.location='warga.php';</script>";
    exit();
}
$foto_profil = !empty($info['foto_profil']) ? $info['foto_profil'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Ulasan - TeknisiKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_beri_ulasan.css">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <a href="warga.php" class="text-decoration-none text-muted mb-3 d-block"><i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
            <div class="card card-ulasan text-center">
                <img src="../assets/images/<?php echo htmlspecialchars($foto_profil); ?>" class="rounded-circle img-teknisi mx-auto -mt-5" alt="Foto Teknisi">
                
                <h4 class="fw-bold mb-1 mt-3">Beri Ulasan untuk</h4>
                <p class="h5 text-primary mb-4"><?php echo htmlspecialchars($info['nama']); ?></p>

                <form action="proses_ulasan.php" method="POST">
                    <input type="hidden" name="id_pesanan" value="<?php echo $id_pesanan; ?>">
                    
                    <div class="mb-4">
                        <p class="fw-bold mb-2">Seberapa puas Anda dengan layanannya?</p>
                        <div class="rating-stars">
                            <input type="radio" id="star5" name="rating" value="5" required/><label for="star5" title="Sangat Puas">★</label>
                            <input type="radio" id="star4" name="rating" value="4" /><label for="star4" title="Puas">★</label>
                            <input type="radio" id="star3" name="rating" value="3" /><label for="star3" title="Cukup">★</label>
                            <input type="radio" id="star2" name="rating" value="2" /><label for="star2" title="Kurang">★</label>
                            <input type="radio" id="star1" name="rating" value="1" /><label for="star1" title="Buruk">★</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="komentar" class="form-label">Bagikan pengalaman Anda</label>
                        <textarea id="komentar" name="komentar" class="form-control" rows="4" placeholder="Tulis komentar Anda di sini untuk membantu teknisi berkembang..."></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="kirim_ulasan" class="btn btn-primary btn-lg">Kirim Ulasan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>