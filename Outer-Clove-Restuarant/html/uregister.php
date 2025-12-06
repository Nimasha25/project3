<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/layout.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/reservation.css">
    <link rel="stylesheet" href="../css/menu.css">
    <link rel="stylesheet" href="../css/about.css">
    <link rel="stylesheet" href="../css/ordertypes.css">
    <link rel="stylesheet" href="../css/gallery.css">
    <link rel="stylesheet" href="../css/user.css">
    <title>User Registration</title>

    <style>
    body {
        background-image: url('../images/sparkle.jpg'); /* Replace with your background image */
    }

    form {
        max-width: 400px;
        margin: 50px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    input[type="submit"] {
        background-color: #e91e63;
        color: #fff;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #d81b5f;
    }

    p {
        text-align: center;
        margin-top: 20px;
    }

    a {
        color: #e91e63;
    }
</style>

</head>
<body>
    <form method="post" action="uregister_process.php">
        <input type="text" name="name" required placeholder="Enter your name">
        <input type="email" name="email" required placeholder="Enter your email">
        <input type="password" name="password" required placeholder="Enter your password">
        <input type="password" name="cpassword" required placeholder="Confirm your password">
     
        <input type="submit" name="submit" value="Register Now" class="form-btn">
        <p>Already have an account? <a href="ulogin.php">Login now</a></p>
       
    </form>
</body>
</html>
