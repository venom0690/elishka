<?php
$page = "marketing";
$fun = "banners";
include_once('head_nav.php');
include_once('config.php');

// Fetch all banners
$res = mysqli_query($coni, "SELECT * FROM banners ORDER BY created_at DESC");
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-image me-2"></i>Admin: Banners Management
            </h4>

            <!-- Add New Banner -->
            <div class="mb-4">
                <a href="banner_form.php" class="btn btn-primary">Create New Banner</a>
            </div>

            <!-- Banners Table -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Show on Home</th>
                                <th>Status</th>
                                <th>Slides (Title + Image)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td>#<?= $row['id'] ?></td>
                                <td><?= $row['show_on_home'] ? '✅ Yes' : '❌ No' ?></td>
                                <td><?= ucfirst($row['status']) ?></td>
                                <td>
                                    <?php
                                    $slides = mysqli_query($coni, "SELECT * FROM banner_slides WHERE banner_id=" . intval($row['id']) . " ORDER BY slide_no ASC");
                                    while ($slide = mysqli_fetch_assoc($slides)) {
                                        echo "<div style='margin-bottom:8px;'>";
                                        echo "<strong>" . htmlspecialchars($slide['title']) . "</strong><br>";
                                        if (!empty($slide['subtitle'])) {
                                            echo "<em>" . htmlspecialchars($slide['subtitle']) . "</em><br>";
                                        }
                                        echo "<img src='../" . htmlspecialchars($slide['image_path']) . "' width='120' style='border:1px solid #ccc; margin-top:4px;'>";

                                        echo "</div>";
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a href="banner_form.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info">Edit</a>
                                    <a href="banner_action.php?action=retire&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" onclick="return confirm('Retire this banner?')">Retire</a>
                                    <a href="banner_action.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete permanently?')">Delete</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>
