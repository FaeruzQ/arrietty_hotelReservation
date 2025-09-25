<?php
ob_start();
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>arriety.co Hotel</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kotta+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>

<body>
    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>

    <div class="bg_color"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand text-warning" href="HomeScreen.php"><h2>arrietty.co hotel</h2></a>
      
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" aria-current="page" href="HomeScreen.php" style="color: #57401c">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about-section" style="color: #57401c">About</a>
            </li>

            <!-- Rooms -->
            <li class="nav-item">
              <a class="nav-link" href="#section-room" style="color: #6B4D38;"> Rooms </a>
            </li>
            
            <li class="nav-item">
              <a class="nav-link" href="contact.php" style="color: #57401c;">Contact</a>
            </li>
            
            <button type="button" class="book-btn" onclick="window.location.href='book.php'">Book</button>
          </ul>
        </div>
      </div>
    </nav>

    <!--background slide-->
    <div id="carouselExampleRide" class="carousel slide" data-bs-ride="true">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="Img/Luxury Room.png" class="d-block w-100 h-100" alt="..."> 
        </div>
        <div class="carousel-item">
          <img src="Img/Compact Size.png" class="d-block w-100 h-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="Img/modern.png" class="d-block w-100 h-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="Img/Family.png" class="d-block w-100 h-100" alt="...">
        </div>
        <div class="carousel-item">
          <img src="Img/minimal design.png" class="d-block w-100 h-100" alt="...">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <div class="rooms" id="section-room">
      <h2>Arrietty's<br> <span> Rooms & Suites</span></h2>
      <p style="text-align: center;">
        Selamat datang di situs pemesanan arrietty.co hotel!<br>
        Jelajahi pilihan kami dan mulai rencanakan petualangan menginap Anda di sini!
      </p><br>
    </div>

    <div class="container">
      <main class="grid">
          <article>
              <div class="img-container">
                  <img src="Img/Luxury Room.png" alt="Luxury Room">
                  <a href="luxuryrooms.php">
                    <div class="view-details">View Details</div>
                    </a>
              </div>
              <div class="room">
                  <h5>Luxury Room</h5>
                  <p>Kamar mewah dengan fasilitas dan kenyamanan tinggi.</p>
              </div>
          </article>
          <article>
              <div class="img-container">
                  <img src="Img/modern.png" alt="Modern">
                  <a href="modernrooms.php">
                    <div class="view-details">View Details</div>
                  </a>
              </div>
              <div class="room">
                  <h5>Modern</h5>
                  <p>Kamar dengan desain dan dilengkapi dengan fitur teknologi terbaru.</p>
              </div>
          </article>
          <article>
              <div class="img-container">
                  <img src="Img/Compact Size.png" alt="Compact Size">
                  <a href="compactsize.php">
                  <div class="view-details">View Details</div>
                  </a>
              </div>
              <div class="room">
                  <h5>Compact Size</h5>
                  <p>Kamar dengan ukuran yang lebih kecil tapi tetap nyaman.</p>
              </div>
          </article>
          <article>
              <div class="img-container">
                  <img src="Img/Family.png" alt="Family">
                  <a href="familyrooms.php">
                  <div class="view-details">View Details</div>
                  </a>
              </div>
              <div class="room">
                  <h5>Family</h5>
                  <p>Kamar yang cocok untuk keluarga dengan fasilitas tambahan.</p>
              </div>
          </article>
          <article>
              <div class="img-container">
                  <img src="Img/minimal design.png" alt="Minimal Design">
                  <a href="minimaldesign.php">
                  <div class="view-details">View Details</div>
                  </a>
              </div>
              <div class="room">
                  <h5>Minimal Design</h5>
                  <p>Kamar dengan desain sederhana dan minimalis. namun, tetap nyaman.</p>
              </div>
          </article>
      </main>
  </div>

  <!-- About Us Section Begin -->
  <section class="aboutus-section spad" id="about-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-text">
                    <div class="section-title">
                        <span><b>ABOUT US</b></span>
                        <h2>Stay in Style at <br> Arrietty.co </h2>
                    </div>
                    <p class="f-para">Arrietty.co Hotel memahami bahwa setiap tamu memiliki kebutuhan yang unik. Oleh karena itu, kami menawarkan berbagai fasilitas dan layanan unggul yang dirancang khusus untuk memastikan setiap kunjungan menjadi istimewa.</p>
                    <p class="s-para"> Mulai dari kamar yang elegan dan luas, restoran dengan berbagai menu lezat, hingga fasilitas spa dan kebugaran lengkap, semuanya tersedia untuk kenyamanan Anda.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-pic">
                    <div class="row">
                        <div class="col-sm-6">
                            <img src="img/view1.jpg" alt="">
                        </div>
                        <div class="col-sm-6">
                            <img src="img/view2.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </section>
  <!-- About Us Section End -->

  <!--service-->
  <div class="content mtop"> 
    <section class="service top">
      <div class="container">
        <div class="heading"> 
          <div class="service-heading">
            <h2>Our Service</h2>
            <p>Kami bangga menyediakan layanan berkualitas tinggi <br>
              untuk memastikan pengalaman menginap Anda tak terlupakan.
            </p>
            <div class="left grid2">
              <div class="box">
                <div class="text">
                  <i class="fa-solid fa-spa"></i>
                  <h3>Welness & Spa </h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-utensils"></i>
                  <h3>Restaurants & Bars </h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fa-solid fa-person-biking"></i>
                  <h3>Fitness</h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-tshirt"></i>
                  <h3>Laundry Service </h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-car"></i>
                  <h3>Shuttle </h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-wifi"></i>
                  <h3>Free Wifi </h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-medkit"></i>
                  <h3>Health Daily Treatment</h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-user-clock"></i>
                  <h3>Receptionist 24/7 </h3>
                </div>
              </div>
              <div class="box">
                <div class="text">
                  <i class="fas fa-swimming-pool"></i>
                  <h3>Swimming pool</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer class="footer">
    <div class="footer-container">
      <div class="footer-section contact-info">
        <img src="img/logo.png" class="footer-logo">
        <h4 class="footer-title">CONTACT INFO</h4> 
        <p><i class="fa fa-phone"></i> +(12) 345 67890</p>
        <p><i class="fa fa-envelope"></i> arrietty.co@gmail.com </p>
        <p><i class="fa fa-map-marker"></i> 856 arrietty.co hotel. Sby, ID </p>
        <div class="footer-social">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
          <a href="#"><i class="fab fa-pinterest-p"></i></a>
        </div>
      </div>
      <div class="footer-section useful-links">
        <h4 class="footer-title">USEFUL LINKS</h4>
        <ul>
          <li><a href="#about-section">About Hotel</a></li>
          <li><a href="#section-room">Rooms & Suites</a></li>
          <li><a href="book.php">Reservations</a></li>
          <li><a href="contact.php">Contact</a></li>
        </ul>
      </div>
      <div class="footer-section gallery">
        <h4 class="footer-title">GALLERY</h4>
        <div class="gallery-images">
          <img src="img/Family.png">
          <img src="img/luxury room.png">
          <img src="img/minimal design.png">
          <img src="img/modern.png">
          <img src="img/Compact Size.png">
          <img src="img/family.png">
        </div>
      </div>
      <div class="footer-section newsletter">
        <h4 class="footer-title">NEWSLETTER</h4>
        <p>Subscribe our Newsletter</p>
        <form action="#">
          <input type="email" placeholder="Enter E-Mail">
          <button type="submit">SUBSCRIBE NOW</button>
        </form>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2024, arrietty. All Rights Reserved.</p>
    </div>
  </footer>
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  
  <!-- Kode ini taruh bawah ya -->
  <script src="script.js"></script>
</body>
</html>
