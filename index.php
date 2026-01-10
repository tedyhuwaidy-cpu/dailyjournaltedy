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
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      html {
        scroll-behavior: smooth;
      }
      /* sedikit styling lokal agar hasil mirip contoh */
      .card img {
        border-radius: 6px 6px 0 0;
      }
      .display-4 {
        font-weight: 700;
      }
      .rounded-circle {
        object-fit: cover;
      }
      /* spacing for hero image when small screens */
      #hero img {
        max-width: 320px;
      }
      /* ensure cards have consistent min-height */
      .card .card-body {
        min-height: 110px;
      }
      /* schedule card header style */
      .schedule-header {
        font-weight: 700;
        padding: 0.5rem;
        border-radius: 0.5rem 0.5rem 0 0;
        text-align: center;
      }
      .schedule-card {
        border-radius: 0.5rem;
        overflow: hidden;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
      }
      @media (max-width: 767px) {
        .d-flex.flex-md-row {
          flex-direction: column !important;
          text-align: center;
        }
        .d-flex.flex-md-row img {
          margin: 0 auto 1rem;
        }
      }
    </style>
  </head>
  <body class="bg-white text-dark">
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My DAILY JOURNAL</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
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

          <button id="tombol-Gelap" class="btn btn-warning ms-2">
            <i class="bi bi-moon-fill"></i>
          </button>
          <button id="tombol-Terang" class="btn btn-secondary ms-2">
            <i class="bi bi-sun-fill"></i>
          </button>
        </div>
      </div>
    </nav>

    <section
      id="hero"
      class="change text-center p-5 *bg-info-subtle* text-sm-start"
    >
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img
            src="banner.jpg"
            class="img-fluid"
            width="300"
            alt="Banner"
          />
          <div>
            <h1 class="fw-bold display-4">Create memories,save memories everyday</h1>
            <h4 class="lead display-6"mencatat semua kegiatan sehari hari tanpa terkecuali</h4>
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

    <section id="gallery" class="change text-center p-5 *bg-info-subtle*">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-start">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img
                src="lapangan.jpeg"
                class="d-block w-100"
                style="height: 400px; object-fit: contain"
                alt="lapangan"
              />
            </div>
            <div class="carousel-item">
              <img
                src="belajar kelompok.jpg"
                class="d-block w-100"
                style="height: 400px; object-fit: contain"
                alt="belajar kelompok"
              />
            </div>
            <div class="carousel-item">
              <img
                src="belajar.jpg"
                class="d-block w-100"
                style="height: 400px; object-fit: contain"
                alt="Ruang Kelas"
              />
            </div>
            <div class="carousel-item">
              <img
                src="memancing.jpeg"
                class="d-block w-100"
                style="height: 500px; object-fit: contain"
                alt="mancing"
              />
            </div>
            <div class="carousel-item">
              <img
                src="belajar malam.jpg"
                class="d-block w-100"
                style="height: 400px; object-fit: contain"
                alt="tugas"
              />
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

    <section id="schedule" class="change text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3 text-start">
          Jadwal Kuliah & Kegiatan Mahasiswa
        </h1>

        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
          <div class="col">
            <div class="schedule-card">
              <div class="schedule-header bg-primary text-white">Senin</div>
              <div class="p-3 bg-white text-start">
                <div class="fw-bold">08:00 - 08:40</div>
                <div>Pemrograman Web</div>
                <div class="text-muted">Ruang H.8.4</div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="schedule-card">
              <div class="schedule-header bg-success text-white">Selasa</div>
              <div class="p-3 bg-white text-start">
                <div class="fw-bold">10:00 - 11:40</div>
                <div>Basis Data</div>
                <div class="text-muted">Ruang H.2.3</div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="schedule-card">
              <div class="schedule-header bg-danger text-white">Rabu</div>
              <div class="p-3 bg-white text-start">
                <div class="fw-bold">15:00 - 14:40</div>
                <div>Sistem Operasi</div>
                <div class="text-muted">Ruang H.4.2</div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="schedule-card">
              <div class="schedule-header bg-warning text-dark">Kamis</div>
              <div class="p-3 bg-white text-start">
                <div class="fw-bold">08:00 - 08:40</div>
                <div>Struktur Data</div>
                <div class="text-muted">Ruang H.3.2</div>
              </div>
            </div>
          </div>

          <div class="col">
            <div class="schedule-card">
              <div class="schedule-header bg-info text-dark">Jumat</div>
              <div class="p-3 bg-white text-start">
                <div class="fw-bold">08:00 - 10:40</div>
                <div>Logika informatika</div>
                <div class="text-muted">Ruang H.3.5</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="profile" class="change p-5 *bg-info-subtle*">
      <div class="container">
        <h1 class="fw-bold display-4 text-start pb-3">Profil Mahasiswa</h1>

        <div
          class="d-flex flex-column flex-md-row align-items-center justify-content-start"
        >
          <img
            src="fotoprofil.jpg"
            class="rounded-circle mb-3 mb-md-0 me-md-4"
            width="180"
            height="180"
            alt="Foto Profil"
          />

          <div
            class="card change-a text-center text-md-start"
            style="max-width: 700px"
          >
            <div class="card-body">
              <h5 class="card-title fw-bold">TEDY GHULAM GHAZY HUWAIDY</h5>
              <p class="card-text mb-1"><strong>NIM:</strong> A11.2024.16087</p>
              <p class="card-text mb-1">
                <strong>Program Studi:</strong> Teknik Informatika
              </p>
              <p class="card-text mb-1">
                <strong>Email:</strong> ultramanribut@gmail.com
              </p>
              <p class="card-text mb-1">
                <strong>Telepon:</strong> +62 812 3456 7890
              </p>
              <p class="card-text">
                <strong>Alamat:</strong> Jl. piranha No. 01, Semarang
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <footer
      id="mainFooter"
      class="change-ikon text-center p-5 bg-body-tertiary"
    >
      <div>
        <a
          href="https://www.instagram.com/udinusofficial"
          class="bi bi-instagram h2 p-2"
        ></a>
        <a
          href="https://x.com/udinusofficial"
          class="bi bi-twitter-x h2 p-2"
        ></a>
        <a href="https://wa.me/+62812685577" class="bi bi-whatsapp h2 p-2"></a>
      </div>
      <div class="change-ikon mt-3">A11.2024.16087 &copy; 2025</div>
    </footer>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script>
      // Jam & Tanggal
      function tampilwaktu() {
        var waktu = new Date();
        var bulan = waktu.getMonth() + 1;
        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          " " +
          String(waktu.getHours()).padStart(2, "0") +
          ":" +
          String(waktu.getMinutes()).padStart(2, "0") +
          ":" +
          String(waktu.getSeconds()).padStart(2, "0");
      }
      setInterval(tampilwaktu, 1000);
      tampilwaktu();

      // Mode Gelap / Terang
      const tombolGelap = document.getElementById("tombol-Gelap");
      const tombolTerang = document.getElementById("tombol-Terang");
      const collection = document.getElementsByClassName("change");
      const textCollection = document.getElementsByClassName("change-ikon");
      const footer = document.getElementById("mainFooter");

      // Start: tombol terang nonaktif (karena default terang aktif)
      tombolTerang.disabled = true;

      tombolGelap.onclick = function () {
        // body
        document.body.classList.remove("bg-white", "text-dark");
        document.body.classList.add("bg-dark", "text-white");

        // tombol
        tombolGelap.classList.remove("btn-warning");
        tombolGelap.classList.add("btn-secondary");
        tombolGelap.disabled = true;

        tombolTerang.classList.remove("btn-secondary");
        tombolTerang.classList.add("btn-warning");
        tombolTerang.disabled = false;

        // footer
        if (footer) {
          footer.classList.remove("bg-body-tertiary");
          footer.classList.add("bg-dark");
        }

        // sections/cards
        for (let i = 0; i < collection.length; i++) {
          collection[i].classList.remove(
            "bg-danger-subtle",
            "bg-white",
            "text-dark",
            "text-black"
          );
         
          collection[i].classList.remove("bg-info-subtle"); 
          collection[i].classList.add("bg-secondary", "text-white");
        }

        // footer text/icons
        for (let i = 0; i < textCollection.length; i++) {
          textCollection[i].classList.remove("text-dark", "text-black");
          textCollection[i].classList.add("text-white");
        }
      };

      tombolTerang.onclick = function () {
        document.body.classList.remove("bg-dark", "text-white");
        document.body.classList.add("bg-white", "text-dark");

        tombolTerang.classList.remove("btn-warning");
        tombolTerang.classList.add("btn-secondary");
        tombolTerang.disabled = true;

        tombolGelap.classList.remove("btn-secondary");
        tombolGelap.classList.add("btn-warning");
        tombolGelap.disabled = false;

        if (footer) {
          footer.classList.remove("bg-dark");
          footer.classList.add("bg-body-tertiary");
        }

        for (let i = 0; i < collection.length; i++) {
          collection[i].classList.remove("bg-secondary", "text-white");
          
          
          
          if (collection[i].id === "hero" || collection[i].id === "gallery" || collection[i].id === "profile") {
             
            collection[i].classList.add("bg-info-subtle");
          } else {
            collection[i].classList.add("bg-white");
          }
          collection[i].classList.add("text-dark");
        }

        for (let i = 0; i < textCollection.length; i++) {
          textCollection[i].classList.remove("text-white");
          textCollection[i].classList.add("text-dark");
        }
      };
    </script>
  </body>
</html>