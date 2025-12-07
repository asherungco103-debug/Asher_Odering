<?php
include 'database.php';
$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM categories WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$category = mysqli_fetch_assoc($result);
$stmt->close();

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("UPDATE categories SET name=?, description=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $description, $id);
    $stmt->execute();
    $stmt->close();
    
    header("Location: manage_categories.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Category</title>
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
        <li><a href="manage_categories.php" class="active">🏷️ Categories</a></li>
        <li><a href="customers.php">👥 Customers</a></li>
        <li><a href="create_order.php">📋 Orders</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div class="nav-left"><h2>Edit Category</h2></div>
    </div>

    <div class="container">
        <form method="POST" class="form-container">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($category['name']);?>" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" required><?= htmlspecialchars($category['description']);?></textarea>
            </div>
            <div class="form-buttons">
                <button class="btn" name="submit" type="submit">Update Category</button>
                <a class="btn-cancel" href="manage_categories.php">Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
