<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "arrietty";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if(!$conn) {
    echo "Koneksi gagal";
} else {
    echo "Koneksi Berhasil";
}
?>