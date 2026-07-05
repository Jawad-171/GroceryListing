<?php 
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Make sure both fields are present
    if (!isset($_POST['user_id']) || !isset($_POST['group_id'])) {
        die("Missing required POST data.");
    }

    $user_id = (int)$_POST['user_id'];
    $group_id = (int)$_POST['group_id'];

    if ($user_id > 0 && $group_id > 0) {
        // Delete based on user_id and group_id
        $query = "DELETE FROM group_members WHERE user_id = $user_id AND group_id = $group_id";

        if (mysqli_query($conn, $query)) {
            header("Location: show-members.php?group_id=$group_id");
            exit;
        } else {
            echo "Error removing member: " . mysqli_error($conn);
        }
    } else {
        echo "Invalid user or group ID.";
    }
} else {
    echo "Invalid request method.";
}
?>
