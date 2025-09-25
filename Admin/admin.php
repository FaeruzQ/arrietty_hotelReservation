<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "arrietty";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Update reservation status
if (isset($_POST['update_reservation'])) {
    $reservation_id = $_POST['reservation_id'];
    $reservation_status = $_POST['reservation_status'];

    $sql = "UPDATE reservations SET ReservationStatus = '$reservation_status' WHERE ReservationID = $reservation_id";

    if ($conn->query($sql) === TRUE) {
        echo "<div class='success'>Reservation status updated successfully</div>";
    } else {
        echo "<div class='error'>Error updating reservation status: " . $conn->error . "</div>";
    }
}

// Update room type details
if (isset($_POST['update_roomtype'])) {
    $roomtype_id = $_POST['roomtype_id'];
    $updates = [];

    if (!empty($_POST['room_type'])) {
        $room_type = $_POST['room_type'];
        $updates[] = "RoomType = '$room_type'";
    }
    if (!empty($_POST['description'])) {
        $description = $_POST['description'];
        $updates[] = "Description = '$description'";
    }
    if (!empty($_POST['price'])) {
        $price = $_POST['price'];
        $updates[] = "Price = $price";
    }
    if (isset($_POST['available'])) {
        $available = $_POST['available'];
        $updates[] = "Available = $available";
    }

    if (count($updates) > 0) {
        $sql = "UPDATE roomtypes SET " . implode(', ', $updates) . " WHERE RoomTypeID = $roomtype_id";

        if ($conn->query($sql) === TRUE) {
            echo "<div class='success'>Room type details updated successfully</div>";
        } else {
            echo "<div class='error'>Error updating room type details: " . $conn->error . "</div>";
        }
    } else {
        echo "<div class='error'>No fields to update</div>";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Page</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="container">
    <h2>Update Reservation Status</h2>
    <form method="post">
        <label for="reservation_id">Reservation ID:</label>
        <input type="number" name="reservation_id" required>
        <label for="reservation_status">Status:</label>
        <select name="reservation_status" required>
            <option value="Pending">Pending</option>
            <option value="Confirmed">Confirmed</option>
            <option value="Cancelled">Cancelled</option>
        </select>
        <button type="submit" name="update_reservation">Update</button>
    </form> 
</div>

<div class="container">
    <h2>Update Room Type Details</h2>
    <form method="post">
        <label for="roomtype_id">Room Type ID:</label>
        <input type="number" name="roomtype_id" required>
        <label for="room_type">Room Type:</label>
        <input type="text" name="room_type">
        <label for="price">Price:</label>
        <input type="number" step="0.01" name="price">
        <label for="available">Available:</label>
        <input type="number" name="available">
        <button type="submit" name="update_roomtype">Update</button>
    </form>
</div>   

</body>
</html>

<?php
$conn->close();
?>
