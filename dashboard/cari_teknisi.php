<?php
session_start();
include '../config/database.php';

if ($_SESSION['role'] != "warga") { header("Location: ../auth/login.php"); exit(); }

// LOGIKA PENCARIAN BARU
$params = [];
$types = '';
$where_clause = "WHERE status='Aktif'"; // Default: Tampilkan semua teknisi aktif
$judul_halaman = "Menampilkan Semua Teknisi";

// 1. Jika user mencari lewat Search Bar
if (isset($_GET['keyword']) && !empty($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    $like_keyword = "%" . $keyword . "%";
    $where_clause .= " AND (jenis_jasa LIKE ? OR deskripsi LIKE ? OR nama LIKE ?)";
    $types .= "sss";
    array_push($params, $like_keyword, $like_keyword, $like_keyword);
    $judul_halaman = "Hasil Pencarian: \"" . htmlspecialchars($keyword) . "\"";
} 
// 2. Jika user mengklik Ikon Kategori
elseif (isset($_GET['kategori']) && !empty($_GET['kategori'])) {
    $kategori = $_GET['kategori'];
    $like_kategori = "%" . $kategori . "%";
    $where_clause .= " AND jenis_jasa LIKE ?";
    $types .= "s";
    array_push($params, $like_kategori);
    $judul_halaman = "Kategori: " . htmlspecialchars($kategori);
}

// Eksekusi Query
$query = "SELECT * FROM teknisi $where_clause";
$stmt = mysqli_prepare($conn, $query);

if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Cari Teknisi Handal - TeknisiKita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_cari_teknisi.css">
</head>
<body>

<div class="container my-5">
    <div class="search-banner text-white text-center">
        <h1 class="display-5 fw-bold">Temukan Teknisi Terbaikmu</h1>
        <p class="lead">Cari berdasarkan nama, keahlian, atau masalah yang kamu hadapi.</p>
        <form action="" method="GET" class="mt-4">
            <div class="input-group input-group-lg w-75 mx-auto">
                <input type="text" name="keyword" class="form-control" placeholder="Contoh: AC, Listrik, CCTV..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                <button class="btn btn-warning fw-bold" type="submit"><i class="fa-solid fa-search me-2"></i>Cari</button>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="warga.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
        <h4 class="mb-0 fw-bold text-secondary"><?php echo $judul_halaman; ?></h4>
    </div>
    
    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="text-center py-5 bg-white rounded-3">
            <i class="fa-solid fa-magnifying-glass-minus fa-5x text-muted mb-4"></i>
            <h2 class="fw-bold">Oops, Teknisi Tidak Ditemukan</h2>
            <p class="text-muted">Coba gunakan kata kunci yang lebih umum atau periksa kembali ejaan Anda.</p>
            <a href="cari_teknisi.php" class="btn btn-primary mt-3">Lihat Semua Teknisi</a>
        </div>
    <?php else: ?>
    <div class="row">
        <?php while($row = mysqli_fetch_assoc($result)){
            $id_tek = $row['id_teknisi'];
            $q_rating = mysqli_prepare($conn, "SELECT AVG(rating) as rata, COUNT(id_ulasan) as jumlah_ulasan FROM ulasan JOIN pesanan ON ulasan.id_pesanan = pesanan.id_pesanan WHERE pesanan.id_teknisi=?");
            mysqli_stmt_bind_param($q_rating, "i", $id_tek);
            mysqli_stmt_execute($q_rating);
            $result_rating = mysqli_stmt_get_result($q_rating);
            $d_rating = mysqli_fetch_assoc($result_rating);

            $rating = number_format((float)($d_rating['rata'] ?? 0), 1);
            $jumlah_ulasan = $d_rating['jumlah_ulasan'] ?? 0;
            $foto_profil = !empty($row['foto_profil']) ? $row['foto_profil'] : 'default.png';
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card card-teknisi h-100">
                <img src="../assets/images/<?php echo htmlspecialchars($foto_profil); ?>" class="img-cover" alt="Foto <?php echo htmlspecialchars($row['nama']); ?>">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0"><?php echo htmlspecialchars($row['nama']); ?></h5>
                        <span class="badge badge-rating bg-warning text-dark"><i class="fa-solid fa-star me-1"></i><?php echo $rating; ?> (<?php echo $jumlah_ulasan; ?>)</span>
                    </div>
                    <p class="text-muted small mb-3"><i class="fa-solid fa-location-dot me-1"></i><?php echo htmlspecialchars($row['alamat']); ?></p>
                    <p class="small text-secondary flex-grow-1"><?php echo htmlspecialchars(substr($row['deskripsi'], 0, 100)); ?>...</p>
                    <div class="border-top pt-3 mt-auto">
                        <h6 class="text-primary fw-bold mb-3">Mulai Rp <?php echo number_format($row['harga_jasa'], 0, ',', '.'); ?></h6>
                        <div class="d-grid gap-2">
                            <a href="form_pesan.php?id_teknisi=<?php echo $row['id_teknisi']; ?>" class="btn btn-primary">Pesan Jasa</a>
                            <?php 
                                $no_wa = $row['nomor_hp'];
                                if(substr($no_wa, 0, 1) == "0"){ $no_wa = "62" . substr($no_wa, 1); }
                            ?>
                            <a href="https://wa.me/<?php echo htmlspecialchars($no_wa); ?>?text=Halo, saya melihat profil Anda di website TeknisiKita." target="_blank" class="btn btn-outline-success"><i class="fa-brands fa-whatsapp me-2"></i>Hubungi via WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>