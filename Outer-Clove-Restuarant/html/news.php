<?php
 $db_host = "localhost";
 $db_user = "customer";
 $db_password = "Res@1234clove";
 $db_name = "user_db";

 $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

 if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
 }

// Handle form submission to add news
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO news (title, content) VALUES ('$title', '$content')";

    if ($conn->query($sql) === TRUE) {
        echo "News added successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Retrieve existing news articles
$result = $conn->query("SELECT * FROM news ORDER BY created_at DESC");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clove News Updated</title>
    <style>
        body {
            background-image: url(../images/sparkle.jpg);
        }

        /* Add any additional styles for the head section here */
    </style>


    <!-- Add your head content here -->
</head>

<body>

    <h2>Manage News</h2>

    <!-- Display existing news articles -->
    <?php while ($row = $result->fetch_assoc()) : ?>
        <div>
            <h3><?php echo $row['title']; ?></h3>
            <p><?php echo $row['content']; ?></p>
            <small><?php echo $row['created_at']; ?></small>
        </div>
    <?php endwhile; ?>

    <!-- Form to add a new news article -->
    <form method="post" action="">
        <label for="title">Title:</label>
        <input type="text" name="title" required><br>

        <label for="content">Content:</label>
        <textarea name="content" required></textarea><br>

        <input type="submit" name="submit" value="Add News">
    </form>

    <?php $conn->close(); ?>

</body>

</html>
