<?php
$room_type = 'luxury_room'; // Set jenis kamar yang sesuai untuk halaman ini
// include 'display_reviews.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxuryRooms - Arrietty.co</title>
    <link rel="stylesheet" href="room.css">
    <link href="https://fonts.googleapis.com/css2?family=Kotta+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">
          <a class="navbar-brand text-warning" href="HomeScreen.php"><h2>arrietty.co hotel</h2></a>
          <link rel="preconnect" href="https://fonts.googleapis.com">
          <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        </div>
      </nav>
      <!--navbar end-->

     <!-- Room Details Section Begin -->
     <section class="room-details-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="room-details-item">
                        <img src="Img/Luxury Room.png" alt="">
                        <div class="rd-text">
                            <div class="rd-title">
                                <h3>Luxury Room</h3>
                                <div class="rdt-right">
                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-alt"></i>
                                    </div>
                                </div>
                            </div>
                            <h2>179$<span>/Pernight</span></h2>
                            <table>
                                <tbody>
                                    <tr>
                                        <td class="r-o">Size:</td>
                                        <td>300 FTSQ</td>
                                    </tr>
                                    <tr>
                                        <td class="r-o">Capacity:</td>
                                        <td>Max person 5</td>
                                    </tr>
                                    <tr>
                                        <td class="r-o">Bed:</td>
                                        <td>King Beds</td>
                                    </tr>
                                    <tr>
                                        <td class="r-o">Services:</td>
                                        <td>
                                            <ul class="service-list">
                                                <li><i class="fas fa-wifi"></i> Free WiFi Available</li>
                                                <li><i class="fas fa-swimmer"></i> Swimming Pools</li>
                                                <li><i class="fas fa-utensils"></i> Breakfast</li>
                                                <li><i class="fas fa-dumbbell"></i> Gym Facilities</li>
                                                <li><i class="fas fa-tshirt"></i> Laundry</li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <p class="f-para">Luxury room menawarkan kenyamanan dan fasilitas tertinggi yang 
                                mungkin tidak tersedia di kamar lain. Anda dapat menikmati dekorasi yang elegan, 
                                perabotan berkualitas tinggi, dan fasilitas mewah seperti jacuzzi, shower hujan, 
                                atau balkon pribadi.Menginap di luxury room bisa menjadi pengalaman yang tak terlupakan. 
                                Anda akan merasakan perasaan istimewa dan dihargai saat menikmati layanan kelas atas dan 
                                detail-detail mewah yang disiapkan khusus untuk Anda. </p>
                            <p>Selain kenyamanan standar, luxury room seringkali menawarkan layanan tambahan seperti 
                                layanan kamar 24 jam, paket selamat datang yang eksklusif, dan akses ke fasilitas hotel 
                                premium seperti spa, Gym Facilities, dan Swimming Pools.
                            </p>
                        </div>
                    </div>
                    <div class="rd-reviews">
                        <h4>Reviews</h4>
                        <?php include 'display_reviews.php'; ?>
                        <div class="review-item">
                            <div class="ri-pic">
                                <img src="Img/profil2.jpg" alt="">
                            </div>
                            <div class="ri-text">
                                <div class="review-header">
                                    <div class="rating-date">
                                        <h5>Qubussima</h5>
                                        <span class="review-date">27 Aug 2023</span>
                                    </div>
                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>    
                                    </div>
                                </div>
                                <p>sangat puas. Harga sesuai kualitas, fasilitas nyaman dan pelayanannya terbaik.</p>
                            </div>
                        </div>
                        <div class="review-item">
                            <div class="ri-pic">
                                <img src="Img/profil1.jpg" alt="">
                            </div>
                            <div class="ri-text">
                                <div class="review-header">
                                    <div class="rating-date">
                                        <h5>Gati</h5>
                                        <span class="review-date">1 Des 2023</span>
                                    </div>
                                    <div class="rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-alt"></i>    
                                    </div>
                                </div>
                                <p>fasilitas dan kualitas sesuai harga.</p>
                            </div>
                        </div>
                    </div>
                    <div class="review-add">
                        <h4>Add Review</h4>
                        <form action="add_review.php" method="post" class="ra-form">
                            <div class="row">
                                <div class="col-lg-6">
                                    <input type="text" name="name" placeholder="Name*" required>
                                </div>
                                <div class="col-lg-6">
                                    <input type="email" name="email" placeholder="Email*" required>
                                </div>
                                <div class="col-lg-12">
                                    <div>
                                        <h4>Your Rating : </h4>
                                        <div class="your-rating">
                                            <i class="fas fa-star" data-rating="1"></i>
                                            <i class="fas fa-star" data-rating="2"></i>
                                            <i class="fas fa-star" data-rating="3"></i>
                                            <i class="fas fa-star" data-rating="4"></i>
                                            <i class="fas fa-star" data-rating="5"></i>
                                        </div>
                                    </div>
                                    <p id="selected-rating"></p> <!-- Menampilkan rating yang dipilih -->
                                    <textarea name="review" placeholder="Your Review" required></textarea>
                                    <input type="hidden" name="rating" id="rating-input" value="0"> <!-- Hidden input to store selected rating -->
                                    <button type="submit">Submit Now</button>
                                </div>
                            </div>
                        </form>
                    </div>                   
                </div>
            </div>
        </div>
    </section>
    <!-- Room Details Section End -->


    <section class="copyright" style="text-align: center;">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-c-circle" viewBox="0 0 16 16">
          <path d="M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8m15 0A8 8 0 1 1 0 8a8 8 0 0 1 16 0M8.146 4.992c-1.212 0-1.927.92-1.927 2.502v1.06c0 1.571.703 2.462 1.927 2.462.979 0 1.641-.586 1.729-1.418h1.295v.093c-.1 1.448-1.354 2.467-3.03 2.467-2.091 0-3.269-1.336-3.269-3.603V7.482c0-2.261 1.201-3.638 3.27-3.638 1.681 0 2.935 1.054 3.029 2.572v.088H9.875c-.088-.879-.768-1.512-1.729-1.512"/>
      </svg> Arriety.co. All rights reserved.    
    </section>

</body>
<script src="script.js"></script>
</html>