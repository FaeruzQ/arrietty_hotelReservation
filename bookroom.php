<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['selected_room'] = [
        'room_type' => $_POST['room_type'],
        'price' => $_POST['price']
    ];

if (isset($_SESSION['checkInDate'], $_SESSION['checkOutDate'], $_SESSION['selected_room']['price'])) {
    // Calculate number of nights
    $checkInDate = new DateTime($_SESSION['checkInDate']);
    $checkOutDate = new DateTime($_SESSION['checkOutDate']);
    $interval = $checkInDate->diff($checkOutDate);
    $numberOfNights = $interval->days;

    // Retrieve room price
    $roomPrice = $_SESSION['selected_room']['price'];

    // Calculate total price
    $totalPrice = $numberOfNights * $roomPrice;

    // Simpan total price ke dalam session
    $_SESSION['total_price'] = $totalPrice;
} else {
    // Handle error if session variables are not set
    echo "Error: Required session variables are not set.";
}
    
header('Location: guest_form.php');
exit();
}
?>

