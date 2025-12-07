<?php
include 'database.php';
$categories = mysqli_query($conn,"SELECT * FROM categories");

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $image_path = '';

    // Handle file upload
    if(isset($_FILES['product_image']) && $_FILES['product_image']['size'] > 0){
        $target_dir = "uploads/";
        
        if(!is_dir($target_dir)){
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES['product_image']['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = array('jpg', 'jpeg', 'png', 'gif');

        if(in_array($file_ext, $allowed_ext)){
            $new_file_name = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $target_file = $target_dir . $new_file_name;

            if(move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)){
                $image_path = $target_file;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, price, stock, category_id, image_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sddis", $name, $price, $stock, $category_id, $image_path);
    $stmt->execute();
    $stmt->close();
    
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Add Product</title>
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
        <li><a href="create_order.php">📋 Orders</a></li>
    </ul>
</div>

<div class="main-content">
    <div class="navbar">
        <div class="nav-left"><h2>Add Product</h2></div>
    </div>

    <div class="container">
        <form method="POST" enctype="multipart/form-data" class="form-container">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" required>
            </div>

            <div class="form-group">
                <label>Price</label>
                <input type="number" name="price" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Stock</label>
                <input type="number" name="stock" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <option value="">Select Category</option>
                    <?php while($cat=mysqli_fetch_assoc($categories)){ ?>
                    <option value="<?= $cat['id'];?>"><?= $cat['name'];?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="product_image" accept="image/*">
                <small>Allowed formats: JPG, JPEG, PNG, GIF</small>
            </div>

            <div class="form-buttons">
                <button class="btn" name="submit" type="submit">Add Product</button>
                <a class="btn-cancel" href="index.php">Back</a>
            </div>
        </form>
    </div>
</div>

</body>
</html>
