<?php
// Establish a database connection (modify the parameters based on your setup)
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

// Function to display menu items
function displayMenu($conn) {
    $sql = "SELECT * FROM menu_item";
    $result = $conn->query($sql);

    if ($result !== false && $result->num_rows > 0) {
        echo "<h2>Menu Items:</h2>";
        echo "<div id='menu-items'>";
        while ($row = $result->fetch_assoc()) {
            echo "<div class='menu-item' data-category='{$row['category']}' data-cuisine='{$row['cuisine']}'>";
            echo "<img src='{$row['image']}' alt='{$row['name']}'>";
            echo "<h3>{$row['name']}</h3>";
            echo "<p>{$row['description']}</p>";
            echo "</div>";
        }
        echo "</div>";
    } else {
        echo "No menu items found.";
    }
}


// Handle form submission for searching by name
if (isset($_POST['search'])) {
    $searchTerm = $_POST['search_term'];

    // Perform the search in the database
    $sql = "SELECT * FROM menu_items WHERE name LIKE '%$searchTerm%'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<h2>Search Results</h2>";
        while ($row = $result->fetch_assoc()) {
            // Display the search results
            echo "<div class='search-result'>";
            echo "<img src='{$row['image']}' alt='{$row['name']}'>";
            echo "<h3>{$row['name']}</h3>";
            echo "<p>{$row['description']}</p>";
            echo "</div>";
        }

        // Store the search data in your database (assuming you have a table for this purpose)
        $searchedData = mysqli_real_escape_string($conn, $searchTerm);
        $insertSql = "INSERT INTO search_history (search_term) VALUES ('$searchedData')";
        $conn->query($insertSql);
    } else {
        echo "<p>No results found for '{$searchTerm}'.</p>";
    }
}

// Close the database connection
$conn->close();
?>

<?php
// Establish a database connection (modify the parameters based on your setup)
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
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/layout.css">
   
    
    <link rel="stylesheet" href="../css/menu.css">
  
 
    <!-- Link to your CSS file for styling -->
    <title>Menus and Specials - The Outer Clove Restaurant</title>

    <style>
    /* Add this style for a zoom effect on image hover */
    .menu-item img:hover {
        transform: scale(1.1); /* Adjust the scale factor as needed */
        transition: transform 0.3s ease-in-out; /* Add a smooth transition effect */
    }

    /* Add this style for animation on text in the menu item */
    .menu-item h3,
    .menu-item p {
        transition: color 0.3s ease-in-out; /* Add a smooth transition effect on text color change */
    }

    /* Add this style for changing text color on hover */
    .menu-item:hover h3,
    .menu-item:hover p {
        color: #e91e63; /* Change the text color on hover to pink or your preferred color */
    }

    body {
        background-image: url(../images/menuback.jpg);
        /* Add any other body styles as needed */
    }

    #menu-items {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
    }

    .menu-item {
        width: calc(48% - 10px); /* Adjust the width and margin as needed */
        margin: 5px;
        box-sizing: border-box;
        position: relative;
        background-color: #ffc0cb; /* Light pink background color */
        padding: 10px; /* Adjust padding as needed */
        border: 2px solid #e91e63; /* Border color (pink) */
        border-radius: 8px; /* Optional: add rounded corners */
    }

    .menu-item img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 5px; /* Optional: add rounded corners for the image */
    }

    .menu-item h3,
    .menu-item p {
        margin: 0;
        color: #333; /* Text color */
    }

   
    /* Add the following styles to your existing CSS */

    #search-form {
        background-color: white; /* Set the background color of the search form to white */
        padding: 20px; /* Adjust padding as needed */
        border-radius: 8px; /* Optional: add rounded corners */
        margin-bottom: 20px; /* Optional: add margin to separate from other sections */
    }

    #search-form label {
        display: block;
        margin-bottom: 10px;
    }

    #search-term {
        width: 80%; /* Adjust the width of the input field as needed */
        padding: 10px; /* Adjust padding as needed */
        box-sizing: border-box;
    }

    button[type="submit"] {
        background-color: #e91e63; /* Button background color (pink) */
        color: #fff; /* Button text color */
        padding: 10px 20px; /* Adjust padding as needed */
        border: none;
        border-radius: 5px; /* Optional: add rounded corners */
        cursor: pointer;
    }

    /* Add a class for the arrow */
    .arrow-icon {
        cursor: pointer;
    }

    /* Animation for moving the picture */
    .menu-item img {
        transition: transform 0.3s ease-in-out; /* Add a smooth transition effect */
    }

    /* Add a class for the arrow clicked state */
    .arrow-clicked .menu-item img {
        transform: translateX(50px); /* Move the picture to the right when the arrow is clicked */
    }
</style>

</head>

<body>

    <nav>
        <ul>
               
            
            <li><a href="../html/home.htm">Home</a></li>
            <li><a href="../html/aboutus.htm">About</a></li>
            <li><a href="meal.php">Order</a></li>
            <li><a href="../html/contactc.htm">Contact</a></li>
            <li><a href="../html/reservation.php">Reservation</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="../html/offers.htm">Explore More Offers</a></li>
            <li><a href="uregister.php">Register</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <div class="container">

        <!-- Search Form -->
        <section id="search-form">
            <h2>Search Menu Items</h2>
            <form action="search.php" method="post">
                <label for="search-term">Search by Name:</label>
                <input type="text" id="search-term" name="search_term" required>
                <button type="submit" name="search">Search</button>
            </form>
        </section>
 <!-- Menu Categories -->
 <section id="menu-categories">
            <h2>Menu Categories</h2>
            <ul>
                <li><a href="#appetizers">Appetizers</a></li>
                <li><a href="#entrees">Entrees</a></li>
                <li><a href="#desserts">Desserts</a></li>
            </ul>
        </section>

        <!-- Daily Specials -->
        <section id="daily-specials">
            <h2>Daily Specials</h2>
            <p>Check out our highlighted dishes for today!</p>
            <!-- Add dynamic content for daily specials here -->
        </section>
             <!-- Menu Items with Images -->
<section id="menu-items">
    <!-- Vegetarian Items -->
    <!-- Menu Item 1 -->
    <div class="menu-item" data-category="appetizers" data-cuisine="italian" data-dietary="vegetarian">
        <img src="../images/capresesalad.jpg" alt="Caprese Salad">
        <h3>Caprese Salad</h3>
        <p>Fresh mozzarella, tomatoes, and basil drizzled with balsamic glaze.</p>
    </div>

    <!-- Menu Item 2 -->
    <div class="menu-item" data-category="entrees" data-cuisine="asian" data-dietary="vegetarian">
        <img src="../images/vegetablestirfry.jpg" alt="Vegetable Stir Fry">
        <h3>Vegetable Stir Fry</h3>
        <p>Mixed vegetables stir-fried to perfection in a savory sauce.</p>
    </div>

    <!-- Non-Vegetarian Items -->
    <!-- Menu Item 3 -->
    <div class="menu-item" data-category="entrees" data-cuisine="italian" data-dietary="non-vegetarian">
        <img src="../images/chickenalfredo.jpg" alt="Chicken Alfredo">
        <h3>Chicken Alfredo</h3>
        <p>Creamy Alfredo pasta with grilled chicken strips.</p>
    </div>

    <!-- Menu Item 4 -->
    <div class="menu-item" data-category="appetizers" data-cuisine="asian" data-dietary="non-vegetarian">
        <img src="../images/shrimpdump.jpg" alt="Shrimp Dumplings">
        <h3>Shrimp Dumplings</h3>
        <p>Delicious shrimp dumplings served with soy dipping sauce.</p>
    </div>

    <!-- Menu Item 5 -->
    <div class="menu-item" data-category="desserts" data-cuisine="italian" data-dietary="vegetarian">
        <img src="../images/chocotira.jpg" alt="Chocolate Tiramisu">
        <h3>Chocolate Tiramisu</h3>
        <p>Decadent chocolate-flavored tiramisu with layers of creamy goodness.</p>
    </div>

    <!-- Menu Item 6 -->
    <div class="menu-item" data-category="entrees" data-cuisine="asian" data-dietary="non-vegetarian">
        <img src="../images/teriyaki.jpg" alt="Teriyaki Salmon">
        <h3>Teriyaki Salmon</h3>
        <p>Grilled teriyaki-glazed salmon fillet served with steamed rice.</p>
    </div>

     <!-- Menu Item 7 -->
     <div class="menu-item" data-category="appetizers" data-cuisine="italian">
                    <img src="../images/takeoutpin.jpg" alt="Bruschetta">
                    <h3>Bruschetta</h3>
                    <p>Classic Italian appetizer with tomatoes, basil, and garlic.</p>
                </div>
            
                <!-- Menu Item 8 -->
                <div class="menu-item" data-category="entrees" data-cuisine="asian">
                    <img src="../images/sushi.jpg" alt="Sushi">
                    <h3>Sushi Platter</h3>
                    <p>Fresh and delicious assorted sushi rolls.</p>
                </div>
            
                <!-- Add more menu items with different categories and cuisines -->
                <!-- Menu Item 9 -->
                <div class="menu-item" data-category="desserts" data-cuisine="italian">
                    <img src="../images/bread.jpg" alt="Tiramisu">
                    <h3>Tiramisu</h3>
                    <p>Classic Italian dessert with layers of coffee-soaked ladyfingers and mascarpone cream.</p>
                </div>
            
                <!-- Menu Item 10 -->
                <div class="menu-item" data-category="appetizers" data-cuisine="asian">
                    <img src="../images/springroll.jpg" alt="Spring Rolls">
                    <h3>Spring Rolls</h3>
                    <p>Crispy Asian spring rolls with a savory filling.</p>
                </div>
            </section>

        <!-- Filters for Dietary Preferences and Cuisine Types -->
        <section id="filters">
            <h2>Filters</h2>
            <form action="search.php" method="post">
                <label for="dietary-preference">Dietary Preference:</label>
                <select id="dietary-preference" name="dietary_preference">
                    <option value="all">All</option>
                    <option value="vegetarian">Vegetarian</option>
                    <option value="vegan">Vegan</option>
                </select>

                <label for="cuisine-type">Cuisine Type:</label>
                <select id="cuisine-type" name="cuisine_type">
                    <option value="all">All</option>
                    <option value="italian">Italian</option>
                    <option value="asian">Asian</option>
                    <!-- Add more cuisine types as needed -->
                </select>
                <button type="submit" name="submit">Search</button>
            </form>
        </section>

    </div>

    <!-- Scripts -->
    <script src="script.js"></script> <!-- Link to your JavaScript file for additional functionality -->

</body>

</html>
