<!DOCTYPE html>
<html>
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
    <title>Meal Order Form</title>
 <style>
    body{
        background-image: url(../images/sparkle.jpg);
        background-size: cover;
    }
    form:hover {
        background-color: #f0f0f0;
        transition: background-color 0.3s ease-in-out;
    }

    nav a:hover {
        color: #ffeb3b; /* Change to your preferred hover color */
    }
    </style>

    <script>
        // Function to calculate the total price based on selected dishes and quantities
        function calculateTotal() {
            var totalPrice = 0;
            var checkboxes = document.getElementsByName("dishes[]");
            var quantity = document.getElementById("quantity").value;

            for (var i = 0; i < checkboxes.length; i++) {
                if (checkboxes[i].checked) {
                    var dishName = checkboxes[i].value;
                    var price = parseFloat(document.getElementsByName("prices[" + dishName + "]")[0].value);
                    totalPrice += price;
                }
            }

            totalPrice *= quantity;

            // Update the total price display
            document.getElementById("totalPrice").innerHTML = "Total: $" + totalPrice.toFixed(2);
        }
    </script>
</head>
<body>
<header>
        <h1>Welcome to The Outer Clove</h1>
        <div id="top"></div>
        <nav>
            <ul>
                <li><a href="../html/home.htm">Home</a></li>
                <li><a href="../html/aboutus.htm">About</a></li>
                <li><a href="meal.php">Order</a></li>
                <li><a href="../html/contactc.htm">Contact</a></li>
                <li><a href="../html/reservation.php">Reservation</a></li>
                <li><a href="../html/menu.htm">Menu</a></li>
                <li><a href="../html/offers.htm">Explore More Offers</a></li>
                <li><a href="ulogin.php">Sign Up </a></li>
               
                

            </ul>
        </nav>
    </header>

    <h2>Place Your Meal Order</h2>




    <?php
    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get form data
        $dishes = isset($_POST["dishes"]) ? $_POST["dishes"] : [];
        $quantity = $_POST["quantity"];
        $orderDate = $_POST["order_date"];
        $customerName = $_POST["customer_name"];
        $email = $_POST["email"];

        // Validate and sanitize input (you can add more validation)
        $quantity = intval($quantity);
        $orderDate = htmlspecialchars($orderDate);
        $customerName = htmlspecialchars($customerName);
        $email = filter_var($email, FILTER_VALIDATE_EMAIL);

        // If validation passes, insert into the database
        if ($quantity && $orderDate && $customerName && $email) {
            // Database connection parameters
            $db_host = "localhost";
            $db_user = "customer";
            $db_password = "Res@1234clove";
            $db_name = "user_db";
    
            $conn = new mysqli($db_host, $db_user, $db_password, $db_name);
    
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Insert data into the database
            foreach ($dishes as $dish) {
                $dish = htmlspecialchars($dish);
                $price = floatval($_POST["prices"][$dish]);
                $sql = "INSERT INTO orders (dish, quantity, order_date, price, customer_name, email) VALUES ('$dish', $quantity, '$orderDate', $price, '$customerName', '$email')";
                if ($conn->query($sql) !== TRUE) {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                    break; // Exit loop on error
                }
            }

            echo "Order placed successfully!";

            // Close connection
            $conn->close();
            
        } else {
            echo "Invalid input. Please check your details.";
        }
    }
    ?>

    <form method="post" action="" oninput="calculateTotal()">
        <!-- Pizza Selection -->
        <label>Pizza:</label><br>
        <input type="checkbox" name="dishes[]" value="Tomato Margherita Pizza"> Tomato Margherita Pizza<br>
        <input type="checkbox" name="dishes[]" value="Mozzarella Margherita Pizza"> Mozzarella Margherita Pizza<br>
        <input type="checkbox" name="dishes[]" value="Sausage Margherita Pizza"> Sausage Margherita Pizza<br>

        <!-- Formaggi Selection -->
        <label>Formaggi:</label><br>
        <input type="checkbox" name="dishes[]" value="Italian Formaggi"> Italian Formaggi<br>
        <input type="checkbox" name="dishes[]" value="Parmigiano Formaggi"> Parmigiano Formaggi<br>
        <input type="checkbox" name="dishes[]" value="Pecorino Formaggi"> Pecorino Formaggi<br>

        <!-- Chicken Selection -->
        <label>Chicken:</label><br>
        <input type="checkbox" name="dishes[]" value="Layer Nuggets Chicken"> Layer Nuggets Chicken<br>
        <input type="checkbox" name="dishes[]" value="Chicken Wings"> Chicken Wings<br>

        <!-- Rice Selection -->
        <label>Rice:</label><br>
        <input type="checkbox" name="dishes[]" value="Prawn Rice"> Prawn Rice<br>
        <input type="checkbox" name="dishes[]" value="Fried Rice"> Fried Rice<br>
        <input type="checkbox" name="dishes[]" value="Seafood Rice"> Seafood Rice<br>

        <!-- Noodle Selection -->
        <label>Noodle:</label><br>
        <input type="checkbox" name="dishes[]" value="Thai Noodle"> Thai Noodle<br>
        <input type="checkbox" name="dishes[]" value="Ramen Noodle"> Ramen Noodle<br>
        <input type="checkbox" name="dishes[]" value="Chicken Mixed Pasta"> Chicken Mixed Pasta<br>

        <!-- Smoothie Selection -->
        <label>Smoothie:</label><br>
        <input type="checkbox" name="dishes[]" value="Strawberry Smoothie"> Strawberry Smoothie<br>
        <input type="checkbox" name="dishes[]" value="Apple Smoothie"> Apple Smoothie<br>
        <input type="checkbox" name="dishes[]" value="Pineapple Smoothie"> Pineapple Smoothie<br>

        <!-- Quantity and Order Date -->
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" name="quantity" required><br>

        <label for="order_date">Order Date:</label>
        <input type="date" id="order_date" name="order_date" required><br>

        <!-- Customer Name and Email -->
        <label for="customer_name">Customer Name:</label>
        <input type="text" id="customer_name" name="customer_name" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <!-- Price of each dish (you can set your own prices) -->
        <input type="hidden" name="prices[Tomato Margherita Pizza]" value="10.99">
        <input type="hidden" name="prices[Mozzarella Margherita Pizza]" value="12.99">
        <input type="hidden" name="prices[Sausage Margherita Pizza]" value="14.99">
        <input type="hidden" name="prices[Italian Formaggi]" value="8.99">
        <input type="hidden" name="prices[Parmigiano Formaggi]" value="9.99">
        <input type="hidden" name="prices[Pecorino Formaggi]" value="11.99">
        <input type="hidden" name="prices[Layer Nuggets Chicken]" value="9.99">
        <input type="hidden" name="prices[Chicken Wings]" value="8.99">
        <input type="hidden" name="prices[Prawn Rice]" value="13.99">
        <input type="hidden" name="prices[Fried Rice]" value="11.99">
        <input type="hidden" name="prices[Seafood Rice]" value="15.99">
        <input type="hidden" name="prices[Thai Noodle]" value="10.99">
        <input type="hidden" name="prices[Ramen Noodle]" value="12.99">
        <input type="hidden" name="prices[Chicken Mixed Pasta]" value="14.99">
        <input type="hidden" name="prices[Strawberry Smoothie]" value="5.99">
        <input type="hidden" name="prices[Apple Smoothie]" value="4.99">
        <input type="hidden" name="prices[Pineapple Smoothie]" value="6.99">

        <!-- Display total price -->
        <div id="totalPrice">Total: $0.00</div>

        <!-- Submit Button -->
        <input type="submit" value="Place Order">
    </form>
</body>
</html>
