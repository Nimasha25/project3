<?php
// Database configuration (same as in the original file)
$servername = "localhost";
$username = "customer";
$password = "Res@1234clove";
$dbname = "user_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if (isset($_POST['cancel_reservation'])) {
    $reservation_id = $_POST['reservation_id'];

    // Update the reservation status to "canceled" in the database
    $sql_update = "UPDATE reservations SET status = 'canceled' WHERE id = $reservation_id";

    if ($conn->query($sql_update) === TRUE) {
        echo "Reservation canceled successfully.";
    } else {
        echo "Error updating reservation: " . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
