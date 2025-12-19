<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HappyToys - Welcome</title>
    <link rel="stylesheet" href="styles.css">
    <script src="script.js"></script>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f9f9f9;
            text-align: center;
            padding: 2rem;
        }
        h1 {
            color: #ff4081;
        }
        .navbar a {
            margin: 0 15px;
            text-decoration: none;
            color: #333;
            font-weight: bold;
        }
        .video-container {
            margin-top: 2rem;
        }
    </style>
</head>
<body onload="greetUser()">
    <h1>🎁 Welcome to HappyToys 🎈</h1>
    <div class="navbar">
        <a href="register.php">Register</a>
        <a href="login.php">Login</a>
        <a href="products.php">Products</a>
    </div>

    <p id="greeting" style="margin-top: 1rem;"></p>

    <div class="video-container">
        <h2>Check Out This Toy Demo!</h2>
        <iframe width="560" height="315" src="images/video.mp4" 
            title="Toy Demo Video" frameborder="0" allowfullscreen></iframe>
    </div>

    <footer style="margin-top: 2rem; font-size: 0.9em;">
        &copy; <?php echo date("Y"); ?> HappyToys. All rights reserved.
    </footer>
</body>
</html>
