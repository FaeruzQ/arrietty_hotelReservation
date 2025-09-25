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

// Mengambil data review dari database
$sql = "SELECT * FROM reviews ORDER BY review_date DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="review-item">
                <div class="ri-pic">
                    <img src="Img/profil.jpg" alt="">
                </div>
                <div class="ri-text">
                    <div class="review-header">
                        <div class="rating-date">
                            <h5>' . $row["name"] . '</h5>
                            <span class="review-date">' . $row["review_date"] . '</span>
                        </div>
                        <div class="rating">';
        for ($i = 0; $i < $row["rating"]; $i++) {
            echo '<i class="fa fa-star"></i>';
        }
        for ($i = $row["rating"]; $i < 5; $i++) {
            echo '<i class="fa fa-star-o"></i>';
        }
        echo '          </div>
                    </div>
                    <p>' . $row["review"] . '</p>
                </div>
            </div>';
    }
} else {
    echo "0 results";
}

$conn->close();
?>
