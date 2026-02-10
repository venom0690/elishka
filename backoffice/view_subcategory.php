<?php
$page = "catalog";
$fun = "categories";
include_once('head_nav.php');
include_once('config.php');

if (!isset($_GET['id'])) {
    header('Location: product-categories.php');
    exit();
}

$id = (int)$_GET['id'];
$res = mysqli_query($coni, "
    SELECT s.*, c.name AS category_name 
    FROM subcategories s 
    JOIN categories c ON s.category_id = c.id
    WHERE s.id = $id
");
$subcategory = mysqli_fetch_assoc($res);

if (!$subcategory) {
    echo "<div class='alert alert-danger'>Subcategory not found.</div>";
    exit();
}
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="container mt-4">
                <h3>View Subcategory Details</h3>
                <table class="table table-bordered">
                    <tr><th>ID</th><td><?= $subcategory['id'] ?></td></tr>
                    <tr><th>Parent Category</th><td><?= htmlspecialchars($subcategory['category_name']) ?></td></tr>
                    <tr><th>Name</th><td><?= htmlspecialchars($subcategory['name']) ?></td></tr>
                </table>
                <a href="product-categories.php" class="btn btn-secondary">Back to Catalog</a>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
