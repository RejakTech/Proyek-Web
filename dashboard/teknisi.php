<?php
session_start();
include '../config/database.php'; // Hubungkan ke database
// Cek keamanan: Jika belum login atau bukan teknisi, tendang ke login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != "teknisi") {
    header("Location: ../auth/login.php");
    exit();
}

$id_teknisi = $_SESSION['id'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Teknisi - <?php echo htmlspecialchars($_SESSION['nama']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style_teknisi.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><i class="fa-solid fa-helmet-safety me-2"></i>Dashboard Teknisi</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link text-white">Halo, <strong><?php echo htmlspecialchars($_SESSION['nama']); ?></strong></span>
                </li>
                <li class="nav-item">
                    <a href="profil_teknisi.php" class="btn btn-sm btn-outline-light me-2 mt-1 mt-lg-0">
                        <i class="fa-solid fa-user-gear"></i> Profil & Galeri
                    </a>
                </li>
                <li class="nav-item">
                    <a href="../auth/logout.php" class="btn btn-sm btn-light text-success fw-bold mt-1 mt-lg-0">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="alert alert-success">
        <i class="fa-solid fa-check-circle me-2"></i>
        <strong>Status Akun Aktif.</strong> Anda siap menerima pesanan layanan perbaikan.
    </div>

    <!-- Kolom Statistik -->
    <div class="row mb-4">
        <?php
            $id_teknisi_stats = $_SESSION['id'];
            // Total order selesai
            $query_total = "SELECT COUNT(id_pesanan) AS total_order FROM pesanan WHERE id_teknisi = ? AND status_pesanan = 'Selesai'";
            $stmt_total = mysqli_prepare($conn, $query_total);
            mysqli_stmt_bind_param($stmt_total, "i", $id_teknisi_stats);
            mysqli_stmt_execute($stmt_total);
            $data_total = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_total));
            $total_order = $data_total['total_order'] ?? 0;

            // Rata-rata rating
            $query_rating = "SELECT AVG(u.rating) AS rata_rating FROM ulasan u JOIN pesanan p ON u.id_pesanan = p.id_pesanan WHERE p.id_teknisi = ?";
            $stmt_rating = mysqli_prepare($conn, $query_rating);
            mysqli_stmt_bind_param($stmt_rating, "i", $id_teknisi_stats);
            mysqli_stmt_execute($stmt_rating);
            $data_rating = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt_rating));
            $rata_rating = $data_rating['rata_rating'] ? number_format($data_rating['rata_rating'], 1) : 0;
        ?>
        <div class="col-md-6">
            <div class="statistic-card">
                <i class="icon fa-solid fa-briefcase"></i>
                <div class="number"><?php echo $total_order; ?></div>
                <div class="label">Total Order Selesai</div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="statistic-card">
                <i class="icon fa-solid fa-star"></i>
                <div class="number"><?php echo $rata_rating; ?> <small>/ 5</small></div>
                <div class="label">Rating Rata-Rata</div>
            </div>
        </div>
    </div>

    <!-- Kolom Daftar Pesanan -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="fa-solid fa-list-check me-2"></i>Daftar Pesanan Masuk</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" class="ps-3">Pelanggan</th>
                            <th scope="col">Detail Masalah</th>
                            <th scope="col" class="text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $query_pesanan = "SELECT p.*, w.nama AS nama_warga, w.nomor_hp 
                                      FROM pesanan p
                                      JOIN warga w ON p.id_warga = w.id_warga
                                      WHERE p.id_teknisi = ?
                                      ORDER BY p.tanggal_pesanan DESC";
                    $stmt = mysqli_prepare($conn, $query_pesanan);
                    mysqli_stmt_bind_param($stmt, "i", $id_teknisi);
                    mysqli_stmt_execute($stmt);
                    $result_pesanan = mysqli_stmt_get_result($stmt);

                    if(mysqli_num_rows($result_pesanan) > 0){
                        while($order = mysqli_fetch_assoc($result_pesanan)){ 
                    ?>
                        <tr class="align-middle">
                            <td class="ps-3">
                                <div class="fw-bold"><?php echo htmlspecialchars($order['nama_warga']); ?></div>
                                <small class="text-muted"><?php echo htmlspecialchars($order['nomor_hp']); ?></small>
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($order['keluhan']); ?></div>
                                <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($order['alamat_pengerjaan']); ?></small>
                            </td>
                            <td class="text-center">
                            <?php if($order['status_pesanan'] == 'Menunggu') { ?>
                                <div class="mb-1"><span class="badge bg-warning text-dark">Menunggu</span></div>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="update_pesanan.php?id=<?php echo $order['id_pesanan']; ?>&aksi=terima" class="btn btn-outline-success" onclick="return confirm('Terima pesanan ini?')"><i class="fa-solid fa-check"></i> Terima</a>
                                    <a href="update_pesanan.php?id=<?php echo $order['id_pesanan']; ?>&aksi=tolak" class="btn btn-outline-danger" onclick="return confirm('Tolak pesanan ini?')"><i class="fa-solid fa-times"></i> Tolak</a>
                                </div>
                            <?php } elseif($order['status_pesanan'] == 'Sedang Dikerjakan') { ?>
                                <div class="mb-1"><span class="badge bg-primary">Dikerjakan</span></div>
                                <div class="btn-group-vertical btn-group-sm gap-1">
                                     <a href="https://api.whatsapp.com/send?phone=<?php echo htmlspecialchars($order['nomor_hp']); ?>" target="_blank" class="btn btn-success"><i class="fab fa-whatsapp me-1"></i> Hubungi</a>
                                     <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#modalSelesai" data-id="<?php echo $order['id_pesanan']; ?>"><i class="fa-solid fa-flag-checkered me-1"></i> Selesaikan</button>
                                </div>
                            <?php } elseif($order['status_pesanan'] == 'Selesai') { ?>
                                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Selesai</span>
                            <?php } else { ?>
                                <span class="badge bg-secondary">Dibatalkan</span>
                            <?php } ?>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } else { ?>
                        <tr><td colspan="3" class="text-center text-muted p-5"><i class="fa-solid fa-inbox fa-2x mb-2"></i><br>Belum ada pesanan masuk.</td></tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Selesaikan Pesanan -->
<div class="modal fade" id="modalSelesai" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-white"><i class="fa-solid fa-flag-checkered me-2"></i>Selesaikan Pesanan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <form action="update_pesanan.php" method="POST">
          <div class="modal-body">
            <p>Masukkan total biaya yang harus dibayar pelanggan untuk menyelesaikan pesanan ini.</p>
            <input type="hidden" name="id_pesanan" id="id_pesanan_modal">
            <input type="hidden" name="aksi" value="selesai_input">
            <div class="input-group">
                <span class="input-group-text">Rp</span>
                <input type="number" name="total_biaya" class="form-control" placeholder="Contoh: 150000" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-paper-plane me-2"></i>Kirim Tagihan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const modalSelesai = document.getElementById('modalSelesai');
    if (modalSelesai) {
        modalSelesai.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const idPesanan = button.getAttribute('data-id');
            const inputId = modalSelesai.querySelector('#id_pesanan_modal');
            inputId.value = idPesanan;
        });
    }
</script>

</body>
</html>
