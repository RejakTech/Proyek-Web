<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TeknisiKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style_auth.css?v=<?php echo time(); ?>">
</head>
<body class="auth-body">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card auth-card">
                <div class="row g-0">
                    <div class="col-lg-5 auth-image-section d-none d-lg-flex">
                        <img src="../assets/images/logo/logoo.png" alt="Login Image" class="img-fluid">
                        <h3>Selamat Datang Kembali</h3>
                        <p>Satu langkah lagi untuk terhubung dengan ribuan teknisi dan pelanggan di seluruh Indonesia.</p>
                    </div>
                    <div class="col-lg-7 auth-form-section">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-primary">Login Akun Anda</h3>
                            <p class="text-muted">Masuk untuk memesan atau menerima jasa perbaikan.</p>
                        </div>

                        <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "gagal"){ ?>
                            <div class="alert alert-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i>Nomor HP atau Password salah!</div>
                        <?php } elseif(isset($_GET['pesan']) && $_GET['pesan'] == "sukses_register"){ ?>
                            <div class="alert alert-success"><i class="fa-solid fa-check-circle me-2"></i>Pendaftaran berhasil! Silakan login.</div>
                        <?php } ?>

                        <form action="process_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nomor HP / Username</label>
                                <input type="text" name="identifier" class="form-control" placeholder="Masukkan Nomor HP atau Username" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="******" required>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary w-100 py-2 mt-3">Masuk Sekarang</button>
                        </form>

                        <div class="text-center mt-4">
                            <small class="text-muted">Belum punya akun? <a href="register.php" class="fw-bold text-primary">Daftar Disini</a></small>
                            <br>
                            <small class="text-muted"><a href="../index.php" class="text-secondary mt-2 d-inline-block"><i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Beranda</a></small>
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