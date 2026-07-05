<?php
include 'connect.php'; // Database connection

// Check if the user is logged in

if (!isset($_SESSION['name'])) {
    die("⚠ Error: You must be logged in to view this page.");
}

// Fetch all groups
$sql = "SELECT * FROM `groups`";
$result = mysqli_query($conn, $sql);

if (isset($_GET['id'])) {
    $group_id = $_GET['id'];
    $sql = "DELETE FROM `groups` WHERE id = '$group_id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: my_groups.php"); // Redirect after deletion
    } else {
        echo "Error deleting group: " . mysqli_error($conn);
    }
}

// Check if the query was successful
if (!$result) {
    die("⚠ Database Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Groups</title>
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
">
    <h2 style="display: flex; align-items: center; gap: 10px; text-align: center;">
        <img src="store.png" alt="Grocery Cart Icon" style="width: 40px; height: 40px;">
        Grocery List
    </h2>
    <ul style="list-style: none; padding: 0; margin-top: 20px;">
        <li style="padding: 10px;">
            <a href="index.php" style="color: white; text-decoration: none; display: block;">Home</a>
        </li>
       
        <li style="padding: 10px;">
            <a href="create_group.php" style="color: white; text-decoration: none; display: block;">Create groups</a>
        </li>
        <li style="padding: 10px;">
            <a href="join_group.php" style="color: white; text-decoration: none; display: block;">join groups</a>
        </li>
        <li style="padding: 10px;">
            <a href="add_item_group.php" style="color: white; text-decoration: none; display: block;">User add items</a>
        </li>
        <li style="padding: 10px;">
            <a href="logout.php" style="color: white; text-decoration: none; display: block;">Logout</a>
        </li>
    </ul>
    
</nav>

<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">

    <h2 style="text-align: center; color: #333;">All Groups</h2>

    <ul style="list-style: none; padding: 0; max-width: 600px; margin: auto;">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <li style="background: white; margin: 10px 0; padding: 15px; border-radius: 5px; box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1); display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong style="color: #007BFF;"><?php echo htmlspecialchars($row['name']); ?></strong> 
                    (ID: <span style="color: #555;"><?php echo htmlspecialchars($row['id']); ?></span>)
                </div>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
    <!-- Show Members Link -->
    <a href="show-members.php" class="show-members" data-group-id="1" 
       style="text-decoration: none; background-color: #28a745; color: white; padding: 5px 10px; 
              border-radius: 3px; display: inline-block;">
        Show Members
    </a>
    
    <div id="group-members-list"></div>
</div>


                    <!-- Update Button -->
                    <a href="update_group.php?id=<?php echo $row['id']; ?>" 
                    style="text-decoration: none; background-color: #007BFF; color: white; padding: 5px 10px; 
                            border-radius: 3px;">
                        Update
                    </a>

                    <!-- Delete Button -->
                    <a href="my_groups.php?id=<?php echo $row['id']; ?>" 
                    style="text-decoration: none; background-color: #FF3B3B; color: white; padding: 5px 10px; 
                            border-radius: 3px;"
                    onclick="return confirm('Are you sure you want to delete this group?');">
                        Delete
                    </a>
                </div>

            </li>
        <?php endwhile; ?>
    </ul>

</body>
</html>

<?php mysqli_close($conn); ?>
