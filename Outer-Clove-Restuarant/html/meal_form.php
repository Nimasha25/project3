<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $dishes = isset($_POST["dishes"]) ? $_POST["dishes"] : [];
    $quantity = $_POST["quantity"];
    $orderDate = $_POST["order_date"];
    $customerName = $_POST["customer_name"];
    $email = $_POST["email"];

    // Validate and sanitize input (you can add more validation)
    $quantity = intval($quantity);
    $orderDate = htmlspecialchars($orderDate);
    $customerName = htmlspecialchars($customerName);
    $email = filter_var($email, FILTER_VALIDATE_EMAIL);

    // If validation passes, insert into the database
    if ($quantity && $orderDate && $customerName && $email) {
        // Database connection parameters
        $db_host = "localhost";
        $db_user = "customer";
        $db_password = "Res@1234clove";
        $db_name = "user_db";

        $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Insert data into the database
        foreach ($dishes as $dish) {
            $dish = htmlspecialchars($dish);
            $price = floatval($_POST["prices"][$dish]);
            $sql = "INSERT INTO orders (dish, quantity, order_date, price, customer_name, email) VALUES ('$dish', $quantity, '$orderDate', $price, '$customerName', '$email')";
            if ($conn->query($sql) !== TRUE) {
                echo "Error: " . $sql . "<br>" . $conn->error;
                break; // Exit loop on error
            }
        }

        // Close connection
        $conn->close();
        header("Location: meal_form.php");
        exit();
    } else {
        echo "Invalid input. Please check your details.";
    }
}

// Fetch all orders from the database
// Adjust the database connection parameters as needed
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM orders";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/layout.css">
    <!-- Add your other stylesheet links... -->
    <title>Meal Order Details</title>
</head>
<body>
    <header>
        <h1>Welcome to The Outer Clove</h1>
        <div id="top"></div>
        <nav>
            <ul>
                <li><a href="../html/home.htm">Home</a></li>
                <li><a href="../html/aboutus.htm">About</a></li>
                <li><a href="meal.php">Order</a></li>
                <li><a href="../html/contactc.htm">Contact</a></li>
                <li><a href="../html/reservation.php">Reservation</a></li>
                <li><a href="../html/menu.htm">Menu</a></li>
                <li><a href="../html/offers.htm">Explore More Offers</a></li>
                <li><a href="ulogin.php">Sign Up </a></li>
            </ul>
        </nav>
    </header>

    <h2>Meal Order Details</h2>

    <!-- Display order details from the database -->
    <?php if ($result && $result->num_rows > 0): ?>
        <table border="1">
            <tr>
                <th>Dish</th>
                <th>Quantity</th>
                <th>Order Date</th>
                <th>Price</th>
                <th>Customer Name</th>
                <th>Email</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row["dish"]; ?></td>
                    <td><?php echo $row["quantity"]; ?></td>
                    <td><?php echo $row["order_date"]; ?></td>
                    <td><?php echo $row["price"]; ?></td>
                    <td><?php echo $row["customer_name"]; ?></td>
                    <td><?php echo $row["email"]; ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>

    <!-- Your existing HTML code... -->

</body>
</html>
