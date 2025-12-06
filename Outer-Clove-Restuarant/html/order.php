<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Form</title>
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
</head>
<body>

<h2>Order Form</h2>

<form id="orderForm" action="process_order.php" method="post">
    <!-- Customer Information -->
    <label for="customer_name">Customer Name:</label>
    <input type="text" id="customer_name" name="customer_name" required><br>

    <label for="customer_email">Email:</label>
    <input type="email" id="customer_email" name="customer_email" required><br>

    <!-- Order Details -->
    <h3>Menu</h3>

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

    <!-- Price of each dish (you can set your own prices) -->
    <input type="hidden" name="prices[Tomato Margherita Pizza]" value="10.99">
    <input type="hidden" name="prices[Mozzarella Margherita Pizza]" value="12.99">
    <!-- Add prices for other dishes -->

    <!-- Display total price -->
    <div id="totalPrice">Total: $0.00</div>

    <!-- Submit Button -->
    <input type="submit" value="Place Order">
</form>

<!-- JavaScript to update total price -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function() {
    $("input[name='dishes[]']").change(updateTotal);

    function updateTotal() {
        var total = 0.00;
        $("input[name='dishes[]']:checked").each(function() {
            var dishName = $(this).val();
            var quantity = $("#quantity").val();
            var price = $("input[name='prices[" + dishName + "]']").val();
            total += parseFloat(price) * parseInt(quantity);
        });

        // Display total
        $("#totalPrice").text("Total: $" + total.toFixed(2));
    }
});
</script>

</body>
</html>
