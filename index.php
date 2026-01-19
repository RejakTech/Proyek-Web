<!DOCTYPE html>
<html lang="id" class="no-js">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <meta name="description" content="" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>TeknisiKita - Jasa Teknisi Terpercaya</title>

    <!-- ========================= CSS here ========================= -->
    <link rel="stylesheet" href="assets/css/bootstrap-5.0.0-beta1.min.css" />
    <link rel="stylesheet" href="assets/css/LineIcons.2.0.css" />
    <link rel="stylesheet" href="assets/css/tiny-slider.css" />
    <link rel="stylesheet" href="assets/css/animate.css" />
    <link rel="stylesheet" href="assets/css/lindy-uikit.css" />
    <link rel="stylesheet" href="assets/css/style.css" />

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
  </head>
  <body>
    <!-- ========================= preloader start ========================= -->
    <div class="preloader">
      <div class="loader">
        <div class="spinner">
          <div class="spinner-container">
            <div class="spinner-rotator">
              <div class="spinner-left">
                <div class="spinner-circle"></div>
              </div>
              <div class="spinner-right">
                <div class="spinner-circle"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- ========================= preloader end ========================= -->
    <section id="home" class="hero-section-wrapper-5">
      <header class="header header-6">
        <div class="navbar-area">
          <div class="container">
            <div class="row align-items-center">
              <div class="col-lg-12">
                <nav class="navbar navbar-expand-lg">
                  <a class="navbar-brand" href="index.html">
                    <img src="assets/images/logo/logo.png" alt="Logo" />
                  </a>
                  <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent6"
                    aria-controls="navbarSupportedContent6"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                  >
                    <span class="toggler-icon"></span>
                    <span class="toggler-icon"></span>
                    <span class="toggler-icon"></span>
                  </button>

                  <div
                    class="collapse navbar-collapse sub-menu-bar"
                    id="navbarSupportedContent6"
                  >
                    <ul id="nav6" class="navbar-nav ms-auto">
                      <li class="nav-item">
                        <a class="page-scroll active" href="auth/register.php"
                          >Daftar</a
                        >
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="auth/login.php">Masuk</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="#layanan">Layanan</a>
                      </li>

                      <li class="nav-item">
                        <a class="page-scroll" href="#visi">Visi & Misi</a>
                      </li>
                      <li class="nav-item">
                        <a class="page-scroll" href="https://wa.me/6288707502243" target="_blank">Hubungi</a>
                      </li>
                    </ul>
                  </div>

                  <!-- navbar collapse -->
                </nav>
                <!-- navbar -->
              </div>
            </div>
            <!-- row -->
          </div>
          <!-- container -->
        </div>
        <!-- navbar area -->
      </header>

      <!-- ========================= hero-5 start ========================= -->
      <div
        class="hero-section hero-style-5 img-bg"
        style="background-image: url('assets/images/hero/hero-5/hero-bg.svg')"
      >
        <div class="container">
          <div class="row">
            <div class="col-lg-6">
              <div class="hero-content-wrapper">
                <h2 class="mb-30 wow fadeInUp" data-wow-delay=".2s">
                  Solusi Masalah Peralatan Rumah
                </h2>
                <p class="mb-30 wow fadeInUp" data-wow-delay=".4s">
                  Cari teknisi AC, Listrik, atau Pipa bocor? Kami hubungkan Anda
                  dengan teknisi profesional di sekitar Anda dalam hitungan
                  menit.
                </p>
                <div class="mt-4">
                  <a
                    href="auth/register.php"
                    class="btn btn-primary btn-lg shadow-lg"
                    ><i class="fa-solid fa-user-plus"></i> Buat Akun Warga</a
                  >
                  <a
                    href="auth/register.php"
                    class="btn btn-outline-secondary btn-lg ms-2"
                    ><i class="fa-solid fa-helmet-safety"></i> Gabung Jadi
                    Teknisi</a
                  >
                </div>
              </div>
            </div>
            <div class="col-lg-6 align-self-end">
              <div class="hero-image wow fadeInUp" data-wow-delay=".5s">
                <img
                  src="assets/images/hero/fera.png"
                  alt=""
                  style="max-width: 100%; height: auto; width: 100%"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- ========================= hero-5 end ========================= -->
    </section>

    <section id="layanan" class="py-5">
        <div class="container">
            <div class="row justify-content-center">
          <div class="col-xxl-5 col-xl-5 col-lg-7 col-md-8">
            <div class="section-title text-center mb-60">
              <h3 class="mb-15 wow fadeInUp" data-wow-delay=".2s">
                Layanan
              </h3>
            </div>
          </div>
        </div>

            <div class="service-scroll-container">
                <?php
                // Array Data Layanan (Bisa ditambah sesuka hati)
                $layanan = [
                    ["nama" => "Service AC", "img" => "assets/images/teknisi/ac.jpeg"],
                    ["nama" => "Service Kipas Angin", "img" => "assets/images/teknisi/kipas.jpeg"],
                    ["nama" => "Service Mesin Cuci", "img" => "assets/images/teknisi/mesincuci.jpeg"],
                    ["nama" => "Service Kulkas", "img" => "assets/images/teknisi/kulkas.jpeg"],
                    ["nama" => "Service Kompor Gas", "img" => "assets/images/teknisi/kompor.jpeg"],
                    ["nama" => "Kelistrikan", "img" => "assets/images/teknisi/listrik.jpeg"],
                    ["nama" => "Pompa Air", "img" => "assets/images/teknisi/pompaair.jpeg"],
                    ["nama" => "CCTV", "img" => "assets/images/teknisi/cctv.jpeg"],
  
                ];

                foreach ($layanan as $l) {
                ?>
                    <div class="service-item" onclick="window.location.href='auth/register.php'">
                        <div class="service-img-box">
                            <img src="<?php echo $l['img']; ?>" alt="<?php echo $l['nama']; ?>">
                        </div>
                        <h6 class="fw-bold text-dark"><?php echo $l['nama']; ?></h6>
                    </div>
                <?php } ?>
            </div>

        </div>
    </section>


    <!-- ========================= feature style-5 start ========================= -->
    <section id="feature" class="feature-section feature-style-5">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-xxl-5 col-xl-5 col-lg-7 col-md-8">
            <div class="section-title text-center mb-60">
              <h3 class="mb-15 wow fadeInUp" data-wow-delay=".2s">
                Keuntungan Yang Anda Dapatkan
              </h3>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4 col-md-6">
            <div class="single-feature wow fadeInUp" data-wow-delay=".2s">
              <div class="display-5 text-primary mb-3">
                <i class="fa-solid fa-bolt"></i>
              </div>
              <div class="content">
                <h5>Respon Cepat</h5>
                <p>
                  Teknisi akan segera merespon pesanan Anda kurang dari 30
                  menit.
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="single-feature wow fadeInUp" data-wow-delay=".4s">
              <div class="display-5 text-success mb-3">
                <i class="fa-solid fa-shield-halved"></i>
              </div>
              <div class="content">
                <h5>Terverifikasi</h5>
                <p>
                  Semua teknisi telah melalui proses verifikasi data yang ketat.
                </p>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="single-feature wow fadeInUp" data-wow-delay=".6s">
              <div class="display-5 text-warning mb-3">
                <i class="fa-solid fa-star"></i>
              </div>
              <div class="content">
                <h5>Layanan Terbaik</h5>
                <p>
                  Sistem rating memastikan Anda mendapatkan pelayanan bintang
                  lima.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- ========================= feature style-5 end ========================= -->

    <!-- ========================= about style-4 start ========================= -->
    <section id="visi" class="about-section about-style-4">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-xl-5 col-lg-6">
            <div class="about-content-wrapper">
              <div class="section-title mb-30">
                <h3 class="mb-25 wow fadeInUp" data-wow-delay=".2s">
                  Visi dan Misi Kami
                </h3>
                <p class="wow fadeInUp" data-wow-delay=".3s">
                  Menjadi ekosistem layanan home service #1 di Pekanbaru yang
                  menghubungkan keahlian teknisi lokal dengan kebutuhan setiap
                  rumah tangga secara digital.
                </p>
              </div>
              <ul>
                <li class="wow fadeInUp" data-wow-delay=".35s">
                  <i class="lni lni-checkmark-circle"></i>
                  Menghadirkan teknisi ke depan pintu Anda hanya dalam satu
                  klik.
                </li>
                <li class="wow fadeInUp" data-wow-delay=".4s">
                  <i class="lni lni-checkmark-circle"></i>
                  Menjamin kepastian harga dan keamanan data pengguna.
                </li>
                <li class="wow fadeInUp" data-wow-delay=".45s">
                  <i class="lni lni-checkmark-circle"></i>
                  Meningkatkan pendapatan teknisi lokal melalui akses pasar
                  digital yang lebih luas.
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-7 col-lg-6">
            <div
              class="about-image text-lg-right wow fadeInUp"
              data-wow-delay=".5s"
            >
              <img
                src="assets/images/hero/fotokami.png"
                alt=""
                style="max-width: 100%; height: auto; width: 100%"
              />
            </div>
          </div>
        </div>
      </div>
    </section>    

    <footer class="text-center py-4 mt-5 border-top">
      <p class="mb-0 text-muted">
        &copy; 2025 TeknisiKita - Proyek Sistem Informasi Semester 3
      </p>
    </footer>

    <!-- ========================= JS here ========================= -->
    <script src="assets/js/bootstrap-5.0.0-beta1.min.js"></script>
    <script src="assets/js/tiny-slider.js"></script>
    <script src="assets/js/wow.min.js"></script>
    <script src="assets/js/main.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Ambil elemen container
            const container = document.getElementById('scrollContainer');

            if (container) {
                // FUNGSI 1: Scroll pakai Mouse Wheel (Roda Mouse)
                container.addEventListener("wheel", (evt) => {
                    evt.preventDefault();
                    
                    // Matikan smooth scroll CSS sementara agar responsif
                    container.style.scrollBehavior = "auto";
                    
                    // Geser scroll (Angka 3 adalah kecepatan scroll)
                    container.scrollLeft += evt.deltaY * 3;
                    
                    // Nyalakan lagi smooth scroll setelah selesai (opsional)
                    setTimeout(() => {
                        container.style.scrollBehavior = "smooth";
                    }, 200);
                });
                
                console.log("Fitur Scroll Horizontal Aktif!"); // Cek di Console Browser (F12)
            } else {
                console.error("Element scrollContainer tidak ditemukan!");
            }
        });

        // FUNGSI 2: Tombol Panah Kanan/Kiri
        function geserKanan() {
            const container = document.getElementById('scrollContainer');
            container.style.scrollBehavior = "smooth"; // Pastikan smooth aktif utk tombol
            container.scrollBy({ left: 300, behavior: 'smooth' });
        }

        function geserKiri() {
            const container = document.getElementById('scrollContainer');
            container.style.scrollBehavior = "smooth";
            container.scrollBy({ left: -300, behavior: 'smooth' });
        }
    </script>
  </body>
</html>
