<?php
// Database configuration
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

// Fetch reservations from the database
$sql_select = "SELECT * FROM reservations";
$result = $conn->query($sql_select);
?>

<!-- Rest of your HTML code -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/reservation.css">
    <!-- Link to your CSS file for styling -->
    <title>Admin View Reservations - The Outer Clove Restaurant</title>
</head>

<body>

    <!-- Navigation Bar (similar to home.html) -->
    <nav>
        <ul>
            <!-- Add other navigation links if needed -->
            
            <li><a href="admin_dashboard.php"> Admin Home</a></li>
        <li><a href="promotions.php">Manage Promotions</a></li>
        <li><a href="services.php">Manage Services</a></li>
        <li><a href="facilities.php">Manage Facilities</a></li>
        <li><a href="search.php">Manage Menus</a></li>
        <li><a href="specials.php">Manage Specials</a></li>
        <li><a href="search.php">Search Availability</a></li>
        <li><a href="view-reservations.php">View Reservations placed</a></li> 
        <li><a href="adminreservationview.php">Cancel Reservations</a></li>
        <li><a href="update.php">Update Reservations</a></li>
        <li><a href="orcancel.php">View Orders and cancelations</a></li>
        <li><a href="process_reply.php">Manage Feedback </a></li>
        
        <li><a href="user_management.php">Manage Users</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">
        <!-- Admin View Reservations Form -->
        <section id="admin-view-reservations" class="box-style">
            <h2>Admin View Reservations</h2>

            <?php
            if ($result->num_rows > 0) {
                // Output data of each row with form for admin actions
                while ($row = $result->fetch_assoc()) {
                    echo "<p>Name: " . $row["name"] . "<br>";
                    echo "Email: " . $row["email"] . "<br>";
                    echo "Phone: " . $row["phone"] . "<br>";
                    echo "Date: " . $row["date"] . "<br>";
                    echo "Time: " . $row["time"] . "<br>";
                    echo "Guests: " . $row["guests"] . "<br>";
                    echo "Status: " . $row["status"] . "<br>";

                    // Admin actions form
                    echo "<form action='update.php' method='post'>";
                    echo "<input type='hidden' name='reservation_id' value='" . $row["id"] . "'>";
                    echo "<label for='reservation_status'>Reservation Status:</label>";
                    echo "<select name='reservation_status' required>";
                    echo "<option value='confirm'>Confirm</option>";
                    echo "<option value='not_confirmed'>Not Confirmed</option>";
                    echo "<option value='pending'>Pending</option>";
                    echo "</select>";
                    echo "<button type='submit'>Update Status</button>";
                    echo "</form>";

                    // Cancel button
                    echo "<form action='cancel.php' method='post'>";
                    echo "<input type='hidden' name='reservation_id' value='" . $row["id"] . "'>";
                    echo "<button type='submit' name='cancel_reservation'>Cancel Reservation</button>";
                    echo "</form>";

                    echo "<hr>";
                }
            } else {
                echo "No reservations found.";
            }
            ?>
        </section>
    </div>

</body>

</html>
