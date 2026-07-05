


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a Group</title>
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
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px;">

    <h2 style="text-align: center; color: #333;">Create a New Group</h2>

    <form action="add_group.php" method="POST"
          style="background: white; padding: 20px; max-width: 400px; margin: auto; border-radius: 5px;
                 box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);">
        <label for="group_name" style="display: block; font-weight: bold; margin-bottom: 5px;">Group Name:</label>
        <input type="text" name="group_name" id="group_name" required
               style="width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px;">

        <button type="submit"
                style="background: #007BFF; color: white; padding: 10px 15px; border: none;
                       border-radius: 5px; cursor: pointer; display: block; width: 100%;">
            Create Group
        </button>
    </form>

</body>
</html>
