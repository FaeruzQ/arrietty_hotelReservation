<?php
// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "arrietty";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Periksa apakah data POST tersedia sebelum mengaksesnya
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['rating']) && isset($_POST['review'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $rating = $_POST['rating'];
    $review = $_POST['review'];
    $review_date = date('Y-m-d');

    // Memasukkan data ke database
    $sql = "INSERT INTO reviews (name, email, rating, review, review_date) VALUES ('$name', '$email', '$rating', '$review', '$review_date')";

    if ($conn->query($sql) === TRUE) {
        header("Location: luxuryrooms.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }    
} else {
    echo "Data not complete.";
}

$conn->close();
?>
