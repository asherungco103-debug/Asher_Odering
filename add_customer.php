<?php
include 'database.php';
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    
    $stmt = $conn->prepare("INSERT INTO customers (name, email) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $email);
    $stmt->execute();
    $stmt->close();
    
    header("Location: customers.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Add Customer</title>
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
        <li><a href="customers.php" class="active">👥 Customers</a></li>
        <li><a href="create_order.php">📋 Orders</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div class="nav-left"><h2>Add Customer</h2></div>
    </div>

    <div class="container">
        <form method="POST" class="form-container">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-buttons">
                <button class="btn" name="submit" type="submit">Add Customer</button>
                <a class="btn-cancel" href="customers.php">Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
