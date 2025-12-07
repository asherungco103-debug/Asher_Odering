<?php
include 'database.php';

$query = "SELECT products.*, categories.name AS category_name 
          FROM products 
          LEFT JOIN categories 
          ON products.category_id = categories.id";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Product List</title>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>Asher</h2>
        <p>Ordering System</p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php" class="active">📦 Products</a></li>
        <li><a href="manage_categories.php">🏷️ Categories</a></li>
        <li><a href="customers.php">👥 Customers</a></li>
        <li><a href="create_order.php">📋 Orders</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div class="nav-left">
            <h2>Products</h2>
        </div>
    </div>

<div class="container">
    <h1>Products</h1>

    <a class="btn" href="add_product.php">Add Product</a>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Stock</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td>
                <?php if($row['image_path'] && file_exists($row['image_path'])){ ?>
                    <img src="<?= $row['image_path'];?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px;">
                <?php } else { ?>
                    <span style="color: #999;">No Image</span>
                <?php } ?>
            </td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['category_name']; ?></td>
            <td><?= $row['stock']; ?></td>
            <td>₱<?= $row['price']; ?></td>
            <td>
                <a class="btn-edit" href="edit_product.php?id=<?= $row['id']; ?>">Edit</a>
                <a class="btn-delete" href="delete_product.php?id=<?= $row['id']; ?>" 
                   onclick="return confirm('Delete this product?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
</div>

</body>
</html>
