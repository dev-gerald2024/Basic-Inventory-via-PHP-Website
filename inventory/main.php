<?php

// Database connection
$host = "localhost";
$user = "root";   // default user in XAMPP
$pass = "";       // default password in XAMPP
$db   = "inventory_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// CREATE - Add new product
if (isset($_POST['add'])) {
    $id       = $_POST['id'];
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $quantity = $_POST['quantity'];
    $conn->query("INSERT INTO products (id, name, price, quantity) VALUES ('$id', '$name', '$price', '$quantity')");
    header("Location: main.php");
}

// Save changes
if (isset($_POST['update'])) {
    $old_id   = $_POST['old_id'];
    $new_id   = $_POST['id'];
    $name     = $_POST['name'];
    $price    = $_POST['price'];
    $quantity = $_POST['quantity'];

    $conn->query("UPDATE products SET id='$new_id', name='$name', price='$price', quantity='$quantity' WHERE id=$old_id");
    header("Location: main.php");
}

// DELETE - product
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id=$id");
    header("Location: main.php");
}

// Fetch
$result = $conn->query("SELECT * FROM products");
?> 

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 90%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #f4f4f4; }
        form { margin-bottom: 20px; }
        input { padding: 6px; margin: 5px; }
        button { padding: 6px 12px; cursor: pointer; border: none; border-radius: 4px; }
        .add-btn { background: green; color: white; }
        .update-btn { background: blue; color: white; }
        .delete-btn { background: red; color: white; }
        .edit-form { background: #f9f9f9; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; }
    </style>
</head>
<body>

    <h2>📦 Inventory Management System</h2>

    <!-- Add Product Form -->
    <form method="POST">
        <input type="number" name="id" placeholder="Product ID" required>
        <input type="text" name="name" placeholder="Product Name" required>
        <input type="number" step="0.01" name="price" placeholder="Price" required>
        <input type="number" name="quantity" placeholder="Quantity" required>
        <button type="submit" name="add" class="add-btn">Add Product</button>
    </form>

    <!-- Display Products -->
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Price</th><th>Quantity</th><th>Total Value</th><th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td>$<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>$<?= number_format($row['price'] * $row['quantity'], 2) ?></td>
                <td>
                    <!-- Edit Form -->
                    <form method="POST" class="edit-form" style="display:inline;">
                        <input type="hidden" name="old_id" value="<?= $row['id'] ?>">
                        <input type="number" name="id" value="<?= $row['id'] ?>" required>
                        <input type="text" name="name" value="<?= $row['name'] ?>" required>
                        <input type="number" step="0.01" name="price" value="<?= $row['price'] ?>" required>
                        <input type="number" name="quantity" value="<?= $row['quantity'] ?>" required>
                        <button type="submit" name="update" class="update-btn">Update</button>
                    </form>
                    
                    <!-- Delete -->
                    <a href="main.php?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this product?')">
                        <button type="button" class="delete-btn">Delete</button>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

</body>
</html>
