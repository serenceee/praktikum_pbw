<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Anisa's Daily Journal</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <style>
      .navbar .nav-link {
        border-radius: 8px;
        transition:
          color 0.2s ease,
          background-color 0.2s ease;
      }

      .navbar .nav-link:hover {
        color: #0d6efd;
        background-color: #e7f1ff;
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="#hero"
                >Home</a
              >
            </li>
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
          <div class="d-flex gap-2 mt-2 mt-lg-0">
            <button id="lightTheme" class="btn btn-light btn-sm">
              <i class="bi bi-sun-fill"></i> Light
            </button>

            <button id="darkTheme" class="btn btn-dark btn-sm">
              <i class="bi bi-moon-fill"></i> Dark
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-primary-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/foto-atas.png" class="img-fluid" width="300" />
          <div>
            <h1 class="fw-bold display-4">This is Anisa's UTS</h1>
            <h4 class="lead display-6">
              Anisa cinta pemrograman berbasis web banyak banyak<3
            </h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
      <section id="article" class="text-center p-5">
        <div class="container">
          <h1 class="fw-bold display-4 pb-3">Article</h1>
          <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql);

            while ($row = $hasil->fetch_assoc()) {
            ?>
              <!-- col begin -->
              <div class="col">
                <div class="card h-100">
                  <img src="img/<?= $row['gambar'] ?>" class="card-img-top" alt="..." />
                  <div class="card-body">
                    <h5 class="card-title"><?= $row['judul'] ?></h5>
                    <p class="card-text">
                      <?= $row['isi'] ?>
                    </p>
                  </div>
                  <div class="card-footer">
                    <small class="text-body-secondary">
                      <?= $row['tanggal'] ?>
                    </small>
                  </div>
                </div>
              </div>
              <!-- col end -->
            <?php
            }
            ?>
          </div>
        </div>
      </section>
      <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-primary-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img src="img/bunny1.jpeg" class="d-block w-100" alt="bunny" />
            </div>
            <div class="carousel-item">
              <img src="img/bunny2.jpeg" class="d-block w-100" alt="bunny" />
            </div>
            <div class="carousel-item">
              <img src="img/bunny3.jpeg" class="d-block w-100" alt="bunny" />
            </div>
            <div class="carousel-item">
              <img src="img/bunny4.jpeg" class="d-block w-100" alt="bunny" />
            </div>
            <div class="carousel-item">
              <img src="img/bunny3.jpeg" class="d-block w-100" alt="bunny" />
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
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="py-5">
      <div class="container">
        <h1 class="text-center fw-bold display-4 pb-3">Schedule</h1>

        <div
          class="row row-cols-1 row-cols-md-4 g-4 px-3 px-md-0 justify-content-center"
        >
          <!-- Senin -->
          <div class="col">
            <div class="card h-100 border-0 rounded-4 shadow-sm kartu-jadwal">
              <div
                class="card-header bg-primary-subtle text-primary-emphasis border-0 rounded-top-4 p-3"
              >
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="mb-0 fw-bold">Senin</h5>
                  <span class="badge text-bg-primary rounded-pill"
                    >3 Kelas</span
                  >
                </div>
              </div>

              <div class="card-body p-3">
                <div class="mb-3">
                  <span
                    class="badge rounded-pill bg-primary-subtle text-primary-emphasis mb-2"
                  >
                    07.00
                  </span>
                  <h6 class="fw-bold mb-1">Logika Informatika</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.3.8
                  </small>
                </div>

                <hr class="text-secondary opacity-25" />

                <div class="mb-3">
                  <span
                    class="badge rounded-pill bg-primary-subtle text-primary-emphasis mb-2"
                  >
                    09.30
                  </span>
                  <h6 class="fw-bold mb-1">Probabilitas dan Statistika</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.4.1
                  </small>
                </div>

                <hr class="text-secondary opacity-25" />

                <div>
                  <span
                    class="badge rounded-pill bg-primary-subtle text-primary-emphasis mb-2"
                  >
                    16.20
                  </span>
                  <h6 class="fw-bold mb-1">Basis Data</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.4.9
                  </small>
                </div>
              </div>

              <div class="card-footer bg-transparent border-0 px-3 pb-3">
                <small class="text-secondary">Senin S nya SYIBUK</small>
              </div>
            </div>
          </div>

          <!-- Selasa -->
          <div class="col">
            <div class="card h-100 border-0 rounded-4 shadow-sm kartu-jadwal">
              <div
                class="card-header bg-info-subtle text-info-emphasis border-0 rounded-top-4 p-3"
              >
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="mb-0 fw-bold">Selasa</h5>
                  <span class="badge text-bg-info rounded-pill">1 Kelas</span>
                </div>
              </div>

              <div class="card-body p-3">
                <div>
                  <span
                    class="badge rounded-pill bg-info-subtle text-info-emphasis mb-2"
                  >
                    14.10
                  </span>
                  <h6 class="fw-bold mb-1">Pemrograman Berbasis Web</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.7.1
                  </small>
                </div>
              </div>

              <div class="card-footer bg-transparent border-0 px-3 pb-3">
                <small class="text-secondary">i love PBW<3</small>
              </div>
            </div>
          </div>

          <!-- Rabu -->
          <div class="col">
            <div class="card h-100 border-0 rounded-4 shadow-sm kartu-jadwal">
              <div
                class="card-header bg-success-subtle text-success-emphasis border-0 rounded-top-4 p-3"
              >
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="mb-0 fw-bold">Rabu</h5>
                  <span class="badge text-bg-success rounded-pill"
                    >1 Kelas</span
                  >
                </div>
              </div>

              <div class="card-body p-3">
                <div>
                  <span
                    class="badge rounded-pill bg-success-subtle text-success-emphasis mb-2"
                  >
                    12.30
                  </span>
                  <h6 class="fw-bold mb-1">Kriptografi</h6>
                  <small class="text-secondary">
                    <i class="bi bi-globe me-1"></i> Kulino
                  </small>
                </div>
              </div>

              <div class="card-footer bg-transparent border-0 px-3 pb-3">
                <small class="text-secondary">Asik libur~</small>
              </div>
            </div>
          </div>

          <!-- Kamis -->
          <div class="col">
            <div class="card h-100 border-0 rounded-4 shadow-sm kartu-jadwal">
              <div
                class="card-header bg-warning-subtle text-warning-emphasis border-0 rounded-top-4 p-3"
              >
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="mb-0 fw-bold">Kamis</h5>
                  <span class="badge text-bg-warning rounded-pill"
                    >3 Kelas</span
                  >
                </div>
              </div>

              <div class="card-body p-3">
                <div class="mb-3">
                  <span
                    class="badge rounded-pill bg-warning-subtle text-warning-emphasis mb-2"
                  >
                    08.40
                  </span>
                  <h6 class="fw-bold mb-1">Basis Data</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.7.1
                  </small>
                </div>

                <hr class="text-secondary opacity-25" />

                <div>
                  <span
                    class="badge rounded-pill bg-warning-subtle text-warning-emphasis mb-2"
                  >
                    12.30
                  </span>
                  <h6 class="fw-bold mb-1">Sistem Operasi</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.3.2
                  </small>
                </div>

                <hr class="text-secondary opacity-25" />

                <div>
                  <span
                    class="badge rounded-pill bg-warning-subtle text-warning-emphasis mb-2"
                  >
                    14.00
                  </span>
                  <h6 class="fw-bold mb-1">Rekayasa Perangkat Lunak</h6>
                  <small class="text-secondary">
                    <i class="bi bi-globe me-1"></i> Kulino
                  </small>
                </div>
              </div>

              <div class="card-footer bg-transparent border-0 px-3 pb-3">
                <small class="text-secondary">SYIBUK PT 2</small>
              </div>
            </div>
          </div>

          <!-- Jumat -->
          <div class="col">
            <div class="card h-100 border-0 rounded-4 shadow-sm kartu-jadwal">
              <div
                class="card-header bg-primary-subtle text-primary-emphasis border-0 rounded-top-4 p-3"
              >
                <div class="d-flex align-items-center justify-content-between">
                  <h5 class="mb-0 fw-bold">Jumat</h5>
                  <span class="badge text-bg-primary rounded-pill"
                    >1 Kelas</span
                  >
                </div>
              </div>

              <div class="card-body p-3">
                <div>
                  <span
                    class="badge rounded-pill bg-primary-subtle text-primary-emphasis mb-2"
                  >
                    12.30
                  </span>
                  <h6 class="fw-bold mb-1">Penambangan Data</h6>
                  <small class="text-secondary">
                    <i class="bi bi-geo-alt"></i> H.5.8
                  </small>
                </div>
              </div>

              <div class="card-footer bg-transparent border-0 px-3 pb-3">
                <small class="text-secondary">otw weekend</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="py-5 bg-primary-subtle">
      <div class="container">
        <h2 class="text-center fw-bold display-4 pb-4">Profile</h2>

        <div class="row justify-content-center align-items-center g-4">
          <!-- Foto di sebelah kiri -->
          <div class="col-12 col-md-4 text-center">
            <img
              src="img/fotoprofil.jpg"
              alt="Foto Profil"
              class="rounded-circle img-thumbnail border border-3 border-primary shadow-sm"
              style="width: 190px; height: 190px; object-fit: cover"
            />

            <h4 class="fw-bold mt-3">Saskia Nur Anisa</h4>
            <p class="text-primary">Informatics Student</p>
          </div>

          <!-- Card dan Table data diri -->
          <div class="col-12 col-md-7">
            <div class="card border-0 shadow rounded-4 overflow-hidden">
              <div class="card-header bg-primary text-white text-center py-3">
                <h5 class="fw-bold mb-0">Personal Data</h5>
                <small>My identity and information</small>
              </div>

              <div class="card-body p-3">
                <div class="table-responsive">
                  <table
                    class="table table-striped text-center align-middle mb-0"
                  >
                    <tbody>
                      <tr>
                        <th>Nama</th>
                        <td>Saskia Nur Anisa</td>
                      </tr>
                      <tr>
                        <th>NIM</th>
                        <td>A11.2025.16225</td>
                      </tr>
                      <tr>
                        <th>Program Studi</th>
                        <td>Teknik Informatika</td>
                      </tr>
                      <tr>
                        <th>Email</th>
                        <td>saskianur1anisa@gmail.com</td>
                      </tr>
                      <tr>
                        <th>Telepon</th>
                        <td>082351233445</td>
                      </tr>
                      <tr>
                        <th>Alamat</th>
                        <td>Jl. Ahmidi</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/gorgence/"
          ><i class="bi bi-instagram h2 p-2 text-dark footer-icon"></i
        ></a>
        <a href="https://www.tiktok.com/@chulooopapi"
          ><i class="bi bi-tiktok h2 p-2 text-dark footer-icon"></i
        ></a>
        <a href="https://wa.me/6282351233445"
          ><i class="bi bi-whatsapp h2 p-2 text-dark footer-icon"></i
        ></a>
      </div>
      <div>Saskia Nur Anisa &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top begin -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <!-- Tombol Back to Top end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <script type="text/javascript">
      function tampilanWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = [
          "1",
          "2",
          "3",
          "4",
          "5",
          "6",
          "7",
          "8",
          "9",
          "10",
          "11",
          "12",
        ];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      setInterval(tampilanWaktu, 1000);
    </script>

    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    </script>

    <script type="text/javascript">
      const darkTheme = document.getElementById("darkTheme");
      const lightTheme = document.getElementById("lightTheme");
      const cards = document.getElementsByClassName("card");
      const footerIcons = document.getElementsByClassName("footer-icon");

      darkTheme.onclick = function () {
        document.body.setAttribute("data-bs-theme", "dark");

        for (let i = 0; i < cards.length; i++) {
          cards[i].classList.add("bg-body-tertiary");
        }

        for (let i = 0; i < footerIcons.length; i++) {
          footerIcons[i].classList.remove("text-dark");
          footerIcons[i].classList.add("text-light");
        }
      };

      lightTheme.onclick = function () {
        document.body.setAttribute("data-bs-theme", "light");

        for (let i = 0; i < cards.length; i++) {
          cards[i].classList.remove("bg-body-tertiary");
        }

        for (let i = 0; i < footerIcons.length; i++) {
          footerIcons[i].classList.remove("text-light");
          footerIcons[i].classList.add("text-dark");
        }
      };
    </script>
  </body>
</html>
