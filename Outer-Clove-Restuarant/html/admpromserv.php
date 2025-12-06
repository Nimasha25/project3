<?php
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission to add/update promotions and services
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_promotion'])) {
        $promotion_title = $_POST['promotion_title'];
        $promotion_description = $_POST['promotion_description'];

        $sql = "INSERT INTO promotions (title, description) VALUES ('$promotion_title', '$promotion_description')";
        executeQuery($sql, "Promotion added successfully.", "Error adding promotion.");
    } elseif (isset($_POST['add_service'])) {
        $service_name = $_POST['service_name'];
        $service_description = $_POST['service_description'];

        $sql = "INSERT INTO services (name, description) VALUES ('$service_name', '$service_description')";
        executeQuery($sql, "Service added successfully.", "Error adding service.");
    } elseif (isset($_POST['update_promotion'])) {
        $promotion_id = $_POST['promotion_id'];
        $promotion_title = $_POST['promotion_title'];
        $promotion_description = $_POST['promotion_description'];

        $sql = "UPDATE promotions SET title='$promotion_title', description='$promotion_description' WHERE id='$promotion_id'";
        executeQuery($sql, "Promotion updated successfully.", "Error updating promotion.");
    } elseif (isset($_POST['update_service'])) {
        $service_id = $_POST['service_id'];
        $service_name = $_POST['service_name'];
        $service_description = $_POST['service_description'];

        $sql = "UPDATE services SET name='$service_name', description='$service_description' WHERE id='$service_id'";
        executeQuery($sql, "Service updated successfully.", "Error updating service.");
    } elseif (isset($_POST['delete_promotion'])) {
        $promotion_id = $_POST['promotion_id'];

        $sql = "DELETE FROM promotions WHERE id='$promotion_id'";
        executeQuery($sql, "Promotion deleted successfully.", "Error deleting promotion.");
    } elseif (isset($_POST['delete_service'])) {
        $service_id = $_POST['service_id'];

        $sql = "DELETE FROM services WHERE id='$service_id'";
        executeQuery($sql, "Service deleted successfully.", "Error deleting service.");
    }
}

// Retrieve existing promotions and services
$promotions = fetchData("SELECT * FROM promotions");
$services = fetchData("SELECT * FROM services");

function executeQuery($sql, $successMessage, $errorMessage) {
    global $conn;
    if ($conn->query($sql) === TRUE) {
        echo $successMessage;
    } else {
        echo "Error: " . $errorMessage . "<br>" . $conn->error;
    }
}

function fetchData($sql) {
    global $conn;
    $result = $conn->query($sql);
    $data = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    return $data;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <!-- Add your styles and scripts here -->
</head>
<body>

    <h2>Manage Promotions</h2>

    <!-- Display existing promotions -->
    <?php foreach ($promotions as $promotion) : ?>
        <div>
            <h3><?php echo $promotion['title']; ?></h3>
            <p><?php echo $promotion['description']; ?></p>
            <form method="post" action="">
                <input type="hidden" name="promotion_id" value="<?php echo $promotion['id']; ?>">
                <input type="submit" name="delete_promotion" value="Delete">
            </form>
        </div>
    <?php endforeach; ?>

    <!-- Form to add/update promotion -->
    <form method="post" action="">
        <label for="promotion_title">Promotion Title:</label>
        <input type="text" name="promotion_title" required><br>

        <label for="promotion_description">Promotion Description:</label>
        <textarea name="promotion_description" required></textarea><br>

        <input type="submit" name="add_promotion" value="Add Promotion">
    </form>

    <h2>Manage Services</h2>

    <!-- Display existing services -->
    <?php foreach ($services as $service) : ?>
        <div>
            <h3><?php echo $service['name']; ?></h3>
            <p><?php echo $service['description']; ?></p>
            <form method="post" action="">
                <input type="hidden" name="service_id" value="<?php echo $service['id']; ?>">
                <input type="submit" name="delete_service" value="Delete">
            </form>
        </div>
    <?php endforeach; ?>

    <!-- Form to add/update service -->
    <form method="post" action="">
        <label for="service_name">Service Name:</label>
        <input type="text" name="service_name" required><br>

        <label for="service_description">Service Description:</label>
        <textarea name="service_description" required></textarea><br>

        <input type="submit" name="add_service" value="Add Service">
    </form>

    <?php $conn->close(); ?>

</body>
</html>
