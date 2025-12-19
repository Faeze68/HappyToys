<?php
require_once "db.php";
require_once "session.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $conn->prepare("DELETE FROM Product WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: admin_products.php");
exit;
?>
