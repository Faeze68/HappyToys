<?php
require_once "db.php";
require_once "session.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = $_POST["role"];
    $username = $_POST["customer_name"];  // customer_name for customer
    $password = $_POST["password"];

    if ($role === "customer") {
        $query = "SELECT * FROM Customer WHERE customer_name = ? AND password = ?";
    } else {
        $query = "SELECT * FROM Admin WHERE email = ? AND password = ?";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        $_SESSION["user_id"] = $user[$role === "customer" ? "customer_id" : "admin_id"];
        $_SESSION["role"] = $role;

        if ($role === "customer") {
            header("Location: products.php");
        } else {
            header("Location: admin_products.php");
        }
        exit;
    } else {
        $error = "Invalid username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - HappyToys</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="form-container">
        <h1>Login to HappyToys</h1>

        <?php if ($error): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username (Customer Name or Admin Email):</label>
            <input type="text" name="customer_name" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="customer">Customer</option>
                <option value="admin">Admin</option>
            </select>

            <button type="submit">Login</button>
        </form>

        <p style="text-align:center;"><a href="index.php">← Back to Home</a></p>
    </div>
</body>
</html>
