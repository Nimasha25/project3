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
    
    <title>Admin Dashboard</title>

    <style>
    body {
        background-color: #f5f5f5;
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
       
     background-image: url(../images/logingdh.jpg);
background-size: cover;
    


    }

    h1, h2, h3 {
        color:whitesmoke;
        text-align: center;
    }

    h2 {
        margin-top: 10px;
    }

    ul {
        list-style: none;
        padding: 0;
        margin: 20px 0;
        text-align: center;
    }

    li {
        display: inline-block;
        margin-right: 20px;
    }

    a {
        text-decoration: none;
        color: white;
        font-weight: bold;
        font-size: 16px;
        transition: color 0.3s;
    }

    a:hover {
        color: blue;
    }

    /* Add uncommon styling for different sections */
    /* For example, let's style the admin tasks section */
    .admin-tasks {
        background-color: #fff;
        padding: 20px;
        margin: 20px auto;
        max-width: 800px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .admin-tasks h3 {
        color: white;
        margin-bottom: 10px;
    }

    .admin-tasks ul {
        text-align: left;
    }

    .admin-tasks li {
        display: block;
        margin-bottom: 10px;
    }
</style>


</head>
<body>
    <h1>Welcome to the Admin Dashboard!</h1>
    <h2>Thank You for Logging In! You are successfully logged in.</h2>

    <!-- Links and Options for Admin Tasks -->
    <h3>Admin Tasks:</h3>
    <ul>

    <li><a href="admin_dashboard.php"> Admin Home</a></li>
        <li><a href="admpromserv.php">Manage Promotions/Services</a></li>
        
        
        <li><a href="menumanage.php">Manage Menus</a></li>
        
        <li><a href="search.php">Search Availability</a></li>
        <li><a href="view-reservations.php">View Reservations placed</a></li> 
        <li><a href="adminreservationview.php">Cancel Reservations</a></li>
        <li><a href="update.php">Update Reservations</a></li>
        <li><a href="orcancel.php">View Orders and cancelations</a></li>
        <li><a href="process_reply.php">Manage Feedback </a></li>
        <li><a href="news.php">News Update</a></li>
        <li><a href="../html/home.htm">Outer Clove Web-Page</a></li>
        <li><a href="user_management.php">Manage Users</a></li>
        <li><a href="facilities.php">Manage Facilities</a></li>
    </ul>

    <!-- Add more content as needed -->
</body>
</html>
  