
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

// Dashboard summary statistics

$total_bookings = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings"
)->fetch_assoc()['total'];

$pending_bookings = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings WHERE booking_status = 'Pending'"
)->fetch_assoc()['total'];

$available_rooms = $conn->query(
    "SELECT COUNT(*) AS total FROM rooms WHERE status = 'Available'"
)->fetch_assoc()['total'];

$total_messages = $conn->query(
    "SELECT COUNT(*) AS total FROM contact_messages"
)->fetch_assoc()['total'];


$sql = "SELECT 
            bookings.booking_id,
            customer.full_name,
            customer.email,
            rooms.room_name,
            bookings.check_in,
            bookings.check_out,
            bookings.guests,
            bookings.total_amount,
            bookings.booking_status
        FROM bookings
        JOIN customer ON bookings.customer_id = customer.customer_id
        JOIN rooms ON bookings.room_id = rooms.room_id
        ORDER BY bookings.booking_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Spring Well Hotel</title>
    <link rel="stylesheet" href="/Spring_Well_Hotel/style.css?v=2">
</head>
<body>

<header>
    <header>
    <h2 class="logo">SPRING WELL</h2>

    <nav>
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="manage_rooms.php">Manage Rooms</a>
    <a href="view_messages.php">Customer Messages</a>
    <a href="index.html">View Website</a>
    <a href="admin_logout.php">Logout</a>
</nav>
</header>

<div style="
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    padding: 30px 5%;
">

    <div style="background:#176b45; color:white; padding:25px; border-radius:10px;">
        <h3>Total Bookings</h3>
        <h1><?php echo $total_bookings; ?></h1>
    </div>

    <div style="background:#b8860b; color:white; padding:25px; border-radius:10px;">
        <h3>Pending Bookings</h3>
        <h1><?php echo $pending_bookings; ?></h1>
    </div>

    <div style="background:#245b78; color:white; padding:25px; border-radius:10px;">
        <h3>Available Rooms</h3>
        <h1><?php echo $available_rooms; ?></h1>
    </div>

    <div style="background:#555; color:white; padding:25px; border-radius:10px;">
        <h3>Customer Messages</h3>
        <h1><?php echo $total_messages; ?></h1>
    </div>

</div>


<section class="booking-section">

    <h1>Admin Dashboard</h1>
    <p>Welcome to Spring Well Hotel administration.</p>

    <h2>Customer Bookings</h2>
    <p style="color:red;">TEST: ADMIN DASHBOARD UPDATED</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>Booking ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Room</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Guests</th>
            <th>Total (KSh)</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>

            
<?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['booking_id']); ?></td>
        <td><?php echo htmlspecialchars($row['full_name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['room_name']); ?></td>
        <td><?php echo htmlspecialchars($row['check_in']); ?></td>
        <td><?php echo htmlspecialchars($row['check_out']); ?></td>
        <td><?php echo htmlspecialchars($row['guests']); ?></td>
        <td><?php echo number_format($row['total_amount'], 2); ?></td>
        <td><?php echo htmlspecialchars($row['booking_status']); ?></td>
        <td>
    Status received: [<?php echo htmlspecialchars($row['booking_status']); ?>]
</td>

        <td>
            <?php if (strtolower(trim($row['booking_status'])) == 'pending'): ?>
                <form method="POST" action="update_booking.php">
                    <input type="hidden" name="booking_id"
                           value="<?php echo $row['booking_id']; ?>">
                    <button type="submit" name="status" value="Confirmed">
                        Approve
                    </button>
                </form>

                <form method="POST" action="update_booking.php">
                    <input type="hidden" name="booking_id"
                           value="<?php echo $row['booking_id']; ?>">
                    <button type="submit" name="status" value="Cancelled">
                        Cancel
                    </button>
                </form>
            <?php else: ?>
                No action available
            <?php endif; ?>
        </td>
    </tr>
<?php endwhile; ?>


        <?php else: ?>
            <tr>
                <td colspan="10">No bookings found.</td>
            </tr>
        <?php endif; ?>

    </table>

</section>

<footer>
    <p>&copy; 2026 Spring Well Hotel. All Rights Reserved.</p>
</footer>

</body>
</html>
