<!-- login_dashboard.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/reservation.css">
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/ordertypes.css">
    <link rel="stylesheet" href="../css/gallery.css">
    <link rel="stylesheet" href="../css/user.css">
    <title>Login Dashboard</title>
<style>
    body{
     background-image: url(../images/logingdh.jpg);
background-size: cover;
    }

    form {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    input[type="submit"] {
        background-color: #e91e63;
        color: #fff;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #d81b5f;
    }

    p {
        text-align: center;
        margin-top: 20px;
    }

    a {
        color: #e91e63;
    }
</style>


</head>
<body>
    <h1>Welcome to the Login Dashboard!</h1>

    <!-- Display Orders and Reservations -->
    <h2>Orders and Reservations</h2>
    
    <p><a href="meal.php">Place a meals</a></p>
    <p><a href="meal_form.php">check order form</a></p>
    <p><a href="reservation.php">Place a Reservation</a></p>
    <p><a href="view-reservations.php">View My Reservations</a></p>

    <?php
    $db_host = "localhost";
    $db_user = "customer";
    $db_password = "Res@1234clove";
    $db_name = "user_db";

    $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    ?>

    <!-- Add more content or links to other parts of your website -->
</body>
</html>
