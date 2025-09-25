<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if session variables are set
// if (isset($_SESSION['checkInDate'], $_SESSION['checkOutDate'], $_SESSION['selected_room']['price'])) {
//     // Calculate number of nights
//     $checkInDate = new DateTime($_SESSION['checkInDate']);
//     $checkOutDate = new DateTime($_SESSION['checkOutDate']);
//     $interval = $checkInDate->diff($checkOutDate);
//     $numberOfNights = $interval->days;

//     // Retrieve room price
//     $roomPrice = $_SESSION['selected_room']['price'];

//     // Calculate total price
//     $totalPrice = $numberOfNights * $roomPrice;
// } else {
//     // Handle error if session variables are not set
//     echo "Error: Required session variables are not set.";
//     exit;
// }
$totalPrice = isset($_SESSION['total_price']) ? $_SESSION['total_price'] : 0;
?>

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
            <li class="completed">Detail Booking</li>
            <li class="completed">Booking Date</li>
            <li class="completed">Room & Rate Selection</li>
            <li class="active">Payment</li>
            <li class>Confirmation</li>
        </ul>

    <div class="payment-container">
                <div class="d-flex align-items-center mb-3">
            <h4 class="mt-4 mb-0">Payment Information</h4>
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/41/Visa_Logo.png" alt="Visa" style="height: 15px; margin-left: 10px; margin-top: 27px;">
            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a4/Mastercard_2019_logo.svg" alt="MasterCard" style="height: 15px; margin-left: 10px; margin-top: 27px;">
        </div>
        
        <form action="process_payment.php" method="POST" id="paymentForm">
            <div class="mb-3">
                <label for="cardName" class="form-label">Name on Card</label>
                <input type="text" class="form-control" id="cardName" required>
            </div>

            <div class="mb-3">
                <label for="cardNumber" class="form-label">Card Number</label>
                <input type="text" class="form-control" id="cardNumber" required>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label for="expMonth" class="form-label">Expiration Month</label>
                    <input type="date" class="form-control" id="expMonth" required>
                </div>
                <div class="col">
                    <label for="expYear" class="form-label">Expiration Year</label>
                    <input type="date" class="form-control" id="expYear" required>
                </div>
                <div class="col">
                    <label for="cvv" class="form-label">CVV</label>
                    <input type="text" class="form-control" id="cvv" required>
                </div>
            </div>

            <div class="selected-payment-info"> <h4>Total Price: $<?php echo($totalPrice); ?></h4></div>

            <button type="submit" class="btn btn-primary">Submit Payment</button>
            <div id="errorMessage" class="alert alert-danger" style="display:none;">Semua kolom harus diisi.</div>
        </form>
    </div>

    <script>
        document.getElementById("paymentForm").addEventListener("submit", function(event) {
            event.preventDefault();
            validateForm();
        });
    
        function validateForm() {
            const cardName = document.getElementById("cardName").value;
            const cardNumber = document.getElementById("cardNumber").value;
            const expMonth = document.getElementById("expMonth").value;
            const expYear = document.getElementById("expYear").value;
            const cvv = document.getElementById("cvv").value;
            const errorMessage = document.getElementById("errorMessage");
    
            if (!cardName || !cardNumber || !expMonth || !expYear || !cvv) {
                errorMessage.style.display = "block";
            } else {
                errorMessage.style.display = "none";
                document.getElementById("paymentForm").submit();
            }
        }
    </script>
</body>
</html>