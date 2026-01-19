<?php
session_start();
include '../config/database.php'; // Hubungkan ke database
// Cek keamanan: Jika belum login atau bukan warga, tendang ke login
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "warga") {
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Warga - <?php echo htmlspecialchars($_SESSION['nama']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style_warga.css">
</head>
<body>

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <span class="navbar-brand mb-0 h1"><i class="fa-solid fa-user-check me-2"></i>Halo, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</span>
        <div>
            <a href="profil_warga.php" class="btn btn-sm btn-outline-light me-2">
                <i class="fa-solid fa-gear"></i> Profil Saya
            </a>
            <a href="../auth/logout.php" class="btn btn-sm btn-light text-success fw-bold">
                <i class="fa-solid fa-right-from-bracket"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="p-5 mb-5 hero-section">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Butuh Bantuan Apa?</h1>
            <p class="col-md-8 fs-5">Temukan teknisi profesional untuk semua masalah perabotan rumah Anda.</p>
            
            <form action="cari_teknisi.php" method="GET" class="d-flex flex-column flex-md-row mt-4">
                <input class="form-control form-control-lg me-md-2 mb-2 mb-md-0" type="search" name="keyword" placeholder="Cari layanan... (Contoh: Kulkas, Mesin Cuci, CCTV)" aria-label="Search">
                <button class="btn btn-light btn-lg text-success fw-bold px-4" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
            </form>
        </div>
    </div>

    <h4 class="mb-4 fw-bold text-secondary"><i class="fa-solid fa-fire me-2"></i>Layanan Populer</h4>
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <a href="cari_teknisi.php?kategori=AC" class="text-decoration-none text-dark">
                <div class="category-card h-100">
                    <div class="icon text-primary"><i class="fa-solid fa-snowflake"></i></div>
                    <h6 class="fw-bold">Service AC</h6>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <a href="cari_teknisi.php?kategori=Listrik" class="text-decoration-none text-dark">
                <div class="category-card h-100">
                    <div class="icon text-warning"><i class="fa-solid fa-bolt"></i></div>
                    <h6 class="fw-bold">Listrik</h6>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <a href="cari_teknisi.php?kategori=Elektronik" class="text-decoration-none text-dark">
                <div class="category-card h-100">
                    <div class="icon text-danger"><i class="fa-solid fa-tv"></i></div>
                    <h6 class="fw-bold">Elektronik Lain</h6>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-md-6 col-6 mb-4">
            <a href="cari_teknisi.php" class="text-decoration-none text-dark">
                <div class="category-card h-100">
                    <div class="icon text-secondary"><i class="fa-solid fa-users-gear"></i></div>
                    <h6 class="fw-bold">Semua Teknisi</h6>
                </div>
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fa-solid fa-history me-2"></i>Riwayat Pesanan Saya</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3 ps-4">Teknisi</th>
                            <th class="py-3">Keluhan</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $id_warga = $_SESSION['id'];
                    $query_riwayat = "SELECT p.*, t.nama AS nama_teknisi, tr.status_pembayaran, u.id_ulasan
                                      FROM pesanan p
                                      JOIN teknisi t ON p.id_teknisi = t.id_teknisi
                                      LEFT JOIN transaksi tr ON p.id_pesanan = tr.id_pesanan
                                      LEFT JOIN ulasan u ON p.id_pesanan = u.id_pesanan
                                      WHERE p.id_warga = ?
                                      ORDER BY p.tanggal_pesanan DESC";
                    $stmt = mysqli_prepare($conn, $query_riwayat);
    				mysqli_stmt_bind_param($stmt, "i", $id_warga);
   					mysqli_stmt_execute($stmt);
    				$res_riwayat = mysqli_stmt_get_result($stmt);

                    if(mysqli_num_rows($res_riwayat) > 0){
                        while($history = mysqli_fetch_assoc($res_riwayat)){
                    ?>
                        <tr class="align-middle">
                            <td class="ps-4">
                                <div class="fw-bold"><?php echo htmlspecialchars($history['nama_teknisi']); ?></div>
                                <small class="text-muted"><?php echo date('d M Y, H:i', strtotime($history['tanggal_pesanan'])); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($history['keluhan']); ?></td>
                            <td>
                                <?php 
                                $s = $history['status_pesanan'];
                                $badge_class = 'bg-secondary';
                                if($s == 'Menunggu') $badge_class = 'bg-warning text-dark';
                                elseif($s == 'Sedang Dikerjakan') $badge_class = 'bg-primary';
                                elseif($s == 'Selesai') $badge_class = 'bg-success';
                                elseif($s == 'Dibatalkan') $badge_class = 'bg-danger';
                                echo '<span class="badge ' . $badge_class . '">' . $s . '</span>';
                                ?>
                            </td>
                            <td class="text-center">
                                <?php if($s == 'Selesai') {
                                    if (empty($history['status_pembayaran'])) {
                                        echo '<a href="pembayaran.php?id=' . $history['id_pesanan'] . '" class="btn btn-sm btn-success"><i class="fa-solid fa-wallet me-1"></i> Bayar</a>';
                                    } elseif ($history['status_pembayaran'] == 'Lunas') {
                                        if(empty($history['id_ulasan'])) {
                                            echo '<a href="beri_ulasan.php?id=' . $history['id_pesanan'] . '" class="btn btn-sm btn-warning"><i class="fa-solid fa-star me-1"></i> Ulas</a>';
                                        } else {
                                            echo '<span class="text-success fw-bold"><i class="fa-solid fa-check-double"></i> Selesai</span>';
                                        }
                                    } else { // Menunggu Verifikasi
                                        echo '<button class="btn btn-sm btn-info text-white" disabled><i class="fa-solid fa-clock me-1"></i> Verifikasi</button>';
                                    }
                                } else { 
                                    echo '<span class="text-muted small">-</span>'; 
                                } ?>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        echo '<tr><td colspan="4" class="text-center p-5 text-muted"><i class="fa-solid fa-inbox fa-2x mb-2"></i><br>Belum ada riwayat pesanan.</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 mt-5 text-muted small">
    <p class="mb-0">&copy; <?php echo date("Y"); ?> Proyek Web. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>