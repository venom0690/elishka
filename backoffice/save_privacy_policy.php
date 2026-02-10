<?php
include('config.php'); // Your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $title          = mysqli_real_escape_string($coni, $_POST['title']);
    $content        = mysqli_real_escape_string($coni, $_POST['content']);
    $display_on_web = mysqli_real_escape_string($coni, $_POST['display_on_web']);
    $updated_at     = date('Y-m-d H:i:s');  // Set current timestamp

    // Check if a policy already exists
    $checkQuery = "SELECT id FROM privacy_policy ORDER BY updated_at DESC LIMIT 1";
    $checkResult = mysqli_query($coni, $checkQuery);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        // Update existing policy
        $policy = mysqli_fetch_assoc($checkResult);
        $policyId = $policy['id'];

        $updateQuery = "UPDATE privacy_policy 
                        SET title = '$title', 
                            content = '$content', 
                            display_on_web = '$display_on_web', 
                            updated_at = '$updated_at' 
                        WHERE id = $policyId";

        if (mysqli_query($coni, $updateQuery)) {
            header('Location: privacy-policy.php?msg=success');
            exit();
        } else {
            echo "Error updating policy: " . mysqli_error($coni);
        }
    } else {
        // Insert new policy
        $insertQuery = "INSERT INTO privacy_policy (title, content, display_on_web, updated_at) 
                        VALUES ('$title', '$content', '$display_on_web', '$updated_at')";

        if (mysqli_query($coni, $insertQuery)) {
            header('Location: privacy-policy.php?msg=success');
            exit();
        } else {
            echo "Error inserting policy: " . mysqli_error($coni);
        }
    }
}
?>
