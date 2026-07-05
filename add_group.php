<?php
include 'connect.php';
 // Start the session

// Check if the user is logged in
if (isset($_SESSION['id'])) {
    die("⚠ Error: You must be logged in to create a group.");
}
// echo "<pre>";
// print_r($_SESSION);
// echo "</pre>";
// exit;

$user_id = $_SESSION['user_id']; // Get user ID from session
$group_name = isset($_POST['group_name']) ? trim($_POST['group_name']) : '';

if (!empty($group_name)) {
    // Insert new group into the `groups` table
    $sql = "INSERT INTO `groups` (name, created_at) VALUES ('$group_name', '$user_id')";
    
    if (mysqli_query($conn, $sql)) {
        echo "✅ Group '$group_name' created successfully!";
    } else {
        echo "⚠ Error: " . mysqli_error($conn);
    }
} else {
    echo "⚠ Error: Group name is required.";
}

mysqli_close($conn);
?>