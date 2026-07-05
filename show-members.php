<?php


// Include database connection
include 'connect.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("⚠ Error: You must be logged in.");
}



// Get group ID from URL
$group_id = isset($_GET['group_id']) ? intval($_GET['group_id']) : 2;

// Debug: Check if group_id is passed
// echo "Debug: Group ID = " . $group_id . "<br>";

// Fetch group members
$members = [];
if ($group_id > 0) {
    $query = "SELECT users.id, users.name 
              FROM users 
              INNER JOIN group_members ON users.id = group_members.user_id 
              WHERE group_members.group_id = $group_id";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("❌ Query Failed: " . mysqli_error($conn));
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $members[] = $row;
    }
}
// Dummy data for group members (replace with DB query)


// Fetch all grocery items from DB
$user_id = 1; // For testing
$item_query = "SELECT item_name, quantity, date_added FROM items WHERE user_id = $user_id";
$item_result = mysqli_query($conn, $item_query);

$items = [];
if ($item_result && mysqli_num_rows($item_result) > 0) {
    while ($row = mysqli_fetch_assoc($item_result)) {
        $items[] = $row;
    }
}


// // Debugging output
// echo "<pre>";
// print_r($members);
// echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Members</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            padding: 40px;
            margin: 0;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        h2, h3 {
            color: #333;
            margin-bottom: 15px;
        }

        .member-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #dee2e6;
        }

        .member {
            padding: 10px;
            background: #ffffff;
            margin: 6px 0;
            border-radius: 6px;
            border: 1px solid #ced4da;
            transition: background 0.3s ease;
        }

        .member:hover {
            background: #e9ecef;
        }

        .add-member-form {
            margin-top: 30px;
           
        }

        input[type="text"],
        input[type="hidden"],
        button {
            padding: 10px 15px;
            margin-top: 10px;
            border-radius: 6px;
            border: 1px solid #ced4da;
            width: 100%;
            font-size: 16px;
        }

        input:focus,
        button:focus {
            outline: none;
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }

        button {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border: none;
        }

        button:hover {
            background-color: #0056b3;
        }

        p {
            color: #6c757d;
        }
        body { font-family: Arial, sans-serif; padding: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: auto; }
        .member-list { background: #f8f9fa; padding: 15px; border-radius: 5px; }
        .member {
            padding: 10px;
            background: white;
            margin: 5px 0;
            border-radius: 3px;
            position: relative;
        }
        .member form {
            position: absolute;
            top: -5px;
            right: 10px;
        }
        .remove-button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
        .remove-button:hover {
            background-color: #c82333;
        }
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .member-list {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .member {
            padding: 10px;
            background: white;
            margin: 5px 0;
            border-radius: 3px;
            position: relative;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .member form {
            position: absolute;
            top: -6px;
            right: 10px;
        }
        .remove-button {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 2px 10px;
            border-radius: 3px;
            cursor: pointer;
          margin: 0;
        }
        .remove-button:hover {
            background-color: #c82333;
        }
        p {
            text-align: center;
            color: #888;
        }
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .container { background: #fff; padding: 20px; max-width: 600px; margin: auto; border-radius: 10px; box-shadow: 0 0 10px #ccc; }
        .member-list, .item-list { margin-top: 20px; }
        .member, .item { padding: 10px; background: #eaeaea; margin: 15px; border-radius: 5px;}
        h2 { color: #333; text-align: center; }
    </style>
</head>
<body>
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
<div class="container">
    <h2>Group Members</h2>
    <div class="member-list">
        <?php if (!empty($members)): ?>
            <?php foreach ($members as $member): ?>
                <div class="member"><?= htmlspecialchars($member['name']); ?></div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No members in this group.</p>
        <?php endif; ?>
    </div>

    <h2>Your Grocery Items</h2>
    <div class="item-list">
        <?php if (!empty($items)): ?>
            <?php foreach ($items as $item): ?>
                <div class="item">
                    <strong><?= htmlspecialchars($item['item_name']); ?></strong><br>
                    Quantity: <?= $item['quantity']; ?><br>
                    Added on: <?= $item['date_added']; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No grocery items found.</p>
        <?php endif; ?>
    </div>
</div>

        <div class="container">
            <div class="add-member-form">
                <h3>Add Member</h3>
                <form action="add_member.php" method="POST">
                    <input type="hidden" name="group_id" value="<?= $group_id; ?>">
                    <input type="text" name="user_id" placeholder="Enter User ID" required>
                    <button type="submit">Add Member</button>
                </form>
            </div>
        </div>

    </div>
    <div class="container">
    <h2>Group Members</h2>
    <div class="member-list">
        <?php if (!empty($members)): ?>
            <?php foreach ($members as $member): ?>
                            <div class="member">
                <?= htmlspecialchars($member['name']); ?>
                
                <form action="remove_member.php" method="POST" style="display:inline;">
                    <input type="hidden" name="user_id" value="<?= $member['id']; ?>">
                    <input type="hidden" name="group_id" value="<?= $group_id; ?>">
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this member?');">Remove</button>
                </form>
            </div>

            <?php endforeach; ?>
        <?php else: ?>
            <p>No members found in this group.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
