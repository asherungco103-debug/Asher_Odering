<?php
include 'database.php';
$result = mysqli_query($conn, "SELECT orders.*, customers.name AS customer_name 
                               FROM orders 
                               LEFT JOIN customers ON orders.customer_id = customers.id
                               ORDER BY orders.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Orders</title>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-header">
        <h2>Asher</h2>
        <p>Ordering System</p>
    </div>
    <ul class="sidebar-menu">
        <li><a href="index.php">📦 Products</a></li>
        <li><a href="manage_categories.php">🏷️ Categories</a></li>
        <li><a href="customers.php">👥 Customers</a></li>
        <li><a href="create_order.php" class="active">📋 Orders</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div class="nav-left"><h2>Orders</h2></div>
    </div>

    <div class="container">
        <a class="btn" href="create_order.php">Create New Order</a>

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
            <?php while($row=mysqli_fetch_assoc($result)){ ?>
            <tr>
                <td><?= $row['id'];?></td>
                <td><?= $row['customer_name'];?></td>
                <td><?= date('M d, Y', strtotime($row['created_at']));?></td>
                <td>
                    <a class="btn-edit" href="view_order.php?id=<?= $row['id'];?>">View</a>
                    <a class="btn-delete" href="delete_order.php?id=<?= $row['id'];?>" 
                       onclick="return confirm('Delete this order?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>
