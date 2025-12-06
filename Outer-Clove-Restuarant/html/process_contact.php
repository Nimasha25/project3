<?php
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST["name"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $message = $conn->real_escape_string($_POST["message"]);

    //prepare and execute SQL statement

    $sql = "INSERT INTO contact_submissions (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Your message has been stored successfully. We will get back to you soon!</p>";
    } else {
        echo "<p>Oops! Something went wrong, and we couldn't store your message. Please try again later.</p>";
    }
} else {
    // Redirect if accessed directly
    header("Location:thank_you.php");
    exit();
}

$conn->close();
?>
