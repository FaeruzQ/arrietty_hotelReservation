<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "arrietty";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

$sql = "SELECT available FROM roomtypes WHERE roomtype = 'Minimal Design Room'";
$result = $conn->query($sql);

// Cek apakah query berhasil dijalankan
if ($result === false) {
    die("Error: " . $conn->error);
}

// Cek apakah ada hasil yang didapat dari query
if ($result->num_rows > 0) {
    // Mengambil data
    $row = $result->fetch_assoc();
    echo $row['available'];
} else {
    echo "0";
}

$conn->close();
?>
