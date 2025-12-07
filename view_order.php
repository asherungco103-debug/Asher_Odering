<?php
include 'database.php';
$order_id = $_GET['id'];

$stmt = $conn->prepare("SELECT orders.*, customers.name AS customer_name, customers.email
                        FROM orders 
                        LEFT JOIN customers ON orders.customer_id = customers.id
                        WHERE orders.id=?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

$items_result = mysqli_query($conn, "SELECT order_items.*, products.name, products.price 
                                     FROM order_items 
                                     LEFT JOIN products ON order_items.product_id = products.id 
                                     WHERE order_items.order_id = $order_id");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>View Order</title>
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
        <div class="nav-left"><h2>Order #<?= $order['id'];?></h2></div>
    </div>

    <div class="container">
        <div class="form-container">
            <h3>Customer Information</h3>
            <p><strong>Name:</strong> <?= $order['customer_name'];?></p>
            <p><strong>Email:</strong> <?= $order['email'];?></p>
            <p><strong>Order Date:</strong> <?= date('M d, Y H:i', strtotime($order['created_at']));?></p>

            <h3 style="margin-top: 25px;">Order Items</h3>
            <table class="table">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
                <?php 
                $total = 0;
                while($item = mysqli_fetch_assoc($items_result)){ 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                <tr>
                    <td><?= $item['name'];?></td>
                    <td>₱<?= number_format($item['price'], 2);?></td>
                    <td><?= $item['quantity'];?></td>
                    <td>₱<?= number_format($subtotal, 2);?></td>
                </tr>
                <?php } ?>
                <tr style="font-weight: bold; background-color: #f0f0f0;">
                    <td colspan="3" style="text-align: right;">TOTAL:</td>
                    <td>₱<?= number_format($total, 2);?></td>
                </tr>
            </table>

            <div class="form-buttons" style="margin-top: 20px;">
                <a class="btn-cancel" href="orders.php">Back to Orders</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
