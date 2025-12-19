<?php
require_once "db.php";
require_once "session.php";

$id = $_GET["id"];
$stmt = $conn->prepare("SELECT * FROM Product WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["product_name"];
    $price = $_POST["price"];
    $category = $_POST["category"];
    $image_url = $_POST["image_url"];
    $description = $_POST["description"];

    $update = $conn->prepare("UPDATE Product SET product_name=?, price=?, category=?, image_url=?, description=? WHERE product_id=?");
    $update->bind_param("sdsssi", $name, $price, $category, $image_url, $description, $id);
    $update->execute();

    header("Location: admin_products.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="navbar">
    <a href="admin_products.php">Dashboard</a>
    <a href="logout.php">Logout</a>
</div>

<div class="glass-box">
    <h2>Edit Product</h2>
    <form method="POST">
        <label>Product Name:</label>
        <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" required>

        <label>Price:</label>
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

        <label>Category:</label>
        <input type="text" name="category" value="<?= htmlspecialchars($product['category']) ?>" required>

        <label>Image URL:</label>
        <input type="text" name="image_url" value="<?= htmlspecialchars($product['image_url']) ?>" required>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($product['description']) ?></textarea>

        <button type="submit">Update Product</button>
    </form>
</div>
</body>
</html>
