<?php
require_once "db.php";
require_once "session.php";

// Redirect non-admin users
if (!isset($_SESSION["role"]) || $_SESSION["role"] !== "admin") {
    header("Location: login.php");
    exit;
}

$result = $conn->query("SELECT * FROM Product");
$total = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - HappyToys</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="navbar">
    <a href="admin_products.php">Dashboard</a>
    <a href="add_product.php">➕ Add Product</a>
    <a href="logout.php">Logout</a>
</div>

<h1 style="text-align:center; margin-top: 2rem;">🎛️ Admin Dashboard</h1>
<h2 style="text-align:center; color: #333;">Total Products: <?= $total ?></h2>

<div class="product-grid">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="product-card">
            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>">
            <h3><?= htmlspecialchars($row['product_name']) ?></h3>
            <p>💲<?= number_format($row['price'], 2) ?></p>
            <p><strong>Category:</strong> <?= htmlspecialchars($row['category']) ?></p>
            <div style="display: flex; gap: 10px;">
                <a href="edit_product.php?id=<?= $row['product_id'] ?>">
                    <button style="background: #2196f3;">Edit</button>
                </a>
                <a href="delete_product.php?id=<?= $row['product_id'] ?>" onclick="return confirm('Are you sure you want to delete this product?')">
                    <button style="background: #f44336;">Delete</button>
                </a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<footer>
    &copy; <?= date("Y") ?> HappyToys Admin. All rights reserved.
</footer>

</body>
</html>
