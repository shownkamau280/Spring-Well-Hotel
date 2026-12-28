<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
	header("Location: admin_login.php");
	exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$room_id = isset($_POST['room_id']) ? (int) $_POST['room_id'] : 0;
	$status = $_POST['status'] ?? '';

	if ($room_id > 0 && in_array($status, ['Available', 'Unavailable'], true)) {
		$stmt = $conn->prepare("UPDATE rooms SET status = ? WHERE room_id = ?");
		if ($stmt) {
			$stmt->bind_param("si", $status, $room_id);
			$message = $stmt->execute()
				? "Room availability updated successfully."
				: "Could not update room availability.";
			$stmt->close();
		} else {
			$message = "Could not update room availability.";
		}
	} else {
		$message = "Invalid room status.";
	}
}

$result = $conn->query("SELECT * FROM rooms ORDER BY room_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Manage Rooms | Spring Well Hotel</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
	<h2 class="logo">SPRING WELL</h2>
	<nav>
		<a href="admin_dashboard.php">Dashboard</a>
		<a href="index.html">Home</a>
	</nav>
</header>

<section class="booking-section">
	<h1>Manage Hotel Rooms</h1>
	<p>View rooms and update their availability.</p>

	<?php if ($message !== ''): ?>
		<p><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
	<?php endif; ?>

	<table border="1" cellpadding="10" cellspacing="0">
		<thead>
			<tr>
				<th>Room ID</th>
				<th>Room Name</th>
				<th>Room Type</th>
				<th>Price (KSh)</th>
				<th>Capacity</th>
				<th>Status</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
		<?php if ($result && $result->num_rows > 0): ?>
			<?php while ($room = $result->fetch_assoc()): ?>
				<tr>
					<td><?php echo htmlspecialchars((string) $room['room_id'], ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($room['room_name'], ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($room['room_type'], ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo number_format((float) $room['price'], 2); ?></td>
					<td><?php echo htmlspecialchars((string) $room['capacity'], ENT_QUOTES, 'UTF-8'); ?></td>
					<td><?php echo htmlspecialchars($room['status'], ENT_QUOTES, 'UTF-8'); ?></td>
					<td>
						<form method="POST" action="manage_rooms.php">
							<input type="hidden" name="room_id" value="<?php echo (int) $room['room_id']; ?>">
							<select name="status" required>
								<option value="Available" <?php echo $room['status'] === 'Available' ? 'selected' : ''; ?>>Available</option>
								<option value="Unavailable" <?php echo $room['status'] === 'Unavailable' ? 'selected' : ''; ?>>Unavailable</option>
							</select>
							<button type="submit">Update</button>
						</form>
					</td>
				</tr>
			<?php endwhile; ?>
		<?php else: ?>
			<tr><td colspan="7">No rooms found.</td></tr>
		<?php endif; ?>
		</tbody>
	</table>
</section>

<footer>
	<p>&copy; 2026 Spring Well Hotel. All Rights Reserved.</p>
</footer>
</body>
</html>
