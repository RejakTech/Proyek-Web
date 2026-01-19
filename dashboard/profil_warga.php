<?php
session_start();
include '../config/database.php';

// Cek keamanan: Hanya warga yang boleh akses
if ($_SESSION['role'] != "warga") {
    header("Location: ../auth/login.php");
    exit();
}

$id_warga = $_SESSION['id'];
$pesan_sukses = '';

// --- LOGIKA BACKEND: UPDATE PROFIL ---
if (isset($_POST['simpan_profil'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp = mysqli_real_escape_string($conn, $_POST['nomor_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // Logika Upload Foto
    $query_foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $nama_foto = time() . '_warga_' . $_FILES['foto']['name'];
        $lokasi_tmp = $_FILES['foto']['tmp_name'];
        $folder_tujuan = "../assets/images/" . $nama_foto;

        if (move_uploaded_file($lokasi_tmp, $folder_tujuan)) {
            $query_foto = ", foto_profil='$nama_foto'";
        }
    }

    $query = "UPDATE warga SET nama='$nama', nomor_hp='$hp', alamat='$alamat' $query_foto WHERE id_warga='$id_warga'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['nama'] = $nama; 
        $pesan_sukses = "Profil berhasil diperbarui!";
    } else {
        echo "<script>alert('Gagal update data!');</script>";
    }
}

// --- AMBIL DATA WARGA SAAT INI ---
$query_data = mysqli_query($conn, "SELECT * FROM warga WHERE id_warga='$id_warga'");
$data = mysqli_fetch_assoc($query_data);

// Cek foto, jika kosong pakai default
$foto_profil = !empty($data['foto_profil']) ? $data['foto_profil'] : 'default.png';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Profil Saya - TeknisiKita</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/style_profil_warga.css">
</head>
<body>

<nav class="navbar navbar-dark navbar-custom mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="warga.php"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
        <a href="../auth/logout.php" class="btn btn-sm btn-light text-success fw-bold"><i class="fa-solid fa-power-off"></i> Logout</a>
    </div>
</nav>

<div class="container py-4">

    <?php if ($pesan_sukses): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-check-circle me-2"></i><?php echo $pesan_sukses; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-4 mb-4">
            <div class="profile-card text-center p-4">
                <img src="../assets/images/<?php echo htmlspecialchars($foto_profil); ?>" class="rounded-circle profile-pic mx-auto mb-3" alt="Foto Profil">
                <h4 class="fw-bold mb-1"><?php echo htmlspecialchars($data['nama']); ?></h4>
                <p class="text-muted mb-3">Warga / Pencari Jasa</p>
                <hr>
                <div class="text-start">
                    <p class="mb-2"><i class="fa-solid fa-phone text-primary me-2"></i> <?php echo htmlspecialchars($data['nomor_hp']); ?></p>
                    <p class="mb-0"><i class="fa-solid fa-map-location-dot text-primary me-2"></i> <?php echo htmlspecialchars($data['alamat']); ?></p>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="form-card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fa-solid fa-user-pen me-2"></i> Edit Informasi Profil</h5>
                </div>
                <div class="card-body p-4">
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor HP (WhatsApp)</label>
                                <input type="number" name="nomor_hp" class="form-control" value="<?php echo htmlspecialchars($data['nomor_hp']); ?>" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3" required><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                            <div class="form-text">Alamat ini akan digunakan otomatis saat Anda memesan layanan.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Ganti Foto Profil</label>
                            <input type="file" name="foto" class="form-control">
                            <div class="form-text">Format: JPG, PNG. Kosongkan jika tidak ingin mengubah foto.</div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" name="simpan_profil" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>