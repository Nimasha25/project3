<?php
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to add a user
function addUser($username, $password, $userType) {
    global $conn;

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, user_type) VALUES ('$username', '$hashedPassword', '$userType')";

    if ($conn->query($sql) === TRUE) {
        echo "User added successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Function to delete a user
function deleteUser($userId) {
    global $conn;

    $sql = "DELETE FROM users WHERE id = $userId";

    if ($conn->query($sql) === TRUE) {
        echo "User deleted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Handle form submissions
if (isset($_POST['addUser'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $userType = $_POST['userType'];

    addUser($username, $password, $userType);
}

if (isset($_POST['deleteUser'])) {
    $userId = $_POST['userId'];

    deleteUser($userId);
}

// Retrieve and display users
$result = $conn->query("SELECT * FROM users");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
</head>
<body>
    <h2>User Management</h2>

    <!-- Add User Form -->
    <form method="post">
        <label for="username">Username:</label>
        <input type="text" name="username" required>

        <label for="password">Password:</label>
        <input type="password" name="password" required>

        <label for="userType">User Type:</label>
        <select name="userType">
            <option value="admin">Admin</option>
            <option value="staff">Staff</option>
            <option value="customer">Customer</option>
        </select>

        <button type="submit" name="addUser">Add User</button>
    </form>

    <!-- Delete User Form -->
    <form method="post">
        <label for="userId">User ID to Delete:</label>
        <input type="number" name="userId" required>

        <button type="submit" name="deleteUser">Delete User</button>
    </form>

    <!-- Display Users -->
    <h3>Current Users</h3>
    <ul>
        <?php while ($row = $result->fetch_assoc()) : ?>
            <li>
                <?= isset($row['id']) ? $row['id'] : 'N/A'; ?> -
                <?= isset($row['username']) ? $row['username'] : 'N/A'; ?>
                (<?= isset($row['user_type']) ? $row['user_type'] : 'N/A'; ?>)
            </li>
        <?php endwhile; ?>
    </ul>

</body>
</html>
