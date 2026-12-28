<?php
session_start();
include 'db.php';

$message = "";
$error = "";

// Process booking form
if ($_SERVER["REQUEST_METHOD"] == "POST") {

	$full_name = trim($_POST['full_name']);
	$email = trim($_POST['email']);
	$phone = trim($_POST['phone']);

	$room_id = (int) $_POST['room_id'];
	$check_in = $_POST['check_in'];
	$check_out = $_POST['check_out'];
	$guests = (int) $_POST['guests'];

	// Validate customer details
	if (
		$full_name == "" ||
		!filter_var($email, FILTER_VALIDATE_EMAIL) ||
		$phone == ""
	) {
		$error = "Please enter valid customer details.";
	}

	// Validate dates
	elseif (
		!strtotime($check_in) ||
		date('Y-m-d', strtotime($check_in)) != $check_in ||
		!strtotime($check_out) ||
		date('Y-m-d', strtotime($check_out)) != $check_out ||
		$check_in < date('Y-m-d') ||
		$check_out <= $check_in
	) {
		$error = "Please select valid check-in and check-out dates.";
	}

	else {

		// Find selected room
		$stmt = $conn->prepare(
			"SELECT room_name, price, capacity, status
			 FROM rooms WHERE room_id = ?"
		);

		$stmt->bind_param("i", $room_id);
		$stmt->execute();

		$room = $stmt->get_result()->fetch_assoc();
		$stmt->close();

		if (!$room || $room['status'] != 'Available') {
			$error = "The selected room is not available.";
		}

		elseif ($guests < 1 || $guests > $room['capacity']) {
			$error = "The number of guests exceeds room capacity.";
		}

		else {

			// Check for overlapping reservations
			$stmt = $conn->prepare(
				"SELECT booking_id FROM bookings
				 WHERE room_id = ?
				 AND booking_status <> 'Cancelled'
				 AND check_in < ?
				 AND check_out > ?
				 LIMIT 1"
			);

			$stmt->bind_param(
				"iss",
				$room_id,
				$check_out,
				$check_in
			);

			$stmt->execute();
			$conflict = $stmt->get_result()->num_rows > 0;
			$stmt->close();

			if ($conflict) {
				$error = "This room is already booked for those dates.";
			}

			else {

				// Calculate booking amount
				$nights = (strtotime($check_out) -
						   strtotime($check_in)) / 86400;

				$total_amount = $nights * $room['price'];

				// Check whether customer already exists
				$stmt = $conn->prepare(
					"SELECT customer_id FROM customer WHERE email = ? LIMIT 1"
				);

				$stmt->bind_param("s", $email);
				$stmt->execute();

				$existing_customer = $stmt->get_result()->fetch_assoc();
				$stmt->close();

				if ($existing_customer) {

					$customer_id = $existing_customer['customer_id'];

				} else {

					// Save new customer
					$stmt = $conn->prepare(
						"INSERT INTO customer (full_name, email, phone)
						 VALUES (?, ?, ?)"
					);

					$stmt->bind_param(
						"sss",
						$full_name,
						$email,
						$phone
					);

					if (!$stmt->execute()) {
						$error = "Could not save customer information.";
					} else {
						$customer_id = $conn->insert_id;
					}

					$stmt->close();
				}

				// Save booking
				if ($error == "") {

					$stmt = $conn->prepare(
						"INSERT INTO bookings
						(customer_id, room_id, check_in, check_out,
						 guests, total_amount)
						VALUES (?, ?, ?, ?, ?, ?)"
					);

					$stmt->bind_param(
						"iissid",
						$customer_id,
						$room_id,
						$check_in,
						$check_out,
						$guests,
						$total_amount
					);

					if ($stmt->execute()) {

						$booking_id = $conn->insert_id;

						$_SESSION['booking_id'] = $booking_id;
$_SESSION['full_name'] = $full_name;
$_SESSION['room_name'] = $room['room_name'];
$_SESSION['check_in'] = $check_in;
$_SESSION['check_out'] = $check_out;
$_SESSION['guests'] = $guests;
$_SESSION['total_amount'] = $total_amount;

header("Location: booking_success.php");
exit;

					} else {
						$error = "Booking could not be saved.";
					}

					$stmt->close();
				}
			}
		}
	}
}

// Retrieve available rooms for the form
$rooms = $conn->query(
	"SELECT room_id, room_name, price, capacity
	 FROM rooms WHERE status = 'Available'"
);

$selected_room = isset($_GET['room_id'])
	? (int) $_GET['room_id']
	: 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<title>Book a Room | Spring Well Hotel</title>

	<link rel="stylesheet" href="style.css">
</head>

<body>

<header>
	<h2 class="logo">SPRING WELL</h2>

	<nav>
		<a href="index.html">Home</a>
		<a href="rooms.php">Rooms</a>
		<a href="booking.php">Book Now</a>
	</nav>
</header>

<section class="booking-section">

	<h1>Reserve Your Stay</h1>

	<p>Complete the form below to book your room.</p>

	<?php if ($message != ""): ?>

		<p style="color:green;">
			<?php echo htmlspecialchars($message); ?>
		</p>

	<?php endif; ?>

	<?php if ($error != ""): ?>

		<p style="color:red;">
			<?php echo htmlspecialchars($error); ?>
		</p>

	<?php endif; ?>

	<form method="POST" action="booking.php">

		<label>Full Name</label>

		<input type="text"
			   name="full_name"
			   required>

		<label>Email Address</label>

		<input type="email"
			   name="email"
			   required>

		<label>Phone Number</label>

		<input type="tel"
			   name="phone"
			   required>

		<label>Select Room</label>

		<select name="room_id" required>

			<option value="">Choose a room</option>

			<?php while ($room = $rooms->fetch_assoc()): ?>

				<option value="<?php echo $room['room_id']; ?>"
					<?php
					if ($selected_room == $room['room_id']) {
						echo "selected";
					}
					?>>

					<?php echo htmlspecialchars($room['room_name']); ?>
					- KSh <?php echo number_format($room['price'], 2); ?>
					per night

				</option>

			<?php endwhile; ?>

		</select>

		<label>Check-in Date</label>

		<input type="date"
			   name="check_in"
			   min="<?php echo date('Y-m-d'); ?>"
			   required>

		<label>Check-out Date</label>

		<input type="date"
			   name="check_out"
			   min="<?php echo date('Y-m-d'); ?>"
			   required>

		<label>Number of Guests</label>

		<input type="number"
			   name="guests"
			   min="1"
			   required>

		<button type="submit" class="btn">
			Submit Booking
		</button>

	</form>

</section>

<footer>
	<p>&copy; 2026 Spring Well Hotel. All Rights Reserved.</p>
</footer>

</body>
</html>
