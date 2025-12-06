<?php
// Start a session
session_start();

// Assume you have a database connection established
// Adjust the SQL query and connection details as needed
// Database connection parameters
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submissions (replies and deletions)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle replies
    if (!empty($_POST['replies'])) {
        foreach ($_POST['replies'] as $message_id => $reply) {
            // Update the database with the reply
            $reply = $conn->real_escape_string($reply); // Sanitize input
            $sqlUpdate = "UPDATE contact_submissions SET admin_reply = '$reply' WHERE id = $message_id";
            $conn->query($sqlUpdate);
        }
        $_SESSION['success_message'] = "Replies submitted successfully.";
    }

    // Handle deletions
    if (!empty($_POST['deleted_messages'])) {
        $deleted_message_id = $_POST['deleted_messages'];
        // Update the deletion status in the database
        $sqlUpdateDelete = "UPDATE contact_submissions SET is_deleted = 1 WHERE id = $deleted_message_id";
        
        if ($conn->query($sqlUpdateDelete) === TRUE) {
            $_SESSION['success_message'] = "Message marked as deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error marking message as deleted: " . $conn->error;
        }
    }
}

// Fetch all customer messages from the database
$sql = "SELECT * FROM contact_submissions WHERE is_deleted = 0";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/style.css">
    <title>Admin Dashboard</title>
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

    <?php
    // Display the success or error message if set
    if (isset($_SESSION['success_message'])) {
        echo "<p>{$_SESSION['success_message']}</p>";
        unset($_SESSION['success_message']); // Clear the session variable
    } elseif (isset($_SESSION['error_message'])) {
        echo "<p>{$_SESSION['error_message']}</p>";
        unset($_SESSION['error_message']); // Clear the session variable
    }

    // Display the form only if there are messages in the database
    if ($result->num_rows > 0) {
    ?>

    <form action="process_reply_delete.php" method="post">

        <?php
        while ($row = $result->fetch_assoc()) {
            $message_id = $row['id'];
            $customer_name = $row['name'];
            $customer_email = $row['email'];
            $customer_message = $row['message'];
            $admin_reply = isset($row['admin_reply']) ? $row['admin_reply'] : '';
        ?>

        <div>
            <input type='checkbox' name='selected_messages[]' value='<?php echo $message_id; ?>'>
            <p><strong>Customer Name:</strong> <?php echo $customer_name; ?></p>
            <p><strong>Customer Email:</strong> <?php echo $customer_email; ?></p>
            <p><strong>Customer Message:</strong><br><?php echo $customer_message; ?></p>

            <!-- Reply input -->
            <label for='reply_<?php echo $message_id; ?>'>Your Reply:</label>
            <textarea id='reply_<?php echo $message_id; ?>' name='replies[<?php echo $message_id; ?>]' rows='2'><?php echo $admin_reply; ?></textarea>

            <!-- Submit button for reply -->
            <button type="submit" name="replies_submit" value="1">Submit Reply</button>

            <!-- Delete button -->
            <button type="submit" name="deleted_messages" value="<?php echo $message_id; ?>">Delete</button>

            <hr>
        </div>

        <?php } // End while loop ?>

        <!-- Add a submit button for processing selected messages -->
        <button type="submit">Process Selected Messages</button>
    </form>

    <?php
    } else {
        echo "<p>No messages found in the database.</p>";
    }
    ?>



</body>
</html>

<?php

$conn->close();
?>
