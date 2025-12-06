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

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $guests = $_POST["guests"];
    $reservation_option = $_POST["reservation_option"];

    // Perform additional validation as needed
    
// Assuming $_POST is the array you're working with
if (isset($_POST['reservation_option'])) {
    $reservationOption = $_POST['reservation_option'];
    // Use $reservationOption as needed
} else {
    // Handle the case when 'reservation_option' is not set
    echo "Reservation option is not set.";
}


    // Prepare and execute the SQL query
    $sql = "INSERT INTO reservations (name, email, phone, date, time, guests) 
    VALUES ('$name', '$email', '$phone', '$date', '$time', $guests)";

if ($conn->query($sql) === TRUE) {
    echo "Reservation successfully made!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
}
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
    <title>Reservation and Ordering - The Outer Clove Restaurant</title>
    <style>

body {
        font-family: 'Arial', sans-serif;
        background-image: url(../images/reserveback.jpg);
        margin: 0;
        padding: 0;
    }


        #reservation-form {
        background-color: paleturquoise;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        transition: box-shadow 0.3s ease-in-out;
    }

    #reservation-form:hover {
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    }
    nav a:hover {
        color: #ffeb3b;
    }

    #reservation-form h2 {
        text-align: center;
    }

    label {
        display: block;
        margin: 10px 0 5px;
    }

    input, select {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
        box-sizing: border-box;
    }

    button {
        background-color: #e91e63;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease-in-out;
    }

    button:hover {
        background-color: #ffeb3b;
    }

    /* Add a fade-in animation */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    #reservation-form {
        animation: fadeIn 1s;
    }
    </style>
</head>

<body>


    <!-- Navigation Bar (similar to home.html) -->
    <nav>
        <ul>
        <li><a href="../html/home.htm">Home</a></li>
                <li><a href="../html/aboutus.htm">About</a></li>
                <li><a href="meal.php">Order</a></li>
                <li><a href="../html/contactc.htm">Contact</a></li>
                <li><a href="../html/reservation.php">Reservation</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="../html/offers.htm">Explore More Offers</a></li>
                <li><a href="ulogin.php">Sign Up </a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">

        <!-- Reservation Form -->
        <section id="reservation-form" class="box-style">
        <form action="reservation.php" method="post" id="reservation-form">
    <h2>Make a Reservation</h2>
   
    <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>

                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>

                <label for="time">Time:</label>
                <input type="time" id="time" name="time" required>

                <label for="guests">Number of Guests:</label>
                <input type="number" id="guests" name="guests" min="1" max="10">

                <label for="reservation_option">Reservation Option:</label>
<select id="option" name="reservation_option" required>
    <option value="dine-in">Dine-In</option>
    <option value="takeout">Takeout</option>
    <option value="delivery">Delivery</option>
</select>
    <!-- ... (rest of your form fields) -->
    <button type="submit">Submit Reservation</button>
    <button type="view">View Reservation</button>
</form>

        </section>

    </div>
   
    

    <!-- Scripts -->
    <script src="script.js"></script> <!-- Link to your JavaScript file for additional functionality -->

</body>

</html>