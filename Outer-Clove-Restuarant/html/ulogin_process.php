<?php
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Add validation and hashing for passwords as needed

    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<script>alert('Login successful');</script>";
    } else {
        echo "<script>alert('Login unsuccessful');</script>";
    }

    $conn->close();
}
?>
