<?php
// Start session

include 'connect.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['user_id'])) { 
    die("⚠ Error: You must be logged in to join a group.");
}

$user_id = $_SESSION['user_id']; // Get correct user ID
$group_id = isset($_POST['group_id']) ? trim($_POST['group_id']) : '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!empty($group_id)) {
        // Fix: Correct SQL syntax with `?`
        $checkGroup = "SELECT id FROM `groups` WHERE id = ?";
        $stmt = mysqli_prepare($conn, $checkGroup);
        mysqli_stmt_bind_param($stmt, "i", $group_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            $sql = "INSERT INTO group_members (user_id, group_id) VALUES (?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ii", $user_id, $group_id);

            if (mysqli_stmt_execute($stmt)) {
                echo "✅ Successfully joined the group!";
            } else {
                echo "❌ Error: " . mysqli_error($conn);
            }
        } else {
            echo "❌ Error: Group ID does not exist.";
        }
    } else {
        echo "❌ Error: Group ID is missing.";
    }
}

mysqli_close($conn);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Group</title>
</head>
<nav style="
    width: 250px;
    height: 100vh;
    background: #2c3e50;
    color: white;
    padding: 20px;
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    text-align: left;
">
    <h2 style="display: flex; align-items: left; gap: 10px; text-align: center;">
        <img src="store.png" alt="Grocery Cart Icon" style="width: 40px; height: 40px;">
        Grocery List
    </h2>
    <ul style="list-style: none; padding: 0; margin-top: 20px;">
        <li style="padding: 10px;">
            <a href="index.php" style="color: white; text-decoration: none; display: block;">Home</a>
        </li>
        <li style="padding: 10px;">
            <a href="my_groups.php" style="color: white; text-decoration: none; display">Group</a>
            </li>
       
        <li style="padding: 10px;">
            <a href="create_group.php" style="color: white; text-decoration: none; display: block;">Create groups</a>
        </li>
        <li style="padding: 10px;">
            <a href="join_group.php" style="color: white; text-decoration: none; display: block;">join groups</a>
        </li>

        <li style="padding: 10px;">
            <a href="logout.php" style="color: white; text-decoration: none; display: block;">Logout</a>
        </li>
    </ul>
    
</nav>

<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px;">

    <h2 style="color: #333;">Join a Group</h2>
    
    <form action="join_group.php" method="POST" style="background: #f9f9f9; padding: 20px; display: inline-block; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <label for="group_id" style="font-size: 16px; font-weight: bold;">Enter Group ID:</label>
        <br><br>
        <input type="text" name="group_id" id="group_id" required 
               style="padding: 10px; width: 200px; border: 1px solid #ccc; border-radius: 5px;">
        <br><br>
        <button type="submit" 
                style="background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">
            Join Group
        </button>
    </form>

</body>
</html>









