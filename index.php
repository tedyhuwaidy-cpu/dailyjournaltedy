<?php
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My DAILY JOURNAL</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      html { scroll-behavior: smooth; }
      
      /* Warna Custom Navy */
      .bg-navy { background-color: #001f3f !important; color: white !important; }
      .text-navy { color: #001f3f !important; }
      
      .card img { border-radius: 6px 6px 0 0; }
      .display-4 { font-weight: 700; }
      .rounded-circle { object-fit: cover; border: 5px solid rgba(255,255,255,0.2); }
      
      #hero img { max-width: 320px; }
      .card .card-body { min-height: 110px; }
      
      .schedule-header { font-weight: 700; padding: 0.5rem; border-radius: 0.5rem 0.5rem 0 0; text-align: center; }
      .schedule-card { border-radius: 0.5rem; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border: none; }
      
      /* Transisi halus saat pindah mode */
      body, section, .card, footer { transition: background-color 0.5s, color 0.5s; }

      @media (max-width: 767px) {
        .d-flex.flex-md-row { flex-direction: column !important; text-align: center; }
        .d-flex.flex-md-row img { margin: 0 auto 1rem; }
      }
    </style>
  </head>
  <body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="#">My DAILY JOURNAL</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#article">Article</a></li>
            <li class="nav-item"><a class="nav-link" href="#gallery">Gallery</a></li>
            <li class="nav-item"><a class="nav-link" href="#schedule">Schedule</a></li>
            <li class="nav-item"><a class="nav-link" href="#profile">Profile</a></li>
            <li class="nav-item"><a class="nav-link btn btn-outline-primary ms-lg-2" href="login.php">Login</a></li>
          </ul>
          <div class="ms-3">
            <button id="tombol-Gelap" class="btn btn-dark btn-sm"><i class="bi bi-moon-fill"></i></button>
            <button id="tombol-Terang" class="btn btn-light btn-sm border"><i class="bi bi-sun-fill"></i></button>
          </div>
        </div>
      </div>
    </nav>

    <section id="hero" class="change bg-navy text-center p-5 text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="banner.jpg" class="img-fluid mb-4 mb-sm-0" width="300" alt="Banner" />
          <div>
            <h1 class="fw-bold display-4">Create memories, save memories everyday</h1>
            <h4 class="lead display-6">Mencatat semua kegiatan sehari-hari tanpa terkecuali</h4>
            <h6 class="mt-4">
              <i class="bi bi-calendar3"></i> <span id="tanggal"></span> | 
              <i class="bi bi-clock"></i> <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>

    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql); 
          while($row = $hasil->fetch_assoc()){
          ?>
            <div class="col">
              <div class="card h-100 shadow-sm border-0">
                <img src="img/<?= $row["gambar"]?>" class="card-img-top" alt="..." />
                <div class="card-body text-dark">
                  <h5 class="card-title fw-bold"><?= $row["judul"]?></h5>
                  <p class="card-text text-muted"><?= $row["isi"]?></p>
                </div>
                <div class="card-footer bg-transparent border-0">
                  <small class="text-body-secondary"><?= $row["tanggal"]?></small>
                </div>
              </div>
            </div>
          <?php } ?> 
        </div>
      </div>
    </section>

    <section id="gallery" class="change bg-navy text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide border rounded shadow" data-bs-ride="carousel">
          <div class="carousel-inner">
            <?php
            $query = "SELECT * FROM gallery ORDER BY tanggal DESC";
            $result = mysqli_query($conn, $query);
            $active = "active";
            while ($row = mysqli_fetch_assoc($result)) {
            ?>
              <div class="carousel-item <?= $active; ?> py-5">
                <div class="d-inline-block position-relative">
                  <img src="img/<?= $row['gambar']; ?>" style="height: 400px; max-width: 100%; object-fit: contain;" alt="<?= $row['judul']; ?>">
                  <div class="position-absolute bottom-0 start-50 translate-middle-x mb-3 bg-dark bg-opacity-75 p-2 rounded w-75">
                    <h6 class="text-white mb-0"><?= $row['judul']; ?></h6>
                  </div>
                </div>
              </div>
            <?php $active = ""; } ?>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>
        </div>
      </div>
    </section>

    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah</h1>
        <div class="row row-cols-1 row-cols-md-5 g-3">
          <div class="col">
            <div class="schedule-card"><div class="schedule-header bg-primary text-white">Senin</div><div class="p-3 bg-light text-dark text-start"><b>08:00-08.40</b><br>pemrograman web</div></div>
          </div>
          <div class="col">
            <div class="schedule-card"><div class="schedule-header bg-success text-white">Selasa</div><div class="p-3 bg-light text-dark text-start"><b>10:00-11.30</b><br>Basis Data</div></div>
          </div>
          <div class="col">
            <div class="schedule-card"><div class="schedule-header bg-danger text-white">Rabu</div><div class="p-3 bg-light text-dark text-start"><b>13:00-14.30</b><br>Sistem Operasi</div></div>
          </div>
          <div class="col">
            <div class="schedule-card"><div class="schedule-header bg-warning text-dark">Kamis</div><div class="p-3 bg-light text-dark text-start"><b>08:00-09.30</b><br>Struktur Data</div></div>
          </div>
          <div class="col">
            <div class="schedule-card"><div class="schedule-header bg-info text-dark">Jumat</div><div class="p-3 bg-light text-dark text-start"><b>08:00-10.20</b><br>Logika Informatika</div></div>
          </div>
        </div>
      </div>
    </section>

    <section id="profile" class="change bg-navy p-5">
      <div class="container">
        <h1 class="fw-bold display-4 text-center text-md-start pb-4">Profil Mahasiswa</h1>
        <div class="d-flex flex-column flex-md-row align-items-center">
          <img src="fotoprofil.jpg" class="rounded-circle mb-3 mb-md-0 me-md-5 shadow-lg" width="200" height="200" alt="Foto Profil" />
          <div class="card border-0 bg-transparent text-white text-center text-md-start">
            <div class="card-body p-0">
              <h3 class="fw-bold">TEDY GHULAM GHAZY HUWAIDY</h3>
              <p class="fs-5 mb-1">A11.2024.16087 | Teknik Informatika</p>
              <hr class="w-25 mx-auto mx-md-0">
              <p class="card-text mb-1">
  <i class="bi bi-telephone-fill me-2"></i>
   +62 812 3456 7890
</p>

              <p><i class="bi bi-envelope"></i> ultramanribut@gmail.com<br>
                 <i class="bi bi-geo-alt"></i> Jl. Piranha No. 01, Semarang</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer id="mainFooter" class="text-center p-5 bg-body-tertiary">
      <div>
        <a href="#" class="bi bi-instagram h2 p-2 text-navy change-ikon"></a>
        <a href="#" class="bi bi-twitter-x h2 p-2 text-navy change-ikon"></a>
        <a href="#" class="bi bi-whatsapp h2 p-2 text-navy change-ikon"></a>
      </div>
      <div class="mt-3 change-ikon text-navy fw-bold">A11.2024.16087 &copy; 2025</div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      function tampilwaktu() {
        var waktu = new Date();
        document.getElementById("tanggal").innerHTML = waktu.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        document.getElementById("jam").innerHTML = waktu.toLocaleTimeString('id-ID');
      }
      setInterval(tampilwaktu, 1000);
      tampilwaktu();

      const tombolGelap = document.getElementById("tombol-Gelap");
      const tombolTerang = document.getElementById("tombol-Terang");
      const sections = document.getElementsByClassName("change");
      const icons = document.getElementsByClassName("change-ikon");
      const footer = document.getElementById("mainFooter");

      tombolTerang.disabled = true;

      tombolGelap.onclick = function () {
        document.body.className = "bg-dark text-white";
        tombolGelap.disabled = true;
        tombolTerang.disabled = false;
        footer.className = "text-center p-5 bg-black";

        for (let s of sections) {
          s.classList.remove("bg-navy");
          s.style.backgroundColor = "#212529"; // Abu-abu gelap
          s.style.color = "white";
        }
        for (let i of icons) {
          i.classList.remove("text-navy");
          i.classList.add("text-white");
        }
      };

      tombolTerang.onclick = function () {
        document.body.className = "bg-white text-dark";
        tombolTerang.disabled = true;
        tombolGelap.disabled = false;
        footer.className = "text-center p-5 bg-body-tertiary";

        for (let s of sections) {
          s.style.backgroundColor = ""; // Kembali ke CSS
          s.classList.add("bg-navy");
        }
        for (let i of icons) {
          i.classList.remove("text-white");
          i.classList.add("text-navy");
        }
      };
    </script>
  </body>
</html>