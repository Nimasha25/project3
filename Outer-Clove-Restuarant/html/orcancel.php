<?php
// Start the session
session_start();

// Check if the form is submitted for order cancellation
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cancel_order_id"])) {
    // Get the order ID
    $cancel_order_id = intval($_POST["cancel_order_id"]);

    // Validate order ID
    if ($cancel_order_id > 0) {
        // Database connection parameters
        $db_host = "localhost";
        $db_user = "customer";
        $db_password = "Res@1234clove";
        $db_name = "user_db";

        $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Perform order cancellation
        $sql = "DELETE FROM orders WHERE id = $cancel_order_id";
        if ($conn->query($sql) === TRUE) {
            // Set success message in session
            $_SESSION["cancel_success"] = "Order canceled successfully!";
        } else {
            echo "Error canceling order: " . $conn->error;
        }

        // Close connection
        $conn->close();
    } else {
        echo "Invalid order ID. Please check your details.";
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
    </header>

    <h2>Meal Order Details</h2>

    <!-- Display order details from the database -->
    <?php if ($result && $result->num_rows > 0): ?>
        <!-- Check if cancel success message is set -->
        <?php if (isset($_SESSION["cancel_success"])): ?>
            <p><?php echo $_SESSION["cancel_success"]; ?></p>
            <?php unset($_SESSION["cancel_success"]); // Clear the session variable ?>
        <?php endif; ?>

        <table border="1">
            <tr>
                <th>Dish</th>
                <th>Quantity</th>
                <th>Order Date</th>
                <th>Price</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row["dish"]; ?></td>
                    <td><?php echo $row["quantity"]; ?></td>
                    <td><?php echo $row["order_date"]; ?></td>
                    <td><?php echo $row["price"]; ?></td>
                    <td><?php echo $row["customer_name"]; ?></td>
                    <td><?php echo $row["email"]; ?></td>
                    <td>
                        <!-- Form for canceling an order -->
                        <form method="post" action="">
                            <input type="hidden" name="cancel_order_id" value="<?php echo $row["id"]; ?>">
                            <input type="submit" value="Cancel Order" onclick="return confirm('Are you sure you want to cancel this order?')">
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No orders found.</p>
    <?php endif; ?>

    <!-- ... (the rest of your HTML) ... -->
</body>
</html>
