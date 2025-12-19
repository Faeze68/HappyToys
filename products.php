<?php
require_once "db.php";
require_once "session.php";

// Redirect to login if not logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Fetch all products
$sql = "SELECT * FROM Product";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - HappyToys</title>
    <link rel="stylesheet" href="styles.css">

    <!-- Google Fonts and Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="glass-box">
        <div class="header">
            <h1>🎁 Welcome to HappyToys!</h1>
            <p>Logged in as: <strong><?= htmlspecialchars($_SESSION["role"]) ?></strong></p>
        </div>

        <div class="top-links" style="text-align:center; margin-bottom: 1rem;">
            <a href="index.php"><i class="fas fa-home"></i> Home</a> |
            <a href="cart.php"><i class="fas fa-shopping-cart"></i> View Cart</a> |
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>

        <div class="product-grid">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="<?= htmlspecialchars($row['product_name']) ?>">
                    <h3><?= htmlspecialchars($row['product_name']) ?></h3>
                    <p><strong>$<?= number_format($row['price'], 2) ?></strong></p>
                    <p><?= htmlspecialchars($row['description']) ?></p>
                    <form method="post" action="cart.php">
                        <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                        <input type="hidden" name="product_name" value="<?= $row['product_name'] ?>">
                        <input type="hidden" name="price" value="<?= $row['price'] ?>">
                        <button type="submit" name="add_to_cart">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</body>
</html>
