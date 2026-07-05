<?php
include 'connect.php';

if (isset($_POST['update'])) {
    $group_id = $_POST['id'];
    $new_name = $_POST['name'];

    $sql = "UPDATE `groups` SET name='$new_name' WHERE id='$group_id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: my_groups.php");
        exit();
    } else {
        echo "Error updating group: " . mysqli_error($conn);
    }
}

// Check if 'id' is set in the URL
if (isset($_GET['id'])) {
    $group_id = $_GET['id'];
    $sql = "SELECT * FROM `groups` WHERE id='$group_id'";
    $result = mysqli_query($conn, $sql);
    
    // Fetch group details
    if ($result && mysqli_num_rows($result) > 0) {
        $group = mysqli_fetch_assoc($result);
    } else {
        die("⚠ Error: Group not found."); // Stop execution if no group is found
    }
} else {
    die("⚠ Error: No Group ID provided."); // Stop execution if no ID is passed
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Group</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">

    <h2 style="text-align: center; color: #333;">Update Group Name</h2>

    <form action="update_group.php" method="POST" 
          style="background: white; padding: 20px; max-width: 400px; margin: auto; border-radius: 5px; 
                 box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($group['id']); ?>">

        <label style="display: block; font-weight: bold; margin-bottom: 5px;">Group Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($group['name'] ?? ''); ?>" required
               style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;">

        <button type="submit" name="update" 
                style="background: #007BFF; color: white; padding: 10px 15px; border: none; 
                       border-radius: 5px; cursor: pointer; display: block; width: 100%;">
            Update
        </button>
    </form>

</body>
</html>

