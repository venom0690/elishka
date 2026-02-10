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
$res = mysqli_query($coni, "SELECT * FROM categories WHERE id = $id");
$category = mysqli_fetch_assoc($res);

if (!$category) {
    echo "<div class='alert alert-danger'>Category not found.</div>";
    ob_end_flush();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($coni, $_POST['name']);
    $description = mysqli_real_escape_string($coni, $_POST['description']);

    $image_sql = "";
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = "uploads/categories/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_name = basename($_FILES['image']['name']);
        $new_file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $file_name);
        $file_path = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $file_path)) {
            $image_sql = ", image_path = '" . mysqli_real_escape_string($coni, $file_path) . "'";
        }
    }

    $sql = "UPDATE categories SET name = '$name', description = '$description' $image_sql WHERE id = $id";
    mysqli_query($coni, $sql);

    header('Location: product-categories.php');
    ob_end_flush();
    exit;
}
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="container mt-4">
                <h3>Edit Category</h3>
                <form id="editForm" method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" class="form-control" required />
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required><?php echo isset($category['description']) ? htmlspecialchars($category['description']) : ''; ?></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label><br>
        <?php if (!empty($category['image_path'])): ?>
            <img src="<?php echo htmlspecialchars($category['image_path']); ?>" alt="Category Image" width="100" class="mb-2" /><br>
        <?php endif; ?>
        <input type="file" name="image" class="form-control" />
    </div>

    <div class="progress mb-3" style="display:none; height:25px;">
        <div id="progressBar" class="progress-bar" role="progressbar" style="width:0%;">0%</div>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="product-categories.php" class="btn btn-secondary">Cancel</a>
</form>

<script>
document.getElementById("editForm").addEventListener("submit", function(e) {
    e.preventDefault();

    var form = e.target;
    var formData = new FormData(form);

    var xhr = new XMLHttpRequest();
    var progressBar = document.getElementById("progressBar");
    var progressContainer = document.querySelector(".progress");

    progressContainer.style.display = "block";

    xhr.upload.onprogress = function(e) {
        if (e.lengthComputable) {
            var percent = Math.round((e.loaded / e.total) * 100);
            progressBar.style.width = percent + "%";
            progressBar.textContent = percent + "%";
        }
    };

    xhr.onload = function() {
        if (xhr.status === 200) {
            // redirect after success
            window.location.href = "product-categories.php";
        } else {
            alert("Upload failed. Please try again.");
        }
    };

    xhr.open("POST", window.location.href, true);
    xhr.send(formData);
});
</script>

            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>

<?php
ob_end_flush();
?>
