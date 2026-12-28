<?php
session_start();
INCLUDE 'db.php';

if (!isset($_SESSION['booking_id'])) {
	header('Location: booking.php');
	exit;
}

$booking_id = $_SESSION['booking_id'];
$full_name = $_SESSION['full_name'];
$room_name = $_SESSION['room_name'];
$check_in = $_SESSION['check_in'];
$check_out = $_SESSION['check_out'];
$guests = $_SESSION['guests'];
$total_amount = $_SESSION['total_amount'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Booking Confirmed | Spring Well Hotel</title>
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
	<h1>Booking Successful!</h1>
	<p>Thank you, <?php echo htmlspecialchars($full_name, ENT_QUOTES, 'UTF-8'); ?>. Your reservation has been received.</p>
	<hr>
	<h2>Booking Details</h2>
	<p><strong>Booking Reference:</strong> SWH-<?php echo htmlspecialchars((string) $booking_id, ENT_QUOTES, 'UTF-8'); ?></p>
	<p><strong>Room:</strong> <?php echo htmlspecialchars($room_name, ENT_QUOTES, 'UTF-8'); ?></p>
	<p><strong>Check-in:</strong> <?php echo htmlspecialchars($check_in, ENT_QUOTES, 'UTF-8'); ?></p>
	<p><strong>Check-out:</strong> <?php echo htmlspecialchars($check_out, ENT_QUOTES, 'UTF-8'); ?></p>
	<p><strong>Guests:</strong> <?php echo htmlspecialchars((string) $guests, ENT_QUOTES, 'UTF-8'); ?></p>
	<h3>Total: KSh <?php echo number_format((float) $total_amount, 2); ?></h3>
	<p>Booking status: Pending</p>
	<a href="index.html" class="btn">Return Home</a>
</section>

<footer>
	<p>&copy; 2026 Spring Well Hotel SHAWN KAMAU. All Rights Reserved.</p>
</footer>
</body>
</html>
