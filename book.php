<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookYourDate</title>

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

    <!--book-->
    <div class="container">
        <ul class="stepper">
        <li class="active">Booking Date</li>
            <li class>Room & Rate Selection</li>
            <li class>Detail Booking</li>
            <li class>Payment</li>
            <li class>Confirmation</li>
        </ul>

        <div section="booking-section" class="booking-form">
            <h3>Booking Your Hotel</h3>
            <form id="bookingForm" action="save_booking.php" method="POST">
                <div class="check-date">
                    <label for="date-in">Check In:</label>
                    <input type="date" class="form-control" id="checkInDate" name="checkInDate" required>
                    <i class="icon_calendar"></i>
                </div>
                <div class="check-date">
                    <label for="date-out">Check Out:</label>
                    <input type="date" class="form-control" id="checkOutDate" name="checkOutDate" required>
                    <i class="icon_calendar"></i>
                </div>
                <div class="select-option">
                    <label for="guest">Guests:</label>
                    <select id="guest" name="guest">
                        <option value="" selected disabled>Select Guests</option>
                        <option value="2">2 Adults</option>
                        <option value="3">3 Adults</option>
                    </select>
                </div>
               
                <button type="submit" class="booking-btn">Check Availability</button>
                <div id="errorMessage" class="alert alert-danger" style="display:none; margin-top: 10px;"></div>
            </form>
            <!-- <div class="room-selection" id="roomSelection">
                <h4>Available Rooms</h4>
                <div id="roomsContainer"></div>
            </div> -->
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.querySelector(".booking-btn").addEventListener("click", function(event) {
                event.preventDefault();
                validateForm();
            });
            function validateForm() {
                const checkInDate = document.getElementById("checkInDate").value;
                const checkOutDate = document.getElementById("checkOutDate").value;
                const guest = document.getElementById("guest").value;
                const errorMessage = document.getElementById("errorMessage");

                const today = new Date();
                today.setHours(0, 0, 0, 0); // Set today's date to midnight for comparison

                const checkIn = new Date(checkInDate);
                const checkOut = new Date(checkOutDate);

                if (!checkInDate || !checkOutDate || !guest) {
                    errorMessage.style.display = "block";
                    errorMessage.textContent = "Semua kolom harus diisi.";  
                } else if (checkIn < today) {
                    errorMessage.style.display = "block";
                    errorMessage.textContent = "Tanggal check-in tidak boleh lebih kecil dari hari ini.";
                } else if (checkOut <= checkIn) {
                    errorMessage.style.display = "block";
                    errorMessage.textContent = "Tanggal check-out harus lebih besar dari tanggal check-in.";
                } else {
                    errorMessage.style.display = "none";
                    // window.location.href = 'selectroom.php';
                    document.getElementById("bookingForm").submit();
                }
                
            }
        });
    </script>
</body>
</html>
