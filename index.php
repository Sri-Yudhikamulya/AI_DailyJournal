<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Journal</title>
    <link rel="icon" href="img/logo.png"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />

    <style>
      #schedule .card-body {
        color: #212529;
      }
      .form-switch .form-check-input {
        cursor: pointer;
        margin-left: 0;
      }
    </style>
</head>
<body>
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">My Journal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="#">Link</a>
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
            <li class="nav-item d-flex align-items-center ms-lg-2">
              <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                <label class="form-check-label" for="themeSwitch" id="themeIcon"><i class="bi bi-brightness-high"></i></label>
                <input class="form-check-input" type="checkbox" role="switch" id="themeSwitch" aria-label="Mode gelap">
              </div>
            </li>
          </ul>
          
        </div>
      </div>
    </nav>  
        <!-- nav end -->
        <!-- hero begin -->
        <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
          <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
              <img src="img/banner.jpg" class="img-fluid" width="300">
              <div>
                <h1 class="fw-bold display-4">
                  Create My New Memories
                </h1>
                <h4 class="lead display-6">
                  Abadikan memori baru setiap saat pada jurnalmu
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
            <h1 class="fw-bold display-4 pb-3">article</h1>
            <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
              <?php
              $sql = "SELECT * FROM article ORDER BY tanggal DESC";
              $hasil = $conn->query($sql); 

              while($row = $hasil->fetch_assoc()){ 
              ?>
              <!-- col begin -->
              <div class="col">
                <div class="card h-100">
                  <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="...">
                  <div class="card-body">
                    <h5 class="card-title"><?= $row['judul']?></h5>
                    <p class="card-text"><?= $row['isi']?></p>
                  </div>
                  <div class="card-footer">
                    <small class="text-body-secondary"><?= $row['tanggal']?></small>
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
        <section id="gallery" class="text-center p-5 bg-warning-subtle">
          <div class="container">
            <h1 class="fw-bold display-4 pb-3">gallery</h1>
            <div id="carouselExample" class="carousel slide">
              
              <div class="carousel-inner">
                  <div class="carousel-item active">
                    <img src="img/Peace.gif" class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="img/Warmth.gif" class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="img/Sanctuary.gif" class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="img/Surrender.gif" class="d-block w-100" alt="...">
                  </div>
                  <div class="carousel-item">
                    <img src="img/Train.gif" class="d-block w-100" alt="...">
                  </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next</span>
                </button>
              </div>

          </div>
        </section>
        <!-- gallery end --> 
        <!-- Schedule begin -->
        <section id="schedule" class="text-center p-5">
          <div class="container">
            <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah</h1>
            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
            
              <div class="col"><!--itu mx-auto biar center pas mobile-->
                <div class="card mx-auto" style="width: 16rem; height: 34rem;">
                  <div class="card-body" style="background-color: #a6bbc9 !important;">
                    <img src="img/Blue Dusk.gif" class="card-img" alt="...">
                    <h4 class="mt-2 mb-0">Senin</h4>
                    <br>
                    <h5>Logika Informatika</h5>                  
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">09:30 - 12:00</p></li>    
                      <li><p class="card-text mb-0">Ruang H.3.1</p></li>              
                    </ul>
                    <br>
                    <h5>Basis Data Teori</h5>
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">14:10 - 15:50</p></li>    
                      <li><p class="card-text mb-0">Ruang H.5.6</p></li>              
                    </ul>
                  </div>
                </div>
              </div>

              <div class="col">
                <div class="card mx-auto" style="width: 16rem; height: 34rem;">
                  <div class="card-body" style="background-color: #d7c9f1 !important;">
                    <img src="img/Dusty Lilac.gif" class="card-img" alt="...">
                    <h4 class="mt-2 mb-0">Selasa</h4>
                    <br>
                    <h5>Sistem Operasi</h5>                  
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">07:00 - 09:30</p></li>    
                      <li><p class="card-text mb-0">Ruang H.3.1</p></li>              
                    </ul>
                    <br>
                    <h5>RPL</h5>
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">12:30 - 15:00</p></li>    
                      <li><p class="card-text mb-0">Ruang H.3.10</p></li>              
                    </ul>
                  </div>
                </div>
              </div>

              <div class="col">
                <div class="card mx-auto" style="width: 16rem; height: 34rem;">
                  <div class="card-body" style="background-color: #a4bead !important;">
                    <img src="img/Botanist's Window.gif" class="card-img" alt="...">
                    <h4 class="mt-2 mb-0">Rabu</h4>
                    <br>
                    <h5>Kriptografi</h5>                  
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">09:30 - 12:00</p></li>    
                      <li><p class="card-text mb-0">Kulino</p></li>              
                    </ul>
                    <br>
                    <h5>Pemrograman Web</h5>
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">12:30 - 14:10</p></li>    
                      <li><p class="card-text mb-0">Ruang H.7.1</p></li>              
                    </ul>
                    <br>
                    <h5>Basis Data Praktik</h5>
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">16:20 - 18:00</p></li>    
                      <li><p class="card-text mb-0">Ruang D.3.M</p></li>              
                    </ul>
                  </div>
                </div>
              </div>

              <div class="col">
                <div class="card mx-auto" style="width: 16rem; height: 34rem;">
                  <div class="card-body" style="background-color: #f5d1b2 !important;">
                    <img src="img/Summer Haze.gif" class="card-img" alt="...">
                    <h4 class="mt-2 mb-0">Jumat</h4>
                    <br>
                    <h5>Probstat</h5>                  
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">09:30 - 12:00</p></li>    
                      <li><p class="card-text mb-0">Ruang H.3.2</p></li>              
                    </ul>
                    <br>
                    <h5>Penambangan Data</h5>
                    <ul class="list-unstyled ps-0 mb-0">
                      <li><p class="card-text mb-0">12:30-15:00</p></li>    
                      <li><p class="card-text mb-0">Kulino</p></li>              
                    </ul>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </section>
        <!-- Schedule end -->
        <!-- Profile begin -->
        <section id="profile" class="text-center p-5 bg-primary-subtle">
          <div class="container">
            <h1 class="fw-bold display-4 pb-4">Profil Kelompok</h1>
            <ul class="list-unstyled d-inline-block text-start fs-5 mb-0">
              <li class="d-flex align-items-center gap-3 mb-3">
                <a href="https://github.com/JayWillSurvive" target="_blank" rel="noopener" aria-label="GitHub Muhammad Jaffar Assegaf" class="text-body fs-3 text-center flex-shrink-0" style="width: 36px;"><img src="https://github.com/JayWillSurvive.png" alt="" width="34" height="34" class="rounded d-block mx-auto"></a>
                <div>
                  <div class="fw-bold">Muhammad Jaffar Assegaf</div>
                  <div>A11.2025.16279</div>
                </div>
              </li>
              <li class="d-flex align-items-center gap-3 mb-3">
                <a href="https://github.com/Sri-Yudhikamulya" target="_blank" rel="noopener" aria-label="GitHub Sri Yudhikamulya" class="text-body fs-3 text-center flex-shrink-0" style="width: 36px;"><img src="https://github.com/Sri-Yudhikamulya.png" alt="" width="34" height="34" class="rounded d-block mx-auto"></a>
                <div>
                  <div class="fw-bold">Sri Yudhikamulya</div>
                  <div>A11.2025.16368</div>
                </div>
              </li>
              <li class="d-flex align-items-center gap-3 mb-3">
                <a href="https://github.com/Syraaa315" target="_blank" rel="noopener" aria-label="GitHub Chintari Sayra Ardhana" class="text-body fs-3 text-center flex-shrink-0" style="width: 36px;"><img src="https://github.com/Syraaa315.png" alt="" width="34" height="34" class="rounded d-block mx-auto"></a>
                <div>
                  <div class="fw-bold">Chintari Sayra Ardhana</div>
                  <div>A11.2025.16278</div>
                </div>
              </li>
              <li class="d-flex align-items-center gap-3 mb-3">
                <a href="https://github.com/muffaariell20" target="_blank" rel="noopener" aria-label="GitHub Aril Muffatikhatus Sakdiyah" class="text-body fs-3 text-center flex-shrink-0" style="width: 36px;"><img src="https://github.com/muffaariell20.png" alt="" width="34" height="34" class="rounded d-block mx-auto"></a>
                <div>
                  <div class="fw-bold">Aril Muffatikhatus Sakdiyah</div>
                  <div>A11.2025.16277</div>
                </div>
              </li>
            </ul>
          </div>
        </section>
        <!-- Profile end -->
        <!-- footer begin -->
        <footer class="text-center p-5 bg-primary-subtle">
        <div>
          <a href="https://github.com/Sri-Yudhikamulya/AI_DailyJournal" target="_blank" rel="noopener" aria-label="GitHub"><i class="bi bi-github h2 p-2 text-dark"></i></a>
        </div> 

        </footer>
    <!-- footer end -->
    <!-- Tombol Back to Top -->
     <button id="BackToTop" class="btn btn-danger square-circle position-fixed bottom-0 end-0 m-3 d-none">
       <i class="bi bi-arrow-up"></i>
     </button>

    <script type="text/javascript">
      function tampilWaktu(){
      const waktu = new Date();

      const tanggal = waktu.getDate();
      const bulan = waktu.getMonth();
      const tahun = waktu.getFullYear();
      const jam = waktu.getHours();
      const menit = waktu.getMinutes();
      const detik = waktu.getSeconds();

      const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

      const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
      const jam_full = jam + ":" + menit + ":" + detik;

      document.getElementById("tanggal").innerHTML = tanggal_full;
      document.getElementById("jam").innerHTML = jam_full;
      }
      setInterval(tampilWaktu, 1000);
    </script>
    
    <script type="text/javascript">
      const BackToTop = document.getElementById("BackToTop");

      window.addEventListener("scroll", function(){
        if(window.scrollY > 300){
          BackToTop.classList.remove("d-none");
          BackToTop.classList.add("d-block");
        }else{
          BackToTop.classList.remove("d-block");
          BackToTop.classList.add("d-none");
        }
      });

      BackToTop.addEventListener("click", function() {
        window.scrollTo({
          top: 0,
          behavior: "smooth"
        });
      });
    </script>

    <script type="text/javascript">
      const root = document.documentElement;
      const themeSwitch = document.getElementById("themeSwitch");
      const themeIcon = document.getElementById("themeIcon");

      function setTheme(theme) {
        root.setAttribute("data-bs-theme", theme);
        localStorage.setItem("theme", theme);
        themeSwitch.checked = theme === "dark";
        themeIcon.innerHTML = theme === "dark" ? '<i class="bi bi-moon-stars-fill"></i>' : '<i class="bi bi-brightness-high"></i>';
      }

      setTheme(localStorage.getItem("theme") || "light");

      themeSwitch.addEventListener("change", () => {
        setTheme(themeSwitch.checked ? "dark" : "light");
      });
    </script>
</body>
</html>