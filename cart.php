<?php
require_once "session.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_to_cart"])) {
    $item = [
        "product_id" => $_POST["product_id"],
        "product_name" => $_POST["product_name"],
        "price" => $_POST["price"]
    ];
    
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];
    }

    // Avoid duplicates
    $already_in_cart = false;
    foreach ($_SESSION["cart"] as $cart_item) {
        if ($cart_item["product_id"] == $item["product_id"]) {
            $already_in_cart = true;
            break;
        }
    }

    if (!$already_in_cart) {
        $_SESSION["cart"][] = $item;
    }
}

// Remove item from cart
if (isset($_GET["remove"])) {
    $remove_id = $_GET["remove"];
    foreach ($_SESSION["cart"] as $index => $item) {
        if ($item["product_id"] == $remove_id) {
            unset($_SESSION["cart"][$index]);
            $_SESSION["cart"] = array_values($_SESSION["cart"]); // re-index
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - HappyToys</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        table {
            width: 60%;
            margin: 2rem auto;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
        }
        th {
            background: #fff0f5;
        }
        h1 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Your Shopping Cart</h1>

    <?php if (!empty($_SESSION["cart"])): ?>
        <table>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Remove</th>
            </tr>
            <?php 
            $total = 0;
            foreach ($_SESSION["cart"] as $item): 
                $total += $item["price"];
            ?>
                <tr>
                    <td><?= htmlspecialchars($item["product_name"]) ?></td>
                    <td>$<?= number_format($item["price"], 2) ?></td>
                    <td><a href="cart.php?remove=<?= $item["product_id"] ?>">❌</a></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <th>Total</th>
                <th colspan="2">$<?= number_format($total, 2) ?></th>
            </tr>
        </table>
    <?php else: ?>
        <p style="text-align:center;">Your cart is empty!</p>
    <?php endif; ?>

    <p style="text-align:center;"><a href="products.php">← Continue Shopping</a></p>
</body>
</html>
