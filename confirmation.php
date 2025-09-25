<?php
session_start();

// Pastikan semua variabel session yang ingin ditampilkan sudah ada
$firstName = isset($_SESSION['FirstName']) ? $_SESSION['FirstName'] : '';
$lastName = isset($_SESSION['LastName']) ? $_SESSION['LastName'] : '';
$email = isset($_SESSION['Email']) ? $_SESSION['Email'] : '';
$phone = isset($_SESSION['Phone']) ? $_SESSION['Phone'] : '';
$checkInDate = isset($_SESSION['checkInDate']) ? $_SESSION['checkInDate'] : '';
$checkOutDate = isset($_SESSION['checkOutDate']) ? $_SESSION['checkOutDate'] : '';
$selected_room = isset($_SESSION['selected_room']) ? $_SESSION['selected_room'] : null;
$totalPrice = isset($_SESSION['total_price']) ? $_SESSION['total_price'] : 0;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>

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
            <li class="completed">Room & Rate Selection</li>
            <li class="completed">Detail Booking</li>
            <li class="completed">Payment</li>
            <li class="active">Confirmation</li>
        </ul>
    </div>

    <div class="confirmation-container">
    <h2 class="confirm-tittle">Booking Successful</h2>
        <div class="selected-confirmation">       
            <!-- Tampilkan data guest -->
            <div class="guest-information">
                <h3>Guest Information</h3>
                <p><strong>First Name:</strong> <?php echo htmlspecialchars($firstName); ?></p>
                <p><strong>Last Name:</strong> <?php echo htmlspecialchars($lastName); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
            </div>

            <!-- Tampilkan detail booking -->
            <div class="booking-details">
                <h3>Booking Details</h3>
                <?php if ($selected_room): ?>
                    <p><strong>Room:</strong> <?php echo htmlspecialchars($selected_room['room_type']); ?></p>
                    <p><strong>Check-in:</strong> <?php echo htmlspecialchars($checkInDate); ?></p>
                    <p><strong>Check-out:</strong> <?php echo htmlspecialchars($checkOutDate); ?></p>
                    <p><strong>Total Price:</strong> $<?php echo number_format($totalPrice); ?></p>
                <?php else: ?>
                    <p>Belum ada kamar yang dipilih.</p>
                <?php endif; ?>
            </div>
        </div>
        <button class="btn btn-primary mt-3" onclick="window.location.href='HomeScreen.php'">Back to Home</button>
    </div>

</body>
</html>

<?php 
session_unset();
session_destroy();
?>