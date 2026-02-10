<?php
include_once('config.php');

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize input
    $title         = mysqli_real_escape_string($coni, $_POST['title']);
    $content       = mysqli_real_escape_string($coni, $_POST['content']);
    $display_on_web= mysqli_real_escape_string($coni, $_POST['display_on_web']);
    $updated_at    = date('Y-m-d H:i:s');

    // Check if a policy already exists
    $checkQuery = "SELECT id FROM refund_policy ORDER BY updated_at DESC LIMIT 1";
    $checkResult = mysqli_query($coni, $checkQuery);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        // Update existing policy
        $row = mysqli_fetch_assoc($checkResult);
        $policy_id = $row['id'];

        $updateQuery = "UPDATE refund_policy 
                        SET title='$title', content='$content', display_on_web='$display_on_web', updated_at='$updated_at'
                        WHERE id='$policy_id'";
        $saveResult = mysqli_query($coni, $updateQuery);

    } else {
        // Insert new policy
        $insertQuery = "INSERT INTO refund_policy (title, content, display_on_web, updated_at)
                        VALUES ('$title', '$content', '$display_on_web', '$updated_at')";
        $saveResult = mysqli_query($coni, $insertQuery);
    }

    // Redirect back with status
    if ($saveResult) {
        header("Location: settings-returns.php?msg=success");
        exit;
    } else {
        header("Location: settings-returns.php?msg=fail");
        exit;
    }
} else {
    // If accessed directly, redirect to edit page
    header("Location: settings-returns.php");
    exit;
}
?>
