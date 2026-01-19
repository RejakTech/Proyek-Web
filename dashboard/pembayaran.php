<?php
session_start();
include '../config/database.php';

// Keamanan: Pastikan user adalah warga yang login
if (!isset($_SESSION['status']) || $_SESSION['role'] != 'warga') {
    header("Location: ../auth/login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: warga.php");
    exit();
}

$id_pesanan = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil detail pesanan & teknisi
$query = "SELECT p.*, t.nama as nama_teknisi, t.nomor_hp 
          FROM pesanan p 
          JOIN teknisi t ON p.id_teknisi = t.id_teknisi
          WHERE p.id_pesanan=? AND p.id_warga=?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $id_pesanan, $_SESSION['id']);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    echo "<script>alert('Pesanan tidak valid!'); window.location='warga.php';</script>";
    exit();
}

// Cek jika sudah lunas atau sedang diverifikasi
$cek_bayar = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE id_pesanan=?");
mysqli_stmt_bind_param($cek_bayar, "i", $id_pesanan);
mysqli_stmt_execute($cek_bayar);
$res_cek = mysqli_stmt_get_result($cek_bayar);
if (mysqli_num_rows($res_cek) > 0) {
    $transaksi = mysqli_fetch_assoc($res_cek);
    if($transaksi['status_pembayaran'] == 'Lunas'){
        echo "<script>alert('Pesanan ini sudah lunas. Anda akan diarahkan ke halaman ulasan.'); window.location='beri_ulasan.php?id=$id_pesanan';</script>";
    } else {
        echo "<script>alert('Pembayaran Anda sedang diverifikasi admin.'); window.location='warga.php';</script>";
    }
    exit();
}

$biaya_jasa = $data['total_biaya'];
$biaya_admin = 1000;
$total_bayar = $biaya_jasa + $biaya_admin;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - TeknisiKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_pembayaran.css">
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <a href="warga.php" class="text-decoration-none text-muted mb-3 d-block"><i class="fas fa-arrow-left me-2"></i>Kembali ke Riwayat Pesanan</a>
            <div class="card card-bayar">
                <div class="card-header">
                    <i class="fas fa-wallet"></i>
                    <h2>Konfirmasi Pembayaran</h2>
                    <p class="mb-0">Pekerjaan untuk pesanan #<?php echo $id_pesanan; ?> telah selesai.</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    
                    <div class="rincian-tagihan mb-4">
                        <h5 class="fw-bold mb-3">Rincian Tagihan</h5>
                         <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Biaya Jasa (<?php echo htmlspecialchars($data['nama_teknisi']); ?>)</span>
                                <span class="fw-bold">Rp <?php echo number_format($biaya_jasa, 0, ',', '.'); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Biaya Platform & Admin</span>
                                <span class="fw-bold">Rp <?php echo number_format($biaya_admin, 0, ',', '.'); ?></span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center list-group-item-total fw-bold">
                                TOTAL TAGIHAN
                                <span>Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
                            </li>
                        </ul>
                    </div>

                    <form action="proses_bayar.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_pesanan" value="<?php echo $id_pesanan; ?>">
                        <input type="hidden" name="total" value="<?php echo $total_bayar; ?>">

                        <div class="mb-4">
                            <label class="form-label">Pilih Metode Pembayaran</label>
                            <div class="list-group metode-pembayaran">
                                <input type="radio" name="metode" id="metode-tunai" value="Tunai" class="form-check-input d-none list-group-item-check" onchange="toggleBukti(false)" checked>
                                <label for="metode-tunai" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><strong>Tunai</strong><br><small>Bayar langsung ke teknisi</small></span>
                                    <i class="fa-solid fa-money-bill-wave"></i>
                                </label>
                                <input type="radio" name="metode" id="metode-dana" value="DANA" class="form-check-input d-none list-group-item-check" onchange="toggleBukti(true)">
                                <label for="metode-dana" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span><strong>DANA</strong><br><small><?php echo htmlspecialchars($data['nomor_hp']); ?> (a/n <?php echo htmlspecialchars($data['nama_teknisi']); ?>)</small></span>
                                    <i class="fas fa-wallet"></i>
                                </label>
                            </div>
                        </div>

                        <div class="mb-4" id="upload-section" style="display:none;">
                            <label for="bukti" class="form-label">Upload Bukti Pembayaran</label>
                            <input type="file" id="bukti" name="bukti" class="form-control">
                            <div class="form-text">Pastikan bukti transfer terlihat jelas (JPG, PNG, maks 2MB).</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="bayar" class="btn btn-success btn-lg">
                                <i class="fas fa-check-circle me-2"></i>Saya Sudah Bayar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleBukti(wajibUpload) {
        const section = document.getElementById('upload-section');
        const input = document.getElementById('bukti');
        if (wajibUpload) {
            section.style.display = 'block';
            input.required = true;
        } else {
            section.style.display = 'none';
            input.required = false;
        }
    }
    // Set status awal saat halaman dimuat
    document.addEventListener("DOMContentLoaded", function() {
        const isDana = document.getElementById('metode-dana').checked;
        toggleBukti(isDana);
    });
</script>
</body>
</html>