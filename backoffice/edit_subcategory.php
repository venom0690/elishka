<?php
ob_start(); 
$page = "catalog";
$fun = "categories";
include_once('head_nav.php');
include_once('config.php');

if (!isset($_GET['id'])) {
    header('Location: product-categories.php');
    exit();
}

$id = (int)$_GET['id'];
$res = mysqli_query($coni, "SELECT * FROM subcategories WHERE id = $id");
$subcategory = mysqli_fetch_assoc($res);

if (!$subcategory) {
    echo "<div class='alert alert-danger'>Subcategory not found.</div>";
    ob_end_flush();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($coni, $_POST['name']);
    $category_id = (int)$_POST['category_id'];
    mysqli_query($coni, "UPDATE subcategories SET name = '$name', category_id = $category_id WHERE id = $id");
    header('Location: product-categories.php');
    ob_end_flush();
    exit;
}

$categories = mysqli_query($coni, "SELECT id, name FROM categories");
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="container mt-4">
                <h3>Edit Subcategory</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label>Parent Category</label>
                        <select name="category_id" class="form-select" required>
                            <?php while ($cat = mysqli_fetch_assoc($categories)) { ?>
                                <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $subcategory['category_id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($subcategory['name']) ?>" class="form-control" required />
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="product-categories.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>

<?php ob_end_flush();  ?>
