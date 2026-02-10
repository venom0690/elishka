<?php
include 'config.php';

// Add Subcategory
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = intval($_POST['category_id']);
    $name = mysqli_real_escape_string($coni, $_POST['name']);
    mysqli_query($coni, "INSERT INTO subcategories (category_id, name) VALUES ($category_id, '$name')");
    echo "<p>Subcategory added successfully.</p>";
}

// Fetch categories to choose from
$categories = mysqli_query($coni, "SELECT * FROM categories");

echo "<h2>Add Subcategory</h2>
<form method='post'>
    Name: <input type='text' name='name' required><br><br>
    Category: <select name='category_id'>";
while ($cat = mysqli_fetch_assoc($categories)) {
    echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
}
echo "</select><br><br>
    <input type='submit' value='Add Subcategory'>
</form>";
?>