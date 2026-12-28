<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
	header("Location: admin_login.php");
	exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

	$booking_id = intval($_POST['booking_id']);
	$status = $_POST['status'];

	if (!in_array($status, ['Confirmed', 'Cancelled'], true)) {
		die("Invalid booking status.");
	}

	$stmt = $conn->prepare(
		"UPDATE bookings SET booking_status = ? WHERE booking_id = ?"
	);

	$stmt->bind_param("si", $status, $booking_id);
	$stmt->execute();
	$stmt->close();
}

header("Location: admin_dashboard.php");
exit;
?>
