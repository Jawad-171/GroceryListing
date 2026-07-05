<?php
// Include the database connection file
include 'connect.php'; 

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data and escape special characters
    $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
    $quantity = (int)$_POST['quantity'];
    $user_id = 1; // For testing purposes, we are using user_id = 1 (replace with actual logged-in user ID)

    // Validate input
    if (!empty($item_name) && $quantity > 0) {
        // Insert item into the database
        $query = "INSERT INTO items (user_id, item_name, quantity) VALUES ($user_id, '$item_name', $quantity)";
        
        // Execute the query and check for success
        if (mysqli_query($conn, $query)) {
            echo "Item added successfully!";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Please fill in all fields correctly.";
    }
}

// Fetch all items for the logged-in user
$user_id = 1; // Assume the user ID is 1 (replace with actual user ID from session)
$query = "SELECT item_name, quantity, date_added FROM items WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);

// Check if any items exist for the user
// if (mysqli_num_rows($result) > 0) {
//     echo "<h3>Your Grocery Items:</h3>";
//     echo "<ul>";
//     while ($row = mysqli_fetch_assoc($result)) {
//         echo "<li>" . htmlspecialchars($row['item_name']) . " - " . $row['quantity'] . " (Added on: " . $row['date_added'] . ")</li>";
//     }
//     echo "</ul>";
// } else {
//     echo "No items found.";
// }
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Grocery Item</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.1); }
        h2 { text-align: center; color: #333; }
        input, button { padding: 10px; margin: 5px 0; width: 100%; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #218838; }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Item to Your Grocery List</h2>
    <form action="" method="POST">
        <input type="text" name="item_name" placeholder="Item Name" required>
        <input type="text" name="quantity" placeholder="Quantity" required>
        <button type="submit">Add Item</button>
    </form>
</div>

</body>
</html>
