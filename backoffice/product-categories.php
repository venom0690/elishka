<?php
$page = "catalog";
$fun = "categories";
include_once('head_nav.php');
include_once('config.php');

// Fetch Stats
$categoryCount       = mysqli_fetch_assoc(mysqli_query($coni, "SELECT COUNT(*) AS cnt FROM categories"))['cnt'];
$subcategoryCount    = mysqli_fetch_assoc(mysqli_query($coni, "SELECT COUNT(*) AS cnt FROM subcategories"))['cnt'];
$classificationCount = mysqli_fetch_assoc(mysqli_query($coni, "SELECT COUNT(*) AS cnt FROM classifications"))['cnt'];
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card clickable-card" onclick="showTable('categories')">
                        <div class="card-body text-center">
                            <h5>Categories</h5>
                            <h2><?= $categoryCount ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card clickable-card" onclick="showTable('subcategories')">
                        <div class="card-body text-center">
                            <h5>Subcategories</h5>
                            <h2><?= $subcategoryCount ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card clickable-card" onclick="showTable('classifications')">
                        <div class="card-body text-center">
                            <h5>Classifications</h5>
                            <h2><?= $classificationCount ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Tables -->
            <div id="data-tables" style="display:none; margin-top:20px;">

                <!-- Categories -->
                <div id="categories-table" style="display:none;">
                    <h5>All Categories</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Show in Navigation Menu</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $res = mysqli_query($coni, "SELECT * FROM categories");
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['name']}</td>
                                    <td>" . htmlspecialchars(substr($row['description'], 0, 60)) . "...</td>
                                    <td>";
                                        if (!empty($row['image_path'])) {
                                            echo "<img src='{$row['image_path']}' alt='{$row['name']}' width='80'>";
                                        } else {
                                            echo "<em>No image</em>";
                                        }
                            echo "    </td>
                                    <td>" . ($row['show_in_nav'] ? "✅ Yes" : "❌ No") . "</td>
                                    <td>
                                        <a href='view_category.php?id={$row['id']}' class='btn btn-info btn-sm'>View</a>
                                        <a href='edit_category.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='delete_category.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>

                <!-- Subcategories -->
                <div id="subcategories-table" style="display:none;">
                    <h5>All Subcategories</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Parent Category</th>
                                <th>Name</th>
                               <th>Show in Navigation Menu</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $res = mysqli_query($coni, "
                            SELECT s.id, s.name, s.show_in_nav, c.name AS category_name 
                            FROM subcategories s 
                            JOIN categories c ON s.category_id = c.id
                        ");
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['category_name']}</td>
                                    <td>{$row['name']}</td>
                                    <td>" . ($row['show_in_nav'] ? "✅ Yes" : "❌ No") . "</td>
                                    <td>
                                        <a href='view_subcategory.php?id={$row['id']}' class='btn btn-info btn-sm'>View</a>
                                        <a href='edit_subcategory.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='delete_subcategory.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>

                <!-- Classifications -->
                <div id="classifications-table" style="display:none;">
                    <h5>All Classifications</h5>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Type</th>
                                <th>Value</th>
                              <th>Show in Navigation Menu</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $res = mysqli_query($coni, "SELECT * FROM classifications");
                        while ($row = mysqli_fetch_assoc($res)) {
                            echo "<tr>
                                    <td>{$row['id']}</td>
                                    <td>{$row['type']}</td>
                                    <td>{$row['value']}</td>
                                    <td>" . ($row['show_in_nav'] ? "✅ Yes" : "❌ No") . "</td>
                                    <td>
                                        <a href='view_classification.php?id={$row['id']}' class='btn btn-info btn-sm'>View</a>
                                        <a href='edit_classification.php?id={$row['id']}' class='btn btn-warning btn-sm'>Edit</a>
                                        <a href='delete_classification.php?id={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                                    </td>
                                  </tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Add Form -->
            <div class="col-xl mt-4">
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bx bx-category me-2"></i>Add Category, Subcategory, or Classification</h5>
                        <small class="text-muted">Elleishka Bags & Clutches</small>
                    </div>
                    <div class="card-body">
                        <form action="process_catalog.php" method="POST" enctype="multipart/form-data" id="catalogForm">

                            <div class="mb-3">
                                <label class="form-label">Data Type</label>
                                <select id="catalog-type" name="type" class="form-select" required onchange="toggleFields(this.value)">
                                    <option value="">Select Type</option>
                                    <option value="category">Category</option>
                                    <option value="subcategory">Subcategory</option>
                                    <option value="classification">Classification</option>
                                </select>
                            </div>

                            <!-- Name -->
                            <div class="mb-3" id="category-name-field" style="display: none;">
                                <label class="form-label">Name</label>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Enter name" />
                            </div>

                            <!-- Description -->
                            <div class="mb-3" id="category-description-field" style="display: none;">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Enter description"></textarea>
                            </div>

                            <!-- Image -->
                            <div class="mb-3" id="category-image-field" style="display: none;">
                                <label class="form-label">Category Image</label>
                                <input type="file" name="image" class="form-control" />
                            </div>

                            <!-- Parent Category -->
                            <div class="mb-3" id="parent-category-field" style="display: none;">
                                <label class="form-label">Parent Category</label>
                                <select name="category_id" class="form-select">
                                    <option value="">Select Parent Category</option>
                                    <?php
                                    $categories = mysqli_query($coni, "SELECT id, name FROM categories");
                                    while ($row = mysqli_fetch_assoc($categories)) {
                                        echo "<option value='{$row['id']}'>{$row['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <!-- Classification Fields -->
                            <div id="classification-fields" style="display: none;">
                                <div class="mb-3">
                                    <label class="form-label">Classification Type</label>
                                    <input type="text" name="classification_type" class="form-control" placeholder="e.g., Occasion" />
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Classification Value</label>
                                    <input type="text" name="classification_value" class="form-control" placeholder="e.g., Work / Professional" />
                                </div>
                            </div>

                            <!-- Show in NAV -->
                            <div class="mb-3" id="show-in-nav-field" style="display:none;">
                                <label class="form-label">Show in Home Navigation?</label>
                                <select name="show_in_nav" class="form-select">
                                    <option value="0" selected>No</option>
                                    <option value="1">Yes</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-check-circle me-1"></i> Save Data
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>

<script>
function toggleFields(value) {
    document.getElementById('category-name-field').style.display = (value === 'category' || value === 'subcategory') ? 'block' : 'none';
    document.getElementById('category-description-field').style.display = (value === 'category') ? 'block' : 'none';
    document.getElementById('category-image-field').style.display = (value === 'category') ? 'block' : 'none';
    document.getElementById('parent-category-field').style.display = (value === 'subcategory') ? 'block' : 'none';
    document.getElementById('classification-fields').style.display = (value === 'classification') ? 'block' : 'none';
    document.getElementById('show-in-nav-field').style.display = (value === 'category' || value === 'subcategory' || value === 'classification') ? 'block' : 'none';
}

function showTable(tableType) {
    document.getElementById('data-tables').style.display = 'block';
    document.getElementById('categories-table').style.display = (tableType === 'categories') ? 'block' : 'none';
    document.getElementById('subcategories-table').style.display = (tableType === 'subcategories') ? 'block' : 'none';
    document.getElementById('classifications-table').style.display = (tableType === 'classifications') ? 'block' : 'none';
}
</script>
