<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = mysqli_real_escape_string($coni, $_POST['type']);
    $value = mysqli_real_escape_string($coni, $_POST['value']);
    mysqli_query($coni, "INSERT INTO classifications (type, value) VALUES ('$type', '$value')");
    echo "<p>Classification added successfully.</p>";
}

echo "<h2>Add Classification</h2>
<form method='post'>
    Type (e.g., Occasion, Style): <input type='text' name='type' required><br><br>
    Value (e.g., Work / Professional): <input type='text' name='value' required><br><br>
    <input type='submit' value='Add Classification'>
</form>";
?>