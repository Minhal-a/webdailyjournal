<?php
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Memories</title>
    <link rel="icon" href="img/icon.jpg" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <style>
      /* ================= LIGHT MODE (DEFAULT) ================= */
      body {
        background-color: #ffffff;
        color: #000;
        transition: background-color 0.5s, color 0.5s;
      }

      nav.navbar {
        background-color: #f8f9fa;
        transition: background-color 0.5s;
      }

      #hero {
        background-color: #f8d7da;
        transition: background-color 0.5s, color 0.5s;
      }

      /* ================= DARK MODE ================= */
      .dark-mode {
        background-color: #2b1b12;
        color: #f5f5f5;
      }

      .dark-mode nav.navbar {
        background-color: #3b2418;
      }

      .dark-mode #hero {
        background-color: #5a3520;
      }

      .dark-mode .nav-link,
      .dark-mode .navbar-brand {
        color: #ffffff !important;
      }

      /* ==== Dark mode untuk bagian Article ==== */
      body.dark-mode .card {
        background-color: #2e2e2e;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.1);
      }

      body.dark-mode .card .card-title {
        color: #ffffff;
      }

      body.dark-mode .card .card-text {
        color: #e0e0e0;
      }

      body.dark-mode .card-footer small {
        color: #cccccc;
      }

      body.dark-mode .card-footer .text-body-secondary {
        color: #cccccc !important;
      }

      /* ================= TOMBOL ICON MODE ================= */
      .theme-btn {
        border: 2px solid transparent;
        background-color: #f1f1f1;
        border-radius: 12px;
        font-size: 1.4rem;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 10px;
        cursor: pointer;
        transition: all 0.3s;
        color: #000;
      }

      .theme-btn:hover {
        transform: scale(1.1);
        border-color: #dc3545;
      }

      .theme-btn.active {
        background-color: #dc3545;
        color: #ffff;
      }

      .dark-mode .theme-btn {
        background-color: #4a2f20;
        color: #fff;
      }

      .dark-mode .theme-btn.active {
        background-color: #dc3545;
        color: #fff;
      }

      /* ================= HAMBURGER ICON ================= */
      .navbar-toggler {
        border: none;
      }

      .navbar-toggler-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%280,0,0,0.8%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
        transition: filter 0.5s;
      }

      .dark-mode .navbar-toggler-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba%28255,255,255,0.9%29' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
      }

      @media (max-width: 768px) {
        #profile img {
          margin-bottom: 15px;
        }
        #profile table {
          text-align: center;
        }
        #profile th {
          text-align: left;
        }
      }

      /* --- DAY CARD --- */
      .day-card {
        border-radius: 20px;
        padding: 20px;
        color: black;
        transition: transform 0.3s ease;
      }
      .day-card:hover {
        transform: scale(1.03);
      }

      .senin {
        background-color: #e63946;
      }
      .selasa {
        background-color: #00b894;
      }
      .rabu {
        background-color: #0984e3;
      }
      .kamis {
        background-color: #a35744;
      }
      .jumat {
        background-color: #727911;
      }
      .sabtu {
        background-color: #7ec4e0;
      }
      .minggu {
        background-color: #14d65b;
      }

      /* --- Sub jadwal di dalam hari --- */
      .sub-schedule {
        background-color: rgba(255, 255, 255, 0.15);
        border-radius: 15px;
        padding: 15px;
        margin-bottom: 10px;
        transition: transform 0.3s ease, background-color 0.3s ease;
      }

      /* Variasi warna halus untuk jam pertama dan kedua */
      .sub-schedule.satu {
        background-color: rgba(255, 255, 255, 0.25);
      }
      .sub-schedule.dua {
        background-color: rgba(255, 255, 255, 0.15);
      }

      /* Efek hover untuk kotak dalam */
      .sub-schedule:hover {
        transform: scale(1.08);
        background-color: rgba(100, 174, 243, 0.35);
      }

      body.dark-mode .day-card {
        opacity: 0.9;
      }
      body.dark-mode .sub-schedule {
        background-color: rgba(100, 174, 143, 0.07);
      }

      body.dark-mode .day-card {
        color: #ffffff;
      }

      /* ===== PROFIL SECTION ===== */
      #profile {
        background-color: #f4f4f8;
        color: #222;
        border-radius: 20px;
        padding: 60px 20px;
        transition: background-color 0.5s, color 0.5s;
      }

      body.dark-mode #profile {
        background-color: #2f2b2a;
        color: #e8e8e8;
      }

      /* Kontainer utama profil */
      .profile-container {
        max-width: 900px;
        margin: 0 auto;
      }

      /* Susunan foto dan teks sejajar */
      .profile-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
        flex-wrap: wrap;
      }

      /* Foto profil */
      .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid white;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
      }

      /* Teks profil */
      .profile-text {
        flex: 1;
        min-width: 250px;
        text-align: left;
        font-size: 1rem;
      }

      .profile-text p {
        margin: 6px 0;
      }

      /* Link */
      .profile-text a {
        color: #007bff;
        text-decoration: none;
      }

      .profile-text a:hover {
        text-decoration: underline;
      }

      /* DARK MODE LINK */
      body.dark-mode .profile-text a {
        color: #f5b971;
      }

      /* === Baris informasi profil === */
      .info-row {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 6px;
      }

      .info-row strong {
        width: 130px; /* lebar kolom kiri agar sejajar */
        font-weight: 600;
      }

      .info-row span {
        flex: 1;
      }

      /* Link styling */
      .info-row a {
        color: #007bff;
        text-decoration: none;
      }

      .info-row a:hover {
        text-decoration: underline;
      }

      body.dark-mode .info-row a {
        color: #f5b971;
      }

      /* === Versi Mobile === */
      @media (max-width: 768px) {
        .info-row {
          flex-direction: row; /* tetap sejajar horizontal */
          justify-content: flex-start;
          text-align: left;
        }

        .info-row strong {
          width: 100px;
        }

        .profile-text {
          text-align: left;
        }
      }

      /* Responsif */
      @media (max-width: 768px) {
        .day-card {
          margin-bottom: 20px;
        }
      }
    </style>
  </head>

  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">Memories</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>

          <!-- Tombol Tema -->
          <div class="d-flex align-items-center ms-3">
            <button id="lightBtn" class="theme-btn active" title="Light Mode">
              <i class="bi bi-sun"></i>
            </button>
            <button id="darkBtn" class="theme-btn" title="Dark Mode">
              <i class="bi bi-moon"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="text-center p-5 text-sm-start hero">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/foto1.jpg" class="img-fluid" width="300" />
          <div>
            <h1 class="fw-bold display-4">Our Memories, Our Story</h1>
            <h4 class="lead-display-6">
              Tempat ngumpulin kenangan bareng teman-teman. Dari momen seru di
              kelas, acara perpisahan, sampai jalan-jalan bareng — semuanya ada
              di sini.
            </h4>
            <h6>
              <span id="tanggal"></span>
              <span id="jam"></span> 
            </h6>
          </div>
        </div>
      </div>
    </section>

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql); 

          while($row = $hasil->fetch_assoc()){
          ?>
            <div class="col">
              <div class="card h-100">
                <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
                <div class="card-body">
                  <h5 class="card-title"><?= $row["judul"]?></h5>
                  <p class="card-text">
                    <?= $row["isi"]?>
                  </p>
                </div>
                <div class="card-footer">
                  <small class="text-body-secondary">
                    <?= $row["tanggal"]?>
                  </small>
                </div>
              </div>
            </div>
            <?php
          }
          ?> 
        </div>
      </div>
    </section>
    <!-- article end -->

    <!--gallery begin-->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/f1.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="img/f2.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="img/f3.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="img/f4.jpg" class="d-block w-100" alt="..." />
            </div>
            <div class="carousel-item">
              <img src="img/f5.jpg" class="d-block w-100" alt="..." />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!--galerry end-->

    <!-- Schedule Section -->
    <section id="schedule" class="p-5 text-center">
      <div class="container">
        <h1 class="fw-bold display-5 mb-4">Jadwal Kuliah</h1>
        <div class="row justify-content-center text-center g-4">
          <!-- Senin -->
          <div class="col-12 col-md-3">
            <div class="day-card senin">
              <h4 class="fw-bold mb-3">Senin</h4>
              <div class="sub-schedule satu">
                <p>
                  <b>09.30 - 12.00</b><br />Probabilitas dan Statistik<br />Ruang:
                  H.5.11
                </p>
              </div>
              <div class="sub-schedule dua">
                <p>
                  <b>15.30 - 18.00</b><br />Logika Informatika<br />Ruangan :
                  H.3.9
                </p>
              </div>
            </div>
          </div>

          <!-- Selasa -->
          <div class="col-12 col-md-3">
            <div class="day-card selasa">
              <h4 class="fw-bold mb-3">Selasa</h4>
              <div class="sub-schedule satu">
                <p><b>10.20 - 12.00</b><br />Basis Data<br />Ruang: D.2.K</p>
              </div>
              <div class="sub-schedule dua">
                <p>
                  <b>12.30 - 14.10</b><br />Pemrograman Berbasis Web<br />Ruang
                  : D.2.J
                </p>
              </div>
            </div>
          </div>

          <!-- Rabu -->
          <div class="col-12 col-md-3">
            <div class="day-card rabu">
              <h4 class="fw-bold mb-3">Rabu</h4>
              <div class="sub-schedule satu">
                <p>
                  <b>09.30 - 12.00</b><br />Rekayasa Perangkat Lunak<br />Ruang:
                  H.3.10
                </p>
              </div>
              <div class="sub-schedule dua">
                <p><b>12.30 - 15.00</b><br />Kriptografi<br />Ruang: H.5.9</p>
              </div>
            </div>
          </div>

          <!-- Kamis -->
          <div class="col-12 col-md-3">
            <div class="day-card kamis">
              <h4 class="fw-bold mb-3">Kamis</h4>
              <div class="sub-schedule satu">
                <p><b>10.20 - 12.00</b><br />Basis Data<br />Ruang: H.5.6</p>
              </div>
              <div class="sub-schedule dua">
                <p>
                  <b>12.30 - 15.00</b><br />Sistem Operasi<br />Ruang: H.3.10
                </p>
              </div>
            </div>
          </div>
          <!-- Jumat -->
          <div class="col-12 col-md-3">
            <div class="day-card jumat">
              <h4 class="fw-bold mb-3">Jumat</h4>
              <div class="sub-schedule satu">
                <p>
                  <b>13.00 - 15.00</b><br />Penambangan Data<br />Ruang: H.4.3
                </p>
              </div>
            </div>
          </div>
          <!-- Sabtu -->
          <div class="col-12 col-md-3">
            <div class="day-card sabtu">
              <h4 class="fw-bold mb-3">Sabtu</h4>
              <div class="sub-schedule satu">
                <p>Tidak ada Jadwal</p>
              </div>
            </div>
          </div>
          <!-- Minggu -->
          <div class="col-12 col-md-3">
            <div class="day-card minggu">
              <h4 class="fw-bold mb-3">Minggu</h4>
              <div class="sub-schedule satu">
                <p>Tidak ada Jadwal</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Profile Section -->
    <section id="profile" class="py-5">
      <div class="container profile-container">
        <h2 class="text-center fw-bold mb-4">Profil Mahasiswa</h2>
        <div class="profile-content">
          <img src="img/profil.jpg" alt="Foto Profil" class="profile-photo" />
          <div class="profile-text">
            <h4 class="fw-bold">Minhal Wabil Ghoutsa</h4>

            <div class="info-row">
              <strong>NIM</strong><span>: A11.2024.15763</span>
            </div>
            <div class="info-row">
              <strong>Program Studi</strong><span>: Teknik Informatika</span>
            </div>
            <div class="info-row">
              <strong>Email</strong
              ><span
                >:
                <a href="mailto:111202415763@mhs.dinus.ac.id"
                  >111202415763@mhs.dinus.ac.id</a
                ></span
              >
            </div>
            <div class="info-row">
              <strong>Telepon</strong
              ><span>: <a href="tel:+6281227771673">+62 812 2777 1673</a></span>
            </div>
            <div class="info-row">
              <strong>Alamat</strong
              ><span
                >: Desa Pandan, Kec. Pancur, Kab. Rembang, Jawa Tengah
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center p-5">
      <div>
        <a
          href="https://www.instagram.com/abilght_a?igsh=aG1zbHRqNTd1NXJ5"
          class="text-decoration-none text-reset fs-4 me-3"
          ><i class="bi bi-instagram"></i
        ></a>
        <a
          href="https://wa.me/6281227771673"
          class="text-decoration-none text-reset fs-4"
          ><i class="bi bi-whatsapp"></i
        ></a>
      </div>
      <div>Minhal Wabil Ghoutsa &copy; 2025</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <script>
      // Tampilkan waktu real-time
      function tampilWaktu() {
        const waktu = new Date();
        const bulan = waktu.getMonth() + 1;
        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          waktu.getHours().toString().padStart(2, "0") +
          ":" +
          waktu.getMinutes().toString().padStart(2, "0") +
          ":" +
          waktu.getSeconds().toString().padStart(2, "0");
        setTimeout(tampilWaktu, 1000);
      }
      tampilWaktu();

      // Tombol mode
      const darkBtn = document.getElementById("darkBtn");
      const lightBtn = document.getElementById("lightBtn");

      function setActiveButton(isDark) {
        if (isDark) {
          darkBtn.classList.add("active");
          lightBtn.classList.remove("active");
        } else {
          lightBtn.classList.add("active");
          darkBtn.classList.remove("active");
        }
      }

      darkBtn.addEventListener("click", () => {
        document.body.classList.add("dark-mode");
        setActiveButton(true);
      });

      lightBtn.addEventListener("click", () => {
        document.body.classList.remove("dark-mode");
        setActiveButton(false);
      });

      // Default light mode
      setActiveButton(false);

      // Scroll halus ke setiap section
      document.querySelectorAll("a.nav-link").forEach((link) => {
        link.addEventListener("click", function (e) {
          if (this.hash !== "") {
            e.preventDefault();
            document.querySelector(this.hash).scrollIntoView({
              behavior: "smooth",
            });
          }
        });
      });
    </script>
  </body>
</html>
