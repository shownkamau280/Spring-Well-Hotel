

<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Secure hashed admin password
    $admin_username = "admin";
    $admin_password_hash = '$2y$10$T9KPI9WCHNOz7ZoKrxESd.H4AoyYb7TTNeVGlT2N5AlbwNSDOWWsa';

    if (
        $username === $admin_username &&
        password_verify($password, $admin_password_hash)
    ) {

        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;

        header("Location: admin_dashboard.php");
        exit;

    } else {
        $error = "Invalid username or password.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Spring Well Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2 class="logo">SPRING WELL</h2>
    <nav>
        <a href="index.html">Home</a>
        <a href="rooms.php">Rooms</a>
    </nav>
</header>

<section class="booking-section">

    <h1>Admin Login</h1>
    <p>Login to manage hotel bookings.</p>

    <?php if ($error != ""): ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" class="btn">Login</button>

    </form>

</section>

<footer>
    <p>&copy; 2026 Spring Well Hotel. All Rights Reserved.</p>
</footer>

</body>
</html>
