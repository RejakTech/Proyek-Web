<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - TeknisiKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_auth.css?v=<?php echo time(); ?>">
</head>
<body class="auth-body">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card auth-card">
                <div class="row g-0">
                    <div class="col-lg-5 auth-image-section d-none d-lg-flex">
                        <i class="fa-solid fa-user-plus"></i>
                        <h3>Gabung Dengan Kami</h3>
                        <p>Daftarkan diri Anda dan mulailah perjalanan baru sebagai pencari solusi atau penyedia jasa handal.</p>
                    </div>
                    <div class="col-lg-7 auth-form-section">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-primary">Buat Akun Baru</h3>
                            <p class="text-muted">Isi data di bawah untuk mendaftar.</p>
                        </div>
                        
                        <form action="process_register.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Daftar Sebagai:</label>
                                <select name="role" id="role" class="form-select" onchange="toggleForm()" required>
                                    <option value="warga" selected>Warga (Saya mencari jasa)</option>
                                    <option value="teknisi">Teknisi (Saya menyediakan jasa)</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor HP</label>
                                    <input type="number" name="nomor_hp" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2" required></textarea>
                            </div>

                            <div class="mb-3 d-none" id="jasaInput">
                                <label class="form-label">Keahlian / Jenis Jasa</label>
                                <input type="text" name="jenis_jasa" class="form-control" placeholder="Contoh: Servis AC, Perbaikan Listrik">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <button type="submit" name="register" class="btn btn-primary w-100 py-2 mt-3">Daftar Sekarang</button>
                        </form>
                        
                        <div class="text-center mt-4">
                            <small class="text-muted">Sudah punya akun? <a href="login.php" class="fw-bold text-primary">Login disini</a></small>
                            <br>
                            <small class="text-muted"><a href="../index.php" class="text-secondary mt-2 d-inline-block"><i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Beranda</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleForm() {
        var role = document.getElementById("role").value;
        var jasaInput = document.getElementById("jasaInput");
        if(role === "teknisi") {
            jasaInput.classList.remove("d-none");
            jasaInput.querySelector('input').required = true;
        } else {
            jasaInput.classList.add("d-none");
            jasaInput.querySelector('input').required = false;
        }
    }
    // Panggil sekali saat load untuk set state awal
    toggleForm();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>