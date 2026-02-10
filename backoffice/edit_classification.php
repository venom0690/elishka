<?php
$page = "catalog";
$fun = "categories";
include_once('config.php'); 


if (!isset($_GET['id'])) {
    header('Location: product-categories.php');
    exit();
}

$id = (int)$_GET['id'];
$res = mysqli_query($coni, "SELECT * FROM classifications WHERE id = $id");
$classification = mysqli_fetch_assoc($res);

if (!$classification) {
    header('Location: product-categories.php?error=notfound');
    exit();
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = mysqli_real_escape_string($coni, $_POST['type']);
    $value = mysqli_real_escape_string($coni, $_POST['value']);

    mysqli_query($coni, "UPDATE classifications SET type = '$type', value = '$value' WHERE id = $id");

    header('Location: product-categories.php?msg=updated');
    exit();
}


include_once('head_nav.php');
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="container mt-4">
                <h3>Edit Classification</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label>Type</label>
                        <input type="text" name="type" value="<?= htmlspecialchars($classification['type']) ?>" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label>Value</label>
                        <input type="text" name="value" value="<?= htmlspecialchars($classification['value']) ?>" class="form-control" required />
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="product-categories.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
