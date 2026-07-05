<?php
include 'connect.php';

// Get the item ID either from GET (on form load) or POST (on form submission)
if (isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $item_id = $_GET['id'];
} else {
    die("Invalid request!");
}


// Fetch item details from the database
$sql = "SELECT * FROM grocery_items WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $item_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

if (!$item) {
    die("Item not found!");
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $item_name = $_POST['item_name'];
    $category  = $_POST['category'];
    $price     = $_POST['price'];

    // Default to current image unless a new one is uploaded
    $image_path = $item['image'];

    // Handle image upload
    if (isset($_FILES['item_image']) && $_FILES['item_image']['error'] === 0) {
        $image_name  = basename($_FILES['item_image']['name']);
        $target_dir  = "uploads/";
        $unique_name = time() . "_" . $image_name;
        $target_file = $target_dir . $unique_name;

        // Move uploaded file to target location
        if (move_uploaded_file($_FILES['item_image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        } else {
            echo "Failed to upload image.";
        }
    }

    // Update the item in the database
    $update_sql = "UPDATE grocery_items SET item_name = ?, category = ?, price = ?, image = ? WHERE id = ?";
    $update_stmt = mysqli_prepare($conn, $update_sql);
    mysqli_stmt_bind_param($update_stmt, "ssdsi", $item_name, $category, $price, $image_path, $item_id);

    if (mysqli_stmt_execute($update_stmt)) {
        echo "<script>alert('Item updated successfully!'); window.location='index.php';</script>";
        exit;
    } else {
        echo "Error updating item: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Item</title>
  <style>
      body {
          font-family: Arial, sans-serif;
          background-color: #f4f4f4;
          display: flex;
          justify-content: center;
          align-items: center;
          height: 100vh;
          margin: 0;
      }
      .container {
          background: #fff;
          padding: 20px;
          border-radius: 10px;
          box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
          width: 350px;
      }
      h2 {
          text-align: center;
          margin-bottom: 20px;
          color: #333;
      }
      label {
          font-weight: bold;
          display: block;
          margin-top: 10px;
      }
      input, select {
          width: 100%;
          padding: 8px;
          margin-top: 5px;
          border: 1px solid #ccc;
          border-radius: 5px;
          font-size: 16px;
      }
      button {
          width: 100%;
          padding: 10px;
          margin-top: 20px;
          border: none;
          background-color: #28a745;
          color: white;
          font-size: 16px;
          border-radius: 5px;
          cursor: pointer;
          transition: 0.3s;
      }
      button:hover {
          background-color: #218838;
      }
      img.preview {
          width: 100px;
          margin-top: 10px;
      }
  </style>
</head>
<body>
  <div class="container">
      <h2>Edit Grocery Item</h2>
      <form action="edit_item.php" method="POST" enctype="multipart/form-data">
          <!-- Hidden field to store the item ID -->
          <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
          
          <label>Item Name:</label>
          <input type="text" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>

          <label for="category">Category:</label>
          <select id="category" name="category" required>
              <option value="">Select Category</option>
              <option value="vegetables" <?php if ($item['category'] == 'vegetables') echo 'selected'; ?>>Vegetables</option>
              <option value="fruits" <?php if ($item['category'] == 'fruits') echo 'selected'; ?>>Fruits</option>
              <option value="dairy" <?php if ($item['category'] == 'dairy') echo 'selected'; ?>>Dairy</option>
              <option value="beverages" <?php if ($item['category'] == 'beverages') echo 'selected'; ?>>Beverages</option>
              <option value="snacks" <?php if ($item['category'] == 'snacks') echo 'selected'; ?>>Snacks</option>
          </select>

          <label>Price:</label>
          <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($item['price']); ?>" required>

          <label>Current Image:</label><br>
          <?php if (!empty($item['image'])): ?>
              <img src="<?php echo $item['image']; ?>" alt="Current Image" class="preview"><br>
          <?php else: ?>
              <span>No image uploaded.</span><br>
          <?php endif; ?>

          <label>Change Image:</label>
          <input type="file" name="item_image">

          <button type="submit">Update Item</button>
      </form>
  </div>
</body>
</html>
