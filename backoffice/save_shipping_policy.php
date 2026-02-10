<?php
include_once('config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title          = mysqli_real_escape_string($coni, $_POST['title']);
    $content        = mysqli_real_escape_string($coni, $_POST['content']);
    $display_on_web = mysqli_real_escape_string($coni, $_POST['display_on_web']);
    $updated_at     = date('Y-m-d H:i:s');

    // Check if a policy exists
    $checkQuery = "SELECT id FROM shipping_policy ORDER BY updated_at DESC LIMIT 1";
    $checkResult = mysqli_query($coni, $checkQuery);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $row = mysqli_fetch_assoc($checkResult);
        $policy_id = $row['id'];

        $updateQuery = "UPDATE shipping_policy 
                        SET title='$title', content='$content', display_on_web='$display_on_web', updated_at='$updated_at'
                        WHERE id='$policy_id'";
        $saveResult = mysqli_query($coni, $updateQuery);

    } else {
        $insertQuery = "INSERT INTO shipping_policy (title, content, display_on_web, updated_at)
                        VALUES ('$title', '$content', '$display_on_web', '$updated_at')";
        $saveResult = mysqli_query($coni, $insertQuery);
    }

    if ($saveResult) {
        header("Location: settings-shipping.php?msg=success");
        exit;
    } else {
        header("Location: settings-shipping.php?msg=fail");
        exit;
    }
} else {
    header("Location: settings-shipping.php");
    exit;
}
?>
