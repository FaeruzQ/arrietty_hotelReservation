<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Simpan data dari form ke session
    $_SESSION['checkInDate'] = $_POST['checkInDate'];
    $_SESSION['checkOutDate'] = $_POST['checkOutDate'];
    $_SESSION['guest'] = $_POST['guest'];
    $_SESSION['room'] = $_POST['room'];

    header("Location: selectroom.php");
    exit();
}
?>
