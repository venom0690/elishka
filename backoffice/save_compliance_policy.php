<?php
include_once('config.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: settings-compliance.php");
    exit;
}

$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$content = isset($_POST['content']) ? $_POST['content'] : '';
$display_on_web = (isset($_POST['display_on_web']) && $_POST['display_on_web'] === 'Yes') ? 'Yes' : 'No';
$updated_at = date('Y-m-d H:i:s');

// Ensure table exists (safe to run every time)
$createTable = "CREATE TABLE IF NOT EXISTS compliance_policy (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content LONGTEXT NOT NULL,
    display_on_web ENUM('Yes','No') DEFAULT 'No',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
mysqli_query($coni, $createTable);

// Use prepared statement to insert
$stmt = $coni->prepare("INSERT INTO compliance_policy (title, content, display_on_web, updated_at) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    header("Location: settings-compliance.php?msg=error");
    exit;
}
$stmt->bind_param('ssss', $title, $content, $display_on_web, $updated_at);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    header("Location: settings-compliance.php?msg=success");
} else {
    header("Location: settings-compliance.php?msg=error");
}
exit;
