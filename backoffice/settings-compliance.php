<?php
$page = "settings";
$fun = "compliance";
include_once('head_nav.php');   // your admin header
include_once('config.php');

// Fetch the latest compliance policy if exists
$query  = "SELECT * FROM compliance_policy ORDER BY updated_at DESC LIMIT 1";
$result = mysqli_query($coni, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $policy = mysqli_fetch_assoc($result);
} else {
    $policy = [
        'title' => '',
        'content' => '',
        'display_on_web' => 'No',
        'updated_at' => date('Y-m-d H:i:s')
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Compliance Policy</title>
    <!-- CKEditor -->
    <script src="https://cdn.ckeditor.com/4.21.0/full/ckeditor.js"></script>
</head>
<body class="layout-wrapper layout-content-navbar">
    <div class="layout-page">
        <?php include_once('nav_search.php'); ?>

        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">

                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert <?php echo ($_GET['msg'] === 'success') ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                        <?php echo ($_GET['msg'] === 'success') ? '✅ Compliance policy saved successfully!' : '❌ Failed to save compliance policy.'; ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-xl">
                        <div class="container mt-3">
                            <h2>Edit Compliance Policy</h2>

                            <form method="post" action="save_compliance_policy.php">
                                <div class="form-group">
                                    <label for="policyTitle">Title</label>
                                    <input type="text" class="form-control" name="title" id="policyTitle"
                                           value="<?php echo htmlspecialchars($policy['title']); ?>" required>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="policyContent">Content</label>
                                    <textarea name="content" id="policyContent"><?php echo htmlspecialchars($policy['content']); ?></textarea>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="displayOnWebsite">Display on Website</label>
                                    <select class="form-control" name="display_on_web" id="displayOnWebsite" required>
                                        <option value="Yes" <?php echo ($policy['display_on_web'] === 'Yes') ? 'selected' : ''; ?>>Yes</option>
                                        <option value="No" <?php echo ($policy['display_on_web'] === 'No') ? 'selected' : ''; ?>>No</option>
                                    </select>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="updatedAt">Updated On</label>
                                    <input type="text" class="form-control" name="updated_at" id="updatedAt"
                                           value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">Save Policy</button>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <script>
        window.onload = function() {
            if (typeof CKEDITOR !== 'undefined') {
                CKEDITOR.replace('policyContent', {
                    removePlugins: 'elementspath',
                    resize_enabled: false
                });
            } else {
                console.error('CKEditor not loaded.');
            }
        };
    </script>
</body>
</html>
