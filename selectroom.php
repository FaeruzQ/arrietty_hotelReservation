<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RoomSelection</title>

    <link rel="stylesheet" href="book.css">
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
        <div class="container-fluid justify-content-center">
            <a class="navbar-brand text-warning" href="HomeScreen.php"><h2>arrietty.co</h2></a>
        </div>
    </nav>

    <div class="container">
        <ul class="stepper">
            <li class="completed">Booking Date</li>
            <li class="active">Room & Rate Selection</li>
            <li class>Detail Booking</li>
            <li class>Payment</li>
            <li class>Confirmation</li>
        </ul>
    </div>

    <div section="room-selection" class="room-selection container">
        <div class="image">
            <img src="img/Luxury Room.png" alt="">
        </div>
        <div class="details">
            <h3>Luxury Rooms</h3>
            <p>Menginap di luxury room bisa menjadi pengalaman yang tak terlupakan. Anda akan merasakan perasaan istimewa dan dihargai saat menikmati layanan kelas atas dan detail-detail mewah yang disiapkan khusus untuk Anda.</p>
            <h5 class="price">From 179$/night</h5>
            <form action="bookroom.php" method="POST">
                <input type="hidden" name="room_type" value="Luxury Rooms">
                <input type="hidden" name="price" value="179">
                <button type="submit" class="book-button" id="bookBtnLux">Book</button>
            </form>
            <div id="availability_Lux"></div>
            <!-- <button type="submit" class="book-button" onclick="window.location.href='guest_form.php'">Book</button> -->
            <div class="icons">
                <div class="icon">
                    <i class="fas fa-ruler-combined"></i>
                    <p>300 FTSQ</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                    <p>5 person</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bed"></i>
                    <p>2 King-size bed</p>
                </div>
                <div class="icon">
                    <i class="fa fa-wifi"></i>
                    <p>Free WiFi Available</p>
                </div>
                <div class="icon">
                    <i class="fa fa-swimming-pool"></i>
                    <p>Private Swimming pool</p>
                </div>
                <div class="icon">
                    <i class="fa fa-utensils"></i>
                    <p>Breakfast & Dinner</p>
                </div>
                <div class="icon">
                    <i class="fa fa-dumbbell"></i>
                    <p>Gym Facilities</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tshirt"></i>
                    <p>Laundry</p>
                </div>
            </div>
        </div>
    </div>

    <div section="room-selection" class="room-selection container">
        <div class="image">
            <img src="img/modern.png" alt="">
        </div>
        <div class="details">
            <h3>Modern Rooms</h3>
            <p>Kamar dengan desain dan dilengkapi dengan fitur teknologi terbaru.</p>
            <h5 class="price">From 150$/night</h5>
            <form action="bookroom.php" method="POST">
                <input type="hidden" name="room_type" value="Modern Rooms">
                <input type="hidden" name="price" value="150">
                <button type="submit" class="book-button" id="bookBtnMod">Book</button>
            </form>
            <div id="availability_Mod"></div>
            <!-- <button type="submit" class="book-button" onclick="window.location.href='guest_form.php'">Book</button> -->
            <div class="icons">
                <div class="icon">
                    <i class="fas fa-ruler-combined"></i>
                    <p>250 FTSQ</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                    <p>4 person</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bed"></i>
                    <p>2 King-size bed</p>
                </div>
                <div class="icon">
                    <i class="fa fa-wifi"></i>
                    <p>Free WiFi Available</p>
                </div>
                <div class="icon">
                    <i class="fa fa-utensils"></i>
                    <p>Breakfast & Dinner</p>
                </div>
                <div class="icon">
                    <i class="fa fa-dumbbell"></i>
                    <p>Gym Facilities</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tshirt"></i>
                    <p>Laundry</p>
                </div>
            </div>
        </div>
    </div>

    <div section="room-selection" class="room-selection container">
        <div class="image">
            <img src="img/Compact Size.png" alt="">
        </div>
        <div class="details">
            <h3>Compact Size Rooms</h3>
            <p>Kamar dengan ukuran yang lebih kecil tapi tetap nyaman.</p>
            <h5 class="price">From 100$/night</h5>
            <form action="bookroom.php" method="POST">
                <input type="hidden" name="room_type" value="Compact Size Room">
                <input type="hidden" name="price" value="100">
                <button type="submit" class="book-button" id="bookBtnCSR">Book</button>
            </form>
            <div id="availability_CSR"></div>
            <!-- <button type="submit" class="book-button" onclick="window.location.href='guest_form.php'">Book</button> -->
            <div class="icons">
                <div class="icon">
                    <i class="fas fa-ruler-combined"></i>
                    <p>200 FTSQ</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                    <p>4 person</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bed"></i>
                    <p>King-size bed</p>
                </div>
                <div class="icon">
                    <i class="fa fa-wifi"></i>
                    <p>Free WiFi Available</p>
                </div>
                <div class="icon">
                    <i class="fa fa-utensils"></i>
                    <p>Breakfast</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tshirt"></i>
                    <p>Laundry</p>
                </div>
            </div>
        </div>
    </div>

    <div section="room-selection" class="room-selection container">
        <div class="image">
            <img src="img/Family.png" alt="">
        </div>
        <div class="details">
            <h3>Family Rooms</h3>
            <p>Kamar yang cocok untuk keluarga dengan fasilitas tambahan.</p>
            <h5 class="price">From 100$/night</h5>
            <form action="bookroom.php" method="POST">
                <input type="hidden" name="room_type" value="Family Rooms">
                <input type="hidden" name="price" value="100">
                <button type="submit" class="book-button" id="bookBtnFam">Book</button>
            </form>
            <div id="availability_Fam"></div>
            <!-- <button type="submit" class="book-button" onclick="window.location.href='guest_form.php'">Book</button> -->
            <div class="icons">
                <div class="icon">
                    <i class="fas fa-ruler-combined"></i>
                    <p>200 FTSQ</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                    <p>4 person</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bed"></i>
                    <p> King-size bed</p>
                </div>
                <div class="icon">
                    <i class="fa fa-wifi"></i>
                    <p>Free WiFi Available</p>
                </div>
                <div class="icon">
                    <i class="fa fa-utensils"></i>
                    <p>Breakfast</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tshirt"></i>
                    <p>Laundry</p>
                </div>
            </div>
        </div>
    </div>

    <div section="room-selection" class="room-selection container">
        <div class="image">
            <img src="img/minimal design.png" alt="">
        </div>
        <div class="details">
            <h3>Minimal Design Room</h3>
            <p>Kamar dengan desain sederhana dan minimalis.</p>
            <h5 class="price">From 80$/night</h5>
            <form action="bookroom.php" method="POST">
                <input type="hidden" name="room_type" value="Minimal Design Room">
                <input type="hidden" name="price" value="80">
                <button type="submit" class="book-button" id="bookBtnMD">Book</button>
            </form>
            <div id="availability_MD"></div>
            <!-- <button type="submit" class="book-button" onclick="window.location.href='guest_form.php'">Book</button> -->
            <div class="icons">
                <div class="icon">
                    <i class="fas fa-ruler-combined"></i>
                    <p>150 FTSQ</p>
                </div>
                <div class="icon">
                    <i class="fa fa-users"></i>
                    <p>2 person</p>
                </div>
                <div class="icon">
                    <i class="fas fa-bed"></i>
                    <p>twin bed</p>
                </div>
                <div class="icon">
                    <i class="fa fa-wifi"></i>
                    <p>Free WiFi Available</p>
                </div>
                <div class="icon">
                    <i class="fa fa-tshirt"></i>
                    <p>Laundry</p>
                </div>
            </div>
        </div>
    </div>
    

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="script_rooms.js"></script>
</body>
</html>