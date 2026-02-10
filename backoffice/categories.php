categories.php (Example: Add/Edit/Delete Categories)
<?php
include 'config.php';  // Contains mysqli_connect()

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($coni, $_POST['name']);
    mysqli_query($coni, "INSERT INTO categories (name) VALUES ('$name')");
    echo "<p>Category added successfully.</p>";
}

// Display existing categories
$result = mysqli_query($coni, "SELECT * FROM categories");

echo "<h2>Categories</h2>
<form method='post'>
    Category Name: <input type='text' name='name' required>
    <input type='submit' value='Add Category'>
</form><br>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: {$row['id']} | Name: {$row['name']}<br>";
}
?>