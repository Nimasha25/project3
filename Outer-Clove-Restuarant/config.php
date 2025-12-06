

<?php
$hostname = "localhost";
$username = "customer";
$password = "Res@1234clove";
$database = "user_db";
$conn = mysqli_connect($hostname, $username, $password, $database);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
