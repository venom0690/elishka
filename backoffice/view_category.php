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
$res = mysqli_query($coni, "SELECT * FROM categories WHERE id = $id");
$category = mysqli_fetch_assoc($res);

if (!$category) {
    echo "<div class='alert alert-danger'>Category not found.</div>";
    exit();
}
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="container mt-4">
                <h3>Category Details</h3>
                <table class="table table-bordered table-striped">
                    <tr>
                        <th style="width:200px;">ID</th>
                        <td><?php echo $category['id']; ?></td>
                    </tr>
                    <tr>
                        <th>Name</th>
                        <td><?php echo htmlspecialchars($category['name']); ?></td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                    </tr>
                    <tr>
                        <th>Image</th>
                        <td>
                            <?php if (!empty($category['image_path'])): ?>
                                <img src="<?php echo htmlspecialchars($category['image_path']); ?>" alt="Category Image" style="max-width:200px; height:auto;" />
                            <?php else: ?>
                                <em>No image uploaded</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                </table>

                <a href="product-categories.php" class="btn btn-secondary">Back to Catalog</a>
                <a href="edit_category.php?id=<?php echo $category['id']; ?>" class="btn btn-primary">Edit Category</a>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
