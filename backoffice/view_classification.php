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
$res = mysqli_query($coni, "SELECT * FROM classifications WHERE id = $id");
$classification = mysqli_fetch_assoc($res);

if (!$classification) {
    echo "<div class='alert alert-danger'>Classification not found.</div>";
    exit();
}
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="container mt-4">
                <h3>View Classification Details</h3>
                <table class="table table-bordered">
                    <tr><th>ID</th><td><?= $classification['id'] ?></td></tr>
                    <tr><th>Type</th><td><?= htmlspecialchars($classification['type']) ?></td></tr>
                    <tr><th>Value</th><td><?= htmlspecialchars($classification['value']) ?></td></tr>
                </table>
                <a href="product-categories.php" class="btn btn-secondary">Back to Catalog</a>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
