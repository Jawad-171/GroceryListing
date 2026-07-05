<?php

include 'connect.php';

if (!isset($_SESSION['user_id'])) {
    die("⚠ Error: You must be logged in.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $group_id = isset($_POST['group_id']) ? intval($_POST['group_id']) : 0;
    $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;

    if ($group_id > 0 && $user_id > 0) {
        // Check if user already in group
        $check = "SELECT * FROM group_members WHERE group_id = ? AND user_id = ?";
        $stmt = $conn->prepare($check);
        $stmt->bind_param("ii", $group_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 0) {
            // Insert new member
            $insert = "INSERT INTO group_members (group_id, user_id) VALUES (?, ?)";
            $stmt = $conn->prepare($insert);
            $stmt->bind_param("ii", $group_id, $user_id);

            if ($stmt->execute()) {
                echo "✅ Member added successfully!";
            } else {
                echo "❌ Error: " . $conn->error;
            }
        } else {
            echo "⚠ User is already in the group!";
        }
    } else {
        echo "❌ Invalid input.";
    }
}

$conn->close();
?>
