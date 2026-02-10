<?php
session_start();
include_once('config.php');

$name    = isset($_POST['name']) ? trim($_POST['name']) : '';
$email   = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone   = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($name == '' || $email == '' || $phone == '' || $message == '') {
    $_SESSION['contact_msg'] = '<div class="alert alert-danger">❌ Please fill in all required fields.</div>';
    header('Location: contact.php');
    exit;
}

$name    = mysqli_real_escape_string($coni, $name);
$email   = mysqli_real_escape_string($coni, $email);
$phone   = mysqli_real_escape_string($coni, $phone);
$message = mysqli_real_escape_string($coni, $message);

$sql = "INSERT INTO contact_messages (name, email, phone, message)
        VALUES ('$name', '$email', '$phone', '$message')";

if (mysqli_query($coni, $sql)) {
    $_SESSION['contact_msg'] =
        '<div class="alert alert-success">✅ Thank you, <strong>' . htmlspecialchars($name) . '</strong>! '
        . 'Your message has been received. We’ll get back to you soon.</div>';
} else {
    $_SESSION['contact_msg'] =
        '<div class="alert alert-danger">❌ Unable to send your message. Please try again later.</div>';
}

header('Location: contact.php');
exit;
?>
