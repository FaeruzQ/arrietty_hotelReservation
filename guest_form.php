<?php
session_start();

$selected_room = isset($_SESSION['selected_room']) ? $_SESSION['selected_room'] : null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Form</title>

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
            <li class="active">Detail Booking</li>
            <li class>Payment</li>
            <li class>Confirmation</li>
        </ul>
    </div>
    <div class="guest-container">
        <?php if ($selected_room): ?>
            <div class="selected-room-info">
                <h3>Selected Room: <?php echo htmlspecialchars($selected_room['room_type']); ?></h3>
                <p>Price: $<?php echo htmlspecialchars($selected_room['price']); ?>/night</p>
            </div>
        <?php else: ?>
            <p>No room selected.</p>
        <?php endif; ?>
        <h2>Confirm your stay</h2>
        <form id="guestForm" action="save_guest.php" method="POST">
            <div class="form-group">
                <div class="row">
                    <div class="col-lg-6">
                        <label for="FirstName">First Name</label>
                        <input type="text" class="form-control" id="FirstName" name="FirstName" required>
                    </div>
                    <div class="col-lg-6">
                        <label for="LastName">Last Name</label>
                        <input type="text" class="form-control" id="LastName" name="LastName" required>
                    </div>
                </div>
                <div class="email-form">
                    <label for="Email">Email</label>
                    <input type="text" class="form-control" id="Email" name="Email" required>
                </div>
                <div class="Phone-Form">
                    <label for="Phone">Phone</label>
                    <input type="text" class="form-control" id="Phone" name="Phone" required>
                </div>
                
            </div>
            <button type="submit" class="guest-btn">Book Now</button>
            <div id="errorMessage" class="alert alert-danger" style="display:none;">Semua kolom harus diisi.</div>
        </form>
    </div>

    

    <script>
        document.querySelector(".guest-btn").addEventListener("click", function(event) {
            event.preventDefault();
            validateForm();
        });

        function validateForm() {
            const firstName = document.getElementById("FirstName").value;
            const lastName = document.getElementById("LastName").value;
            const email = document.getElementById("Email").value;
            const phone = document.getElementById("Phone").value;
            const errorMessage = document.getElementById("errorMessage");

            if (!firstName || !lastName || !email || !phone) {
                errorMessage.style.display = "block";
            } else {
                errorMessage.style.display = "none";
                // window.location.href = 'payment.php';
                document.getElementById("guestForm").submit();
            }
        }
    </script>
</body>
</html>
