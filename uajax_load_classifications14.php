<?php
// ===============================================
// uajax_load_classifications.php — one image per classification, fixed scroll end
// ===============================================
error_reporting(E_ALL);
ini_set('display_errors', 1);
include_once(__DIR__ . '/config.php');

$offset = isset($_POST['offset']) ? intval($_POST['offset']) : 0;
$limit  = isset($_POST['limit']) ? intval($_POST['limit']) : 8;

// Directories
$thumbDir = __DIR__ . '/backoffice/thumbs/';
$webThumb = 'backoffice/thumbs/';
if (!is_dir($thumbDir)) @mkdir($thumbDir, 0755, true);

function logError($msg) {
    @file_put_contents(
        __DIR__ . '/backoffice/thumbs/errors.log',
        "[" . date('Y-m-d H:i:s') . "] $msg\n",
        FILE_APPEND
    );
}

// Fetch classifications
$q = "SELECT id, type, value 
      FROM classifications
      WHERE show_in_nav = 1
      ORDER BY id ASC
      LIMIT $offset, $limit";
$res = mysqli_query($coni, $q);

if (!$res) {
    logError("SQL ERROR: " . mysqli_error($coni));
    echo "Database error: " . mysqli_error($coni);
    http_response_code(500);
    exit;
}

// If no classifications left, return blank — this stops infinite scroll
if (mysqli_num_rows($res) == 0) {
    exit;
}

while ($c = mysqli_fetch_assoc($res)) {

    $cid = intval($c['id']);
    $display_img = 'assets/img/default-category.jpg'; // default fallback

    // Find the first product image linked to this classification
    $pq = "SELECT p.image_path, p.category_id
           FROM products p
           INNER JOIN product_classifications pc 
                ON pc.product_id = p.id
           WHERE pc.classification_id = $cid 
             AND p.image_path IS NOT NULL
           ORDER BY p.id ASC
           LIMIT 1";
    $pr = mysqli_query($coni, $pq);

    if ($pr && mysqli_num_rows($pr) > 0) {

        $prow = mysqli_fetch_assoc($pr);
        $catId = intval($prow['category_id']);

        $weborig = 'backoffice/uploads/products/' . $catId . '/' . basename($prow['image_path']);
        $absPath = __DIR__ . '/' . $weborig;

        if (file_exists($absPath)) {
            $display_img = $weborig;
        }
    }

    // Output classification card
    ?>
    <div class="col-sm-6 col-lg-3 product-item">
        <div class="single-product-item">

            <figure class="product-thumb">
                <a href="classification-products.php?id=<?php echo $cid; ?>">

                    <!-- ⭐ Uniform image wrapper applied -->
                    <div class="equal-thumb">
                        <img loading="lazy"
                             src="<?php echo htmlspecialchars($display_img); ?>"
                             alt="<?php echo htmlspecialchars($c['value']); ?>"
                             class="img-fluid">
                    </div>
                    <!-- ⭐ End wrapper -->

                </a>
            </figure>

            <div class="product-details text-center">
                <h2>
                    <a href="classification-products.php?id=<?php echo $cid; ?>">
                        <?php echo htmlspecialchars($c['value']); ?>
                    </a>
                </h2>

                <p class="short-desc">
                    <?php
                    $desc = "Curated collection of " . htmlspecialchars($c['value']);
                    $words = explode(' ', $desc);
                    $short = implode(' ', array_slice($words, 0, 10));
                    echo htmlspecialchars($short);
                    if (count($words) > 10) echo '...';
                    ?>
                </p>

                <a href="classification-products.php?id=<?php echo $cid; ?>" class="btn btn-primary">
                    Explore Now
                </a>
            </div>

            <span class="product-bedge"><?php echo htmlspecialchars($c['type']); ?></span>

        </div>
    </div>
    <?php
}
?>
