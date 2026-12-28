
<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_messages.php");
    exit;
}

$message_id = filter_input(INPUT_POST, 'message_id', FILTER_VALIDATE_INT);

if (!$message_id) {
    header("Location: view_messages.php");
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM contact_messages WHERE message_id = ?"
);

$stmt->bind_param("i", $message_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: view_messages.php");
exit;
?>
