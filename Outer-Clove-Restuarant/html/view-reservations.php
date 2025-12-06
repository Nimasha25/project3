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
$sql = "SELECT * FROM reservations";
$result = $conn->query($sql);

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/reservation.css"> <!-- Link to your CSS file for styling -->
    <title>View Reservations - The Outer Clove Restaurant</title>

    <style>
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 0;
    }

    nav {
        background-color: lightskyblue;
        color: #fff;
        padding: 10px 0;
        text-align: center;
    }

    nav ul {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    nav li {
        display: inline-block;
        margin-right: 20px;
    }

    nav a {
        text-decoration: none;
        color: blue;
        font-weight: bold;
        font-size: 16px;
    }

    .container {
        max-width: 800px;
        margin: 20px auto;
        background-color: black;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .box-style {
        background-color: whitesmoke;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid blue;
        border-radius: 8px;
    }

    #view-reservations p {
        margin-bottom: 10px;
    }

    #view-reservations hr {
        border-top: 1px solid blue;
        margin: 20px 0;
    }
</style>


</head>

<body>

    <!-- Navigation Bar (similar to home.html) -->
    <nav>
        <ul>
            <li><a href="../html/home.htm">Home</a></li>
            <li><a href="../html/aboutus.htm">About</a></li>
             <li><a href="../html/order.htm">Order</a></li>
            <li><a href="../html/contactc.htm">Contact</a></li>
            <li><a href="../html/reservation.php">Reservation</a></li>
            <li><a href="../html/menu.htm">Menu</a></li>
            <li><a href="../html/offers.htm">Explore More Offers</a></li>
            <li><a href="../html/special.htm">Specials</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">

   

<!-- Reservation Form -->
<section id="reservation-form" class="box-style">
    <!-- Display a message or redirect users to a thank you page after submission -->
    <h2>Thank You for Your Reservation!</h2>
    <p>We have received your reservation details. Our team will contact you shortly to confirm.</p>
</section>

</div>

        <!-- View Reservations -->
        <section id="view-reservations" class="box-style">
            <h2>View Reservations</h2>

            <?php
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    echo "<p>Name: " . $row["name"] . "<br>";
                    echo "Email: " . $row["email"] . "<br>";
                    echo "Phone: " . $row["phone"] . "<br>";
                    echo "Date: " . $row["date"] . "<br>";
                    echo "Time: " . $row["time"] . "<br>";
                    echo "Guests: " . $row["guests"] . "<br>";
                    
                    echo "<hr>";
                }
            } else {
                echo "No reservations found.";
            }
            ?>
        </section>

    </div>

    

    <!-- Scripts -->
    <script src="script.js"></script> <!-- Link to your JavaScript file for additional functionality -->

</body>

</html>
