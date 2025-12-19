<?php
require_once "db.php";
require_once "session.php";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["customer_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $address = $_POST["address"];

    // Since role column doesn't exist in DB, we hardcode it
    $stmt = $conn->prepare("INSERT INTO Customer (customer_name, email, password, address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $password, $address);

    if ($stmt->execute()) {
        $success = "Registration successful! You can now log in.";
    } else {
        $error = "Registration failed: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - HappyToys</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: url('images/background.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            padding: 0;
        }
        .form-container {
            max-width: 420px;
            margin: 4rem auto;
            padding: 2rem 2.5rem;
            background: rgba(255, 255, 255, 0.75);
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }
        .form-container h1 {
            text-align: center;
            color: #ff4081;
            margin-bottom: 1rem;
        }
        .form-container input,
        .form-container textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 1rem;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            background-color: #ff4081;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
        }
        .form-container button:hover {
            background-color: #e91e63;
        }
        .form-container p {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Create an Account</h1>

        <?php if ($error): ?>
            <p style="color: red;"><?= $error ?></p>
        <?php elseif ($success): ?>
            <p style="color: green;"><?= $success ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Full Name:</label>
            <input type="text" name="customer_name" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Address:</label>
            <textarea name="address" rows="3" required></textarea>

            <button type="submit">Register</button>
        </form>

        <p><a href="login.php">Already have an account? Login here</a></p>
        <p><a href="index.php">← Back to Home</a></p>
    </div>
</body>
</html>
