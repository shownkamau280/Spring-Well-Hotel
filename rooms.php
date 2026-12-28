<?php
include 'db.php';

// Retrieve all available rooms from the database
$sql = "SELECT * FROM rooms WHERE status = 'Available'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Our Rooms | Spring Well Hotel</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
	<h2 class="logo">SPRING WELL</h2>
	<nav>
		<a href="index.html">Home</a>
		<a href="rooms.php">Rooms</a>
		<a href="index.html#about">About</a>
		<a href="index.html#contact">Contact</a>
	</nav>
</header>

<section class="rooms">
	<h1>Our Accommodation</h1>
	<p>Choose a room that suits your comfort and budget.</p>
	<div class="room-container">
		<?php if ($result && $result->num_rows > 0): ?>
			<?php while ($room = $result->fetch_assoc()): ?>
				<div class="room-card">
					<h2><?php echo htmlspecialchars($room['room_name']); ?></h2>
					<p>Type: <?php echo htmlspecialchars($room['room_type']); ?></p>
					<p><?php echo htmlspecialchars($room['description']); ?></p>
					<p>Capacity: <?php echo htmlspecialchars($room['capacity']); ?> guests</p>
					<h3>KSh <?php echo number_format($room['price'], 2); ?> per night</h3>
					<a href="booking.php" class="btn">Book This Room</a>
				</div>
			<?php endwhile; ?>
		<?php else: ?>
			<p>No available rooms at the moment.</p>
		<?php endif; ?>
	</div>
</section>

<footer>
	<p>&copy; 2026 Spring Well Hotel. All Rights Reserved.</p>
</footer>
</body>
</html>
