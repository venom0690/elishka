<?php
$page = "marketing";
$fun  = "banners";
include_once('head_nav.php');
include_once('config.php');

$id     = isset($_GET['id']) ? intval($_GET['id']) : 0;
$banner = null;
$slides = [];

if ($id > 0) {
    $res = mysqli_query($coni, "SELECT * FROM banners WHERE id=$id");
    $banner = mysqli_fetch_assoc($res);

    $slideRes = mysqli_query($coni, "SELECT * FROM banner_slides WHERE banner_id=$id ORDER BY slide_no ASC");
    while ($s = mysqli_fetch_assoc($slideRes)) {
        $slides[$s['slide_no']] = $s;
    }
}
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-image me-2"></i>
                <?php echo $id ? "Edit Banner" : "Create New Banner"; ?>
            </h4>

            <div class="col-xl">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?php echo $id ? "Modify Banner Details" : "Add New Banner"; ?></h5>
                        <small class="text-muted">Elleishka Banners</small>
                    </div>
                    <div class="card-body">
                        <form method="post" action="banner_action.php" enctype="multipart/form-data">
                            <input type="hidden" name="id" value="<?php echo $id; ?>">

                            <!-- Show on Home -->
                            <div class="mb-3">
                                <label class="form-label">Show on Home Page?</label>
                                <select name="show_on_home" class="form-select">
                                    <option value="0" <?php echo (isset($banner['show_on_home']) && !$banner['show_on_home']) ? "selected" : ""; ?>>No</option>
                                    <option value="1" <?php echo (isset($banner['show_on_home']) && $banner['show_on_home']) ? "selected" : ""; ?>>Yes</option>
                                </select>
                            </div>

                            <hr>
                            <h5 class="mb-3">Slides (3 required)</h5>

                            <?php for ($i = 1; $i <= 3; $i++): 
                                $s = isset($slides[$i]) ? $slides[$i] : [];
                            ?>
                            <div class="border rounded p-3 mb-4">
                                <h6>Slide <?php echo $i; ?></h6>

                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="slides[<?php echo $i; ?>][title]"
                                           value="<?php echo isset($s['title']) ? htmlspecialchars($s['title']) : ''; ?>"
                                           class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Subtitle</label>
                                    <input type="text" name="slides[<?php echo $i; ?>][subtitle]"
                                           value="<?php echo isset($s['subtitle']) ? htmlspecialchars($s['subtitle']) : ''; ?>"
                                           class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="slides[<?php echo $i; ?>][description]" class="form-control" rows="2"><?php
                                        echo isset($s['description']) ? htmlspecialchars($s['description']) : '';
                                    ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">CTA Text</label>
                                    <input type="text" name="slides[<?php echo $i; ?>][cta_text]"
                                           value="<?php echo isset($s['cta_text']) ? htmlspecialchars($s['cta_text']) : ''; ?>"
                                           class="form-control">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Upload Image</label>
                                    <input type="file" name="images[<?php echo $i; ?>]" class="form-control" accept="image/*" <?php echo $id ? "" : "required"; ?>>
                                    <?php if (!empty($s['image_path'])): ?>
                                        <p class="mt-2">Existing:</p>
                                        <img src="../<?php echo htmlspecialchars($s['image_path']); ?>" width="150" class="border rounded">

                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endfor; ?>

                            <button type="submit" name="save" class="btn btn-primary">
                                <i class="bx bx-check-circle me-1"></i> Save Banner
                            </button>
                            <a href="banners.php" class="btn btn-secondary">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>
