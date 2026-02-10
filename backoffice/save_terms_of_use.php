<?php
include('config.php'); // Your DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $title          = mysqli_real_escape_string($coni, $_POST['title']);
    $content        = mysqli_real_escape_string($coni, $_POST['content']);
    $display_on_web = mysqli_real_escape_string($coni, $_POST['display_on_web']);
    $updated_at     = date('Y-m-d H:i:s');  // Set current timestamp

    // Check if a terms of use record already exists
    $checkQuery = "SELECT id FROM terms_of_use ORDER BY updated_at DESC LIMIT 1";
    $checkResult = mysqli_query($coni, $checkQuery);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        // Update existing record
        $record = mysqli_fetch_assoc($checkResult);
        $recordId = $record['id'];

        $updateQuery = "UPDATE terms_of_use 
                        SET title = '$title', 
                            content = '$content', 
                            display_on_web = '$display_on_web', 
                            updated_at = '$updated_at' 
                        WHERE id = $recordId";

        if (mysqli_query($coni, $updateQuery)) {
            header('Location: terms-use.php?msg=success');
            exit();
        } else {
            echo "Error updating terms of use: " . mysqli_error($coni);
        }
    } else {
        // Insert new record
        $insertQuery = "INSERT INTO terms_of_use (title, content, display_on_web, updated_at) 
                        VALUES ('$title', '$content', '$display_on_web', '$updated_at')";

        if (mysqli_query($coni, $insertQuery)) {
            header('Location: terms-use.php?msg=success');
            exit();
        } else {
            echo "Error inserting terms of use: " . mysqli_error($coni);
        }
    }
}
?>
