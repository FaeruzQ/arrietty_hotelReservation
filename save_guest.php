<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Simpan data dari form ke session
    $_SESSION['FirstName'] = $_POST['FirstName'];
    $_SESSION['LastName'] = $_POST['LastName'];
    $_SESSION['Email'] = $_POST['Email'];
    $_SESSION['Phone'] = $_POST['Phone'];

    header("Location: payment.php");
    exit();
}
?>
