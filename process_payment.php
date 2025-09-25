<?php
session_start();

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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari session
        $firstName = $_SESSION['FirstName'];
        $lastName = $_SESSION['LastName'];
        $email = $_SESSION['Email'];
        $phone = $_SESSION['Phone'];   
        $checkInDate = $_SESSION['checkInDate'];
        $checkOutDate = $_SESSION['checkOutDate'];
        $selected_room = isset($_SESSION['selected_room']) ? $_SESSION['selected_room'] : null;
        
        // Simpan data guest
        $sql = "INSERT INTO guests (FirstName, LastName, Email, Phone) 
                VALUES ('$firstName', '$lastName', '$email', '$phone')";

        if ($conn->query($sql) === TRUE) {
            // Ambil ID guest yang baru saja disimpan
            $guestID = mysqli_insert_id($conn);

            // Simpan ID guest ke dalam session
            $_SESSION['guestID'] = $guestID;

            // Simpan data booking
            $sqlBooking = "INSERT INTO reservations (GuestID, RoomType, CheckInDate, CheckOutDate, TotalPrice)
                        VALUES ('$guestID', '$selected_room[room_type]','$checkInDate', '$checkOutDate', $selected_room[price])";

            if ($conn->query($sqlBooking) === TRUE) {
                echo "Booking berhasil disimpan.";
                // Hapus data session setelah penyimpanan berhasil
            } else {
                echo "Error: " . $sqlBooking . "<br>" . $conn->error;
            }
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $uquery = "UPDATE roomtypes SET available = available - 1 WHERE roomtype = '{$selected_room['room_type']}';";
    if ($conn->query($uquery) === TRUE) {
        echo "Ruangan berhasil dikurangi.";
        // Hapus data session setelah penyimpanan berhasil
        header("Location: confirmation.php");
        exit();
    } else {
        echo "Error: " . $uquery . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
