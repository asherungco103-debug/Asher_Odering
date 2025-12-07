<?php
include 'database.php';

$customers = mysqli_query($conn,"SELECT * FROM customers");
$products = mysqli_query($conn,"SELECT * FROM products");

if(isset($_POST['submit'])){
    $customer_id = $_POST['customer_id'];
    $product_ids = $_POST['product_id'];
    $quantities = $_POST['quantity'];

    $stmt = $conn->prepare("INSERT INTO orders (customer_id) VALUES (?)");
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $order_id = mysqli_insert_id($conn);
    $stmt->close();

    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    
    foreach($product_ids as $index => $prod_id){
        $qty = $quantities[$index];
        if($qty>0){
            $stmt->bind_param("iii", $order_id, $prod_id, $qty);
            $stmt->execute();
        }
    }
    $stmt->close();
    
    header("Location: orders.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Create Order</title>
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
        <li><a href="orders.php" class="active">📋 Orders</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div class="nav-left"><h2>Create Order</h2></div>
    </div>

    <div class="container">
        <form method="POST" class="form-container">
            <div class="form-group">
                <label>Select Customer</label>
                <select name="customer_id" required>
                    <option value="">Select a Customer</option>
                    <?php while($c=mysqli_fetch_assoc($customers)){ ?>
                    <option value="<?= $c['id'];?>"><?= $c['name'];?> (<?= $c['email'];?>)</option>
                    <?php } ?>
                </select>
            </div>

            <h3 style="margin: 25px 0 15px 0; color: #333;">Add Products to Order</h3>
            <div style="background-color: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                <?php 
                $products_reset = mysqli_query($conn,"SELECT * FROM products");
                while($p=mysqli_fetch_assoc($products_reset)){ 
                ?>
                <div style="display: flex; align-items: center; margin-bottom: 15px; padding: 10px; background-color: white; border-radius: 5px;">
                    <div style="flex: 1;">
                        <strong><?= $p['name'];?></strong> 
                        <span style="color: #667eea; margin-left: 10px;">₱<?= number_format($p['price'], 2);?></span>
                        <span style="color: #999; font-size: 0.9em; margin-left: 10px;">Stock: <?= $p['stock'];?></span>
                    </div>
                    <input type="number" name="quantity[]" placeholder="Qty" min="0" max="<?= $p['stock'];?>" value="0" 
                           style="width: 80px; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                    <input type="hidden" name="product_id[]" value="<?= $p['id'];?>">
                </div>
                <?php } ?>
            </div>

            <div class="form-buttons">
                <button class="btn" type="submit" name="submit">Create Order</button>
                <a class="btn-cancel" href="orders.php">Cancel</a>
            </div>
        </form>
    </div>
</div>
    </div>
</div>

</body>
</html>
