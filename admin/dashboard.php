<?php
session_start();
include '../config/database.php';

// Cek Security
if ($_SESSION['status'] != "login" || $_SESSION['role'] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

// Ambil Parameter Halaman (Default: home)
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Panel - TeknisiKita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_admin.css">
</head>
<body>

<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-user-shield me-2"></i>
            <span>Admin Panel</span>
        </div>
        <ul class="list-unstyled">
            <li><a href="?page=home" class="<?php echo $page=='home'?'active':''; ?>"><i class="fa-solid fa-gauge"></i> Dashboard</a></li>
            <li><a href="?page=pengguna" class="<?php echo $page=='pengguna'?'active':''; ?>"><i class="fa-solid fa-users"></i> Data Pengguna</a></li>
            <li><a href="?page=keuangan" class="<?php echo $page=='keuangan'?'active':''; ?>"><i class="fa-solid fa-wallet"></i> Laporan Keuangan</a></li>
            <li><a href="?page=penilaian" class="<?php echo $page=='penilaian'?'active':''; ?>"><i class="fa-solid fa-star"></i> Laporan Penilaian</a></li>
            <li class="mt-4"><a href="../auth/logout.php" class="text-danger"><i class="fa-solid fa-power-off"></i> Logout</a></li>
        </ul>
    </div>
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="p-4 w-100" style="min-height: 100vh; background-color: #f0f2f5;">
        
        <!-- Header Content -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <button class="btn btn-primary d-md-none" type="button" id="sidebar-toggle">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h3 class="fw-bold mb-0 d-none d-md-block text-secondary">
                <?php 
                    if($page == 'home') echo 'Ringkasan Sistem';
                    if($page == 'pengguna') echo 'Manajemen Data Pengguna';
                    if($page == 'keuangan') echo 'Laporan Transaksi & Keuangan';
                    if($page == 'penilaian') echo 'Laporan Kinerja Teknisi';
                ?>
            </h3>
            <div class="d-flex align-items-center">
                <i class="fa-solid fa-user-circle fa-2x text-secondary me-2"></i>
                <span class="fw-bold"><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
            </div>
        </div>

        <?php if($page == 'home') { ?>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-card bg-primary-soft">
                        <small>Total Warga</small>
                        <h2><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM warga")); ?></h2>
                        <i class="icon fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-card bg-success-soft">
                        <small>Total Teknisi</small>
                        <h2><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM teknisi")); ?></h2>
                        <i class="icon fa-solid fa-helmet-safety"></i>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-card bg-warning-soft">
                        <small>Pesanan Selesai</small>
                        <h2><?php echo mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pesanan WHERE status_pesanan='Selesai'")); ?></h2>
                        <i class="icon fa-solid fa-check-double"></i>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="stat-card bg-info-soft">
                        <small>Total Pemasukan</small>
                        <h2 class="fs-4">
                            <?php 
                            $duit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_tagihan) as total FROM transaksi"));
                            echo "Rp " . number_format($duit['total'] ?? 0, 0, ',', '.');
                            ?>
                        </h2>
                        <i class="icon fa-solid fa-sack-dollar"></i>
                    </div>
                </div>
            </div>

        <?php } elseif($page == 'pengguna') { ?>
            <div class="card mb-4">
                <div class="card-header bg-white"><i class="fa-solid fa-helmet-safety me-2"></i>Daftar Teknisi</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Keahlian</th>
                                    <th>No HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q_tek = mysqli_query($conn, "SELECT * FROM teknisi ORDER BY id_teknisi DESC");
                                while($tek = mysqli_fetch_assoc($q_tek)){
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($tek['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($tek['jenis_jasa']); ?></td>
                                    <td><?php echo htmlspecialchars($tek['nomor_hp']); ?></td>
                                    <td>
                                        <a href="hapus_pengguna.php?id=<?php echo $tek['id_teknisi']; ?>&role=teknisi" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus teknisi ini? Semua data terkait akan hilang!')">
                                           <i class="fa-solid fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white"><i class="fa-solid fa-users me-2"></i>Daftar Warga</div>
                <div class="card-body">
                     <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>No HP</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q_warga = mysqli_query($conn, "SELECT * FROM warga ORDER BY id_warga DESC");
                                while($war = mysqli_fetch_assoc($q_warga)){
                                ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($war['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($war['alamat']); ?></td>
                                    <td><?php echo htmlspecialchars($war['nomor_hp']); ?></td>
                                    <td>
                                        <a href="hapus_pengguna.php?id=<?php echo $war['id_warga']; ?>&role=warga" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus warga ini?')">
                                           <i class="fa-solid fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php } elseif($page == 'keuangan') { ?>
            <div class="card">
                <div class="card-header bg-white"><i class="fa-solid fa-receipt me-2"></i>Riwayat Transaksi Masuk</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Pesanan</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Total Tagihan</th>
                                    <th class="text-center">Bukti</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q_duit = mysqli_query($conn, "SELECT * FROM transaksi ORDER BY tanggal_bayar DESC");
                                while($tr = mysqli_fetch_assoc($q_duit)){
                                ?>
                                <tr>
                                    <td>#<?php echo $tr['id_pesanan']; ?></td>
                                    <td><?php echo date('d M Y, H:i', strtotime($tr['tanggal_bayar'])); ?></td>
                                    <td class="fw-bold text-success">Rp <?php echo number_format($tr['total_tagihan'], 0, ',', '.'); ?></td>
                                    <td class="text-center">
                                        <a href="../assets/images/<?php echo $tr['bukti_pembayaran']; ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="fa-solid fa-image"></i> Lihat
                                        </a>
                                    </td>
                                    <td class="text-center"><span class="badge bg-success">Lunas</span></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        <?php } elseif($page == 'penilaian') { ?>
            <div class="card">
                <div class="card-header bg-white"><i class="fa-solid fa-star-half-stroke me-2"></i>Laporan Kinerja Teknisi</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Teknisi Dinilai</th>
                                    <th>Oleh Warga</th>
                                    <th class="text-center">Rating</th>
                                    <th>Komentar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $q_ulasan = "SELECT u.*, t.nama AS nama_teknisi, w.nama AS nama_warga 
                                             FROM ulasan u
                                             JOIN pesanan p ON u.id_pesanan = p.id_pesanan
                                             JOIN teknisi t ON p.id_teknisi = t.id_teknisi
                                             JOIN warga w ON p.id_warga = w.id_warga
                                             ORDER BY u.id_ulasan DESC";
                                
                                $res_ulasan = mysqli_query($conn, $q_ulasan);
                                while($rev = mysqli_fetch_assoc($res_ulasan)){
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?php echo htmlspecialchars($rev['nama_teknisi']); ?></div>
                                    </td>
                                    <td>
                                        <div class="text-muted"><?php echo htmlspecialchars($rev['nama_warga']); ?></div>
                                        <small><?php echo date('d M Y', strtotime($rev['tanggal_ulasan'])); ?></small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning text-dark">
                                            <i class="fa-solid fa-star"></i> <?php echo $rev['rating']; ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($rev['komentar']); ?></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php } ?>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
            });
        }
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            });
        }
    });
</script>
</body>
</html>