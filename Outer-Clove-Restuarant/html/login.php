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
  
    <title>Log in</title>

    <style>
    body {
        background-image: url(../images/logingdh.jpg); /* Replace with your background image */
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
    <form method="post" action="login.php">
    <h1>Login</h1>
    <div class="textBoxdiv">
        <input type="text" placeholder="username" name="username"> 
    </div>
    <div class="textBoxdiv">
        <input type="password" placeholder="password" name="password"> 
    </div>
    <input type="submit" value="login" class="loginBtn" name="login_Btn"> 
    <div class="signup">
      Don't have an account ?
   
    <a href="admin_dashboard.php">signup</a>
</div>
</form>
</body>
</html>


<?php
$db_host = "localhost";
$db_user = "customer";
$db_password = "Res@1234clove";
$db_name = "user_db";

$conn = new mysqli($db_host, $db_user, $db_password, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_POST['login_Btn']))
{
    $username=$_POST['username'];
    $password=$_POST['password'];
    $sql="SELECT * FROM user_db.logindetails WHERE username = '$username'";
    $result = mysqli_query($conn,$sql);
    while ($row = mysqli_fetch_assoc($result))
    {
        $resultPassword = $row['password'];
        if($password == $resultPassword)
        {
            header('Location:admin_dashboard.php');
            
        }else{
            echo "<script>
            alert('Login unsuccessfull');
            <?script>";

            
            echo "<script>
            alert('Login successful');
            window.location.href = 'thank_you.php';
            </script>";
        }
        exit();
    }
}


?>