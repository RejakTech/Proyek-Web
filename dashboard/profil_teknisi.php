<?php
session_start();
include '../config/database.php';

// Cek keamanan: Hanya teknisi yang bisa mengakses
if (!isset($_SESSION['role']) || $_SESSION['role'] != "teknisi") {
    header("Location: ../auth/login.php?pesan=dilarang");
    exit();
}

$id_teknisi = $_SESSION['id'];
$pesan_sukses = '';
$pesan_error = '';

// --- LOGIKA 1: UPDATE PROFIL UTAMA ---
if (isset($_POST['update_profil'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp = mysqli_real_escape_string($conn, $_POST['nomor_hp']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga_jasa']);
    $query_foto_update = "";

    if (!empty($_FILES['foto']['name'])) {
        // Validasi ekstensi file
        $ekstensi_diperbolehkan = array('png','jpg','jpeg');
        $x = explode('.', $_FILES['foto']['name']);
        $ekstensi = strtolower(end($x));
        if(in_array($ekstensi, $ekstensi_diperbolehkan)){
            $nama_file = time() . '_profil_' . $_FILES['foto']['name'];
            if(move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/" . $nama_file)){
                $query_foto_update = ", foto_profil='$nama_file'";
            }
        }
    }

    $query = "UPDATE teknisi SET nama='$nama', nomor_hp='$hp', alamat='$alamat', deskripsi='$deskripsi', harga_jasa='$harga' $query_foto_update WHERE id_teknisi='$id_teknisi'";
    if (mysqli_query($conn, $query)) {
        $pesan_sukses = "Profil berhasil diperbarui!";
        $_SESSION['nama'] = $nama; // Update session name
    } else {
        $pesan_error = "Gagal memperbarui profil.";
    }
}

// --- LOGIKA 2: GANTI PASSWORD ---
if (isset($_POST['ganti_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    $data_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT password FROM teknisi WHERE id_teknisi='$id_teknisi'"));

    if (password_verify($password_lama, $data_user['password'])) {
        if ($password_baru === $konfirmasi_password) {
            $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
            mysqli_query($conn, "UPDATE teknisi SET password='$hashed_password' WHERE id_teknisi='$id_teknisi'");
            $pesan_sukses = "Password berhasil diubah.";
        } else {
            $pesan_error = "Konfirmasi password baru tidak cocok.";
        }
    } else {
        $pesan_error = "Password lama salah.";
    }
}

// --- LOGIKA 3: UPLOAD FOTO GALERI ---
if (isset($_POST['upload_galeri'])) {
    if (!empty($_FILES['foto_kegiatan']['name'])) {
        $nama_galeri = time() . '_kerja_' . basename($_FILES['foto_kegiatan']['name']);
        if (move_uploaded_file($_FILES['foto_kegiatan']['tmp_name'], "../assets/images/" . $nama_galeri)) {
            mysqli_query($conn, "INSERT INTO galeri_teknisi (id_teknisi, foto_kegiatan) VALUES ('$id_teknisi', '$nama_galeri')");
            $pesan_sukses = "Foto kegiatan berhasil ditambahkan!";
        } else {
            $pesan_error = "Gagal mengupload foto.";
        }
    }
}

// --- LOGIKA 4: HAPUS FOTO GALERI ---
if (isset($_GET['hapus_foto'])) {
    $id_foto = intval($_GET['hapus_foto']);
    // Optional: Ambil nama file untuk dihapus dari server
    $q_get_foto = mysqli_query($conn, "SELECT foto_kegiatan FROM galeri_teknisi WHERE id_foto='$id_foto' AND id_teknisi='$id_teknisi'");
    if(mysqli_num_rows($q_get_foto) > 0) {
        $d_foto = mysqli_fetch_assoc($q_get_foto);
        $file_path = "../assets/images/" . $d_foto['foto_kegiatan'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
        mysqli_query($conn, "DELETE FROM galeri_teknisi WHERE id_foto='$id_foto'");
        header("Location: profil_teknisi.php?pesan=sukses_hapus");
        exit();
    }
}
if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses_hapus') {
    $pesan_sukses = "Foto berhasil dihapus.";
}


// --- AMBIL DATA TERKINI UNTUK TAMPILAN ---
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM teknisi WHERE id_teknisi='$id_teknisi'"));
$foto_profil = !empty($data['foto_profil']) ? $data['foto_profil'] : 'default.png';
$q_rating = mysqli_query($conn, "SELECT AVG(rating) as rata, COUNT(rating) as jumlah FROM ulasan JOIN pesanan ON ulasan.id_pesanan = pesanan.id_pesanan WHERE pesanan.id_teknisi='$id_teknisi'");
$d_rating = mysqli_fetch_assoc($q_rating);
$rating_skor = number_format($d_rating['rata'] ?? 0, 1);
$jumlah_ulasan = $d_rating['jumlah'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Profil - <?php echo htmlspecialchars($data['nama']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_profil_teknisi.css">
</head>
<body>

<nav class="navbar navbar-dark bg-success shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold" href="teknisi.php"><i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard</a>
        <a href="../auth/logout.php" class="btn btn-sm btn-light text-success fw-bold"><i class="fa-solid fa-power-off"></i> Logout</a>
    </div>
</nav>

<div class="container py-4">
    <!-- Header Profil -->
    <div class="profile-header text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-auto">
                <img src="../assets/images/<?php echo htmlspecialchars($foto_profil); ?>" class="rounded-circle profile-pic">
            </div>
            <div class="col-md">
                <h2 class="mb-1"><?php echo htmlspecialchars($data['nama']); ?></h2>
                <p class="mb-2 opacity-75"><?php echo htmlspecialchars($data['jenis_jasa']); ?></p>
                <div class="d-flex align-items-center justify-content-center justify-content-md-start">
                    <span class="badge bg-warning text-dark me-2"><?php echo $rating_skor; ?> <i class="fa-solid fa-star"></i></span>
                    <span class="small opacity-75">dari <?php echo $jumlah_ulasan; ?> ulasan</span>
                </div>
            </div>
            <div class="col-md-auto text-center text-md-end mt-3 mt-md-0">
                <small class="d-block opacity-75">Harga Jasa Mulai</small>
                <h4 class="fw-bold">Rp <?php echo number_format($data['harga_jasa'], 0, ',', '.'); ?></h4>
            </div>
        </div>
    </div>

    <?php if ($pesan_sukses): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-check-circle me-2"></i><?php echo $pesan_sukses; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>
    <?php if ($pesan_error): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fa-solid fa-exclamation-triangle me-2"></i><?php echo $pesan_error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-3">
            <!-- Navigasi Tab -->
            <div class="card mb-4">
                <div class="card-body p-2">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active text-start" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button"><i class="fa-solid fa-user-edit me-2"></i>Edit Profil</button>
                        <button class="nav-link text-start" id="v-pills-gallery-tab" data-bs-toggle="pill" data-bs-target="#v-pills-gallery" type="button"><i class="fa-solid fa-images me-2"></i>Galeri Proyek</button>
                        <button class="nav-link text-start" id="v-pills-security-tab" data-bs-toggle="pill" data-bs-target="#v-pills-security" type="button"><i class="fa-solid fa-shield-alt me-2"></i>Keamanan</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-9">
            <!-- Konten Tab -->
            <div class="tab-content" id="v-pills-tabContent">
                <!-- Tab Edit Profil -->
                <div class="tab-pane fade show active" id="v-pills-profile">
                    <div class="card">
                        <div class="card-header"><h5 class="mb-0">Informasi Pribadi & Jasa</h5></div>
                        <div class="card-body p-4">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-md-6 mb-3"><label class="form-label">Nama Lengkap</label><input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" required></div>
                                    <div class="col-md-6 mb-3"><label class="form-label">Nomor HP (WhatsApp)</label><input type="text" name="nomor_hp" class="form-control" value="<?php echo htmlspecialchars($data['nomor_hp']); ?>" required></div>
                                </div>
                                <div class="mb-3"><label class="form-label">Alamat / Basecamp</label><input type="text" name="alamat" class="form-control" value="<?php echo htmlspecialchars($data['alamat']); ?>" required></div>
                                <div class="mb-3"><label class="form-label">Deskripsi Diri & Keahlian</label><textarea name="deskripsi" class="form-control" rows="4" placeholder="Contoh: Ahli perbaikan AC dengan pengalaman 5 tahun..."><?php echo htmlspecialchars($data['deskripsi']); ?></textarea></div>
                                <div class="row align-items-end">
                                    <div class="col-md-6 mb-3"><label class="form-label">Harga Jasa Mulai (Rp)</label><input type="number" name="harga_jasa" class="form-control" value="<?php echo htmlspecialchars($data['harga_jasa']); ?>" required></div>
                                    <div class="col-md-6 mb-3"><label class="form-label">Ganti Foto Profil (.jpg, .png)</label><input type="file" name="foto" class="form-control"></div>
                                </div>
                                <button type="submit" name="update_profil" class="btn btn-success"><i class="fa-solid fa-save me-2"></i>Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tab Galeri Proyek -->
                <div class="tab-pane fade" id="v-pills-gallery">
                    <div class="card">
                         <div class="card-header"><h5 class="mb-0">Galeri Proyek</h5></div>
                        <div class="card-body p-4">
                            <p class="text-muted">Upload foto hasil kerja Anda untuk membangun kepercayaan pelanggan.</p>
                            <form method="POST" enctype="multipart/form-data" class="mb-4 p-3 bg-light rounded border">
                                <div class="input-group"><input type="file" name="foto_kegiatan" class="form-control" required><button class="btn btn-success" type="submit" name="upload_galeri"><i class="fa-solid fa-upload me-2"></i>Upload</button></div>
                            </form>
                            <div class="row g-3">
                                <?php
                                $galeri = mysqli_query($conn, "SELECT * FROM galeri_teknisi WHERE id_teknisi='$id_teknisi' ORDER BY id_foto DESC");
                                if(mysqli_num_rows($galeri) > 0){
                                    while($g = mysqli_fetch_assoc($galeri)){
                                ?>
                                    <div class="col-md-4 col-sm-6">
                                        <div class="card position-relative">
                                            <img src="../assets/images/<?php echo htmlspecialchars($g['foto_kegiatan']); ?>" class="gallery-img">
                                            <a href="profil_teknisi.php?hapus_foto=<?php echo $g['id_foto']; ?>" class="btn btn-danger btn-sm delete-btn" onclick="return confirm('Yakin ingin menghapus foto ini?')"><i class="fa-solid fa-trash"></i></a>
                                        </div>
                                    </div>
                                <?php 
                                    }
                                } else {
                                    echo '<div class="col-12 text-center text-muted py-5"><i class="fas fa-images fa-3x mb-2"></i><br>Belum ada foto di galeri.</div>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Keamanan -->
                <div class="tab-pane fade" id="v-pills-security">
                    <div class="card">
                         <div class="card-header"><h5 class="mb-0">Ubah Password</h5></div>
                        <div class="card-body p-4">
                            <form method="POST">
                                <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
                                <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password_baru" class="form-control" required></div>
                                <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="konfirmasi_password" class="form-control" required></div>
                                <button type="submit" name="ganti_password" class="btn btn-success"><i class="fa-solid fa-key me-2"></i>Ubah Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
