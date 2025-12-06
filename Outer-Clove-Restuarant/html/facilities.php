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

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["add_facility"])) {
        // Add new facility
        $facility_name = $_POST['facility_name'];
        $description = $_POST['description'];

        $sql = "INSERT INTO facilities (facility_name, description) VALUES ('$facility_name', '$description')";
        if ($conn->query($sql) === TRUE) {
            echo "Facility added successfully";
        } else {
            echo "Error adding facility: " . $conn->error;
        }
    } elseif (isset($_POST["update_facility"])) {
        // Update existing facility
        $facility_id = $_POST['facility_id'];
        $facility_name = $_POST['facility_name'];
        $description = $_POST['description'];

        $sql = "UPDATE facilities SET facility_name='$facility_name', description='$description' WHERE id=$facility_id";
        if ($conn->query($sql) === TRUE) {
            echo "Facility updated successfully";
        } else {
            echo "Error updating facility: " . $conn->error;
        }
    } elseif (isset($_POST["delete_facility"])) {
        // Delete facility
        $facility_id = $_POST['facility_id'];

        $sql = "DELETE FROM facilities WHERE id=$facility_id";
        if ($conn->query($sql) === TRUE) {
            echo "Facility deleted successfully";
        } else {
            echo "Error deleting facility: " . $conn->error;
        }
    }
}

// Fetch facilities
$sql = "SELECT * FROM facilities";
$result = $conn->query($sql);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <!-- Add your CSS styles here -->
</head>
<body>
    <h1>Admin Panel</h1>

    <h2>Add/Update Facility</h2>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <input type="hidden" name="facility_id" value="">
        <label for="facility_name">Facility Name:</label>
        <input type="text" id="facility_name" name="facility_name" required>
        <br>
        <label for="description">Description:</label>
        <textarea id="description" name="description" required></textarea>
        <br>
        <button type="submit" name="add_facility">Add Facility</button>
        <button type="submit" name="update_facility">Update Facility</button>
    </form>

    <h2>Facilities</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Facility Name</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
        <?php
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['facility_name']}</td>";
            echo "<td>{$row['description']}</td>";
            echo "<td>
                    <form action='{$_SERVER["PHP_SELF"]}' method='POST'>
                        <input type='hidden' name='facility_id' value='{$row["id"]}'>
                        <input type='hidden' name='facility_name' value='{$row["facility_name"]}'>
                        <input type='hidden' name='description' value='{$row["description"]}'>
                        <button type='submit' name='update_facility'>Update</button>
                        <button type='submit' name='delete_facility'>Delete</button>
                    </form>
                  </td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>
