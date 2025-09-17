<?php
session_start(); // Start or resume session

// Check if user is logged in and retrieve user ID
if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];

    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "dineoncampus";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Query to fetch cart items for the logged-in user
    $sql = "SELECT c.id, c.item_id, c.category, c.quantity, c.price, i.name, i.image
            FROM cart c
            LEFT JOIN items i ON c.item_id = i.id
            WHERE c.user_id = ?";

    // Prepare and bind the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are items in the cart
    if ($result->num_rows > 0) {
        // Output data of each row
        while($row = $result->fetch_assoc()) {
            echo '<div class="cart-item">';
            echo '<img src="images/' . $row["image"] . '" alt="' . $row["name"] . '">';
            echo '<h2>' . $row["name"] . '</h2>';
            echo '<p>Category: ' . $row["category"] . '</p>';
            echo '<p>Quantity: ' . $row["quantity"] . '</p>';
            echo '<p>Price: $' . $row["price"] . '</p>';
            echo '<button onclick="removeFromCart(' . $row["id"] . ')">Remove</button>';
            echo '</div>';
        }
    } else {
        echo '<p>Your cart is empty.</p>';
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
} else {
    // User not logged in, handle accordingly
    echo '<p>Please log in to view your cart.</p>';
}
?>
