
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

$sql = "SELECT * FROM contact_messages ORDER BY date_sent DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Messages | Spring Well Hotel</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f5;
            margin: 0;
            color: #333;
        }

        header {
            background: #102c26;
            color: white;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: 90%;
            margin: 40px auto;
        }

        h1 {
            color: #176b45;
        }

        .message-card {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        .message-card h3 {
            color: #176b45;
            margin-top: 0;
        }

        .message-card p {
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .date {
            color: #777;
            font-size: 13px;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                align-items: flex-start;
            }

            .container {
                width: 94%;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>SPRING WELL</h2>

    <nav>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="manage_rooms.php">Manage Rooms</a>
        <a href="index.html">View Website</a>
        <a href="admin_logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h1>Customer Messages</h1>
    <p>Messages submitted through the hotel's Contact page.</p>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <div class="message-card">

                <h3>
                    <?php echo htmlspecialchars($row['subject']); ?>
                </h3>

                <p>
                    <strong>From:</strong>
                    <?php echo htmlspecialchars($row['full_name']); ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?php echo htmlspecialchars($row['email']); ?>
                </p>

                <p>
                    <strong>Message:</strong><br>
                    <?php echo nl2br(htmlspecialchars($row['message'])); ?>
                </p>

                <p class="date">
                    Received:
                    <?php echo htmlspecialchars($row['date_sent']); ?>
                </p>

<form action="delete_message.php" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this message?');">

    <input type="hidden" name="message_id"
           value="<?php echo $row['message_id']; ?>">

    <button type="submit"
            style="background:#b22222; color:white;
                   border:none; padding:10px 18px;
                   border-radius:5px; cursor:pointer;">
        Delete Message
    </button>

</form>


            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            <p>No customer messages have been received yet.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$conn->close();
?>
