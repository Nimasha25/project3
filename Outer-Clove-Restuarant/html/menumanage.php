<?php
// Database connection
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

// Check if form is submitted for adding or deleting menu items
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["add"])) {
        $name = $_POST["name"];
        $price = $_POST["price"];
        addMenuItem($conn, $name, $price);
    } elseif (isset($_POST["delete"])) {
        $id = $_POST["id"];
        deleteMenuItem($conn, $id);
    }
}

// Function to display menu items
function displayMenu($conn) {
    $sql = "SELECT * FROM menu_item";
    $result = $conn->query($sql);

    if ($result !== false && $result->num_rows > 0) {
        echo "<h2>Menu Items:</h2>";
        echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Price</th></tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row["id"] . "</td><td>" . $row["name"] . "</td><td>" . $row["price"] . "</td></tr>";
        }

        echo "</table>";
    } else {
        echo "No menu items found.";
    }
}

// Function to add a new menu item
function addMenuItem($conn, $name, $price) {
    $sql = "INSERT INTO menu_item (name, price) VALUES ('$name', '$price')";

    if ($conn->query($sql) === TRUE) {
        echo "Menu item added successfully!";
    } else {
        echo "Error adding menu item: " . $conn->error;
    }
}

// Function to delete a menu item
function deleteMenuItem($conn, $id) {
    $sql = "DELETE FROM menu_item WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Menu item deleted successfully!";
    } else {
        echo "Error deleting menu item: " . $conn->error;
    }
}

// Display existing menu items
displayMenu($conn);

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Menu</title>
</head>
<body>
    <h2>Add Menu Item:</h2>
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        Name: <input type="text" name="name" required><br>
        Price: <input type="number" name="price" required><br>
        <input type="submit" name="add" value="Add Menu Item">
    </form>

    <h2>Delete Menu Item:</h2>
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        ID: <input type="number" name="id" required><br>
        <input type="submit" name="delete" value="Delete Menu Item">
    </form>
</body>
</html>