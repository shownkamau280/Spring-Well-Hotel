
<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.html");
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (
    $name === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $subject === '' ||
    $message === ''
) {
    die("Please complete all fields and enter a valid email address.");
}

$stmt = $conn->prepare(
    "INSERT INTO contact_messages
    (full_name, email, subject, message)
    VALUES (?, ?, ?, ?)"
);

if (!$stmt) {
    die("Database error. Please try again later.");
}

$stmt->bind_param("ssss", $name, $email, $subject, $message);

if ($stmt->execute()) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Message Sent - Spring Well Hotel</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f4f7f5;
                text-align: center;
                padding: 80px 20px;
            }
            .message-box {
                background: white;
                max-width: 500px;
                margin: auto;
                padding: 35px;
                border-radius: 10px;
                box-shadow: 0 3px 12px #ccc;
            }
            h1 { color: #176b45; }
            a {
                display: inline-block;
                margin-top: 20px;
                background: #176b45;
                color: white;
                padding: 12px 22px;
                text-decoration: none;
                border-radius: 5px;
            }
        </style>
    </head>
    <body>
        <div class='message-box'>
            <h1>Message Sent Successfully!</h1>
            <p>Thank you for contacting Spring Well Hotel.</p>
            <p>We have received your message and will get back to you.</p>
            <a href='index.html'>Return to Home</a>
        </div>
    </body>
    </html>
    ";
} else {
    echo "Sorry, your message could not be sent. Please try again.";
}

$stmt->close();
$conn->close();
?>
