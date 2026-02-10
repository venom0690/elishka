<?php
// ===============================
// index.php - Debug-Enhanced
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();
$page = 'home';

include_once('head_nav.php');
include_once(__DIR__ . '/config.php');

// thumb settings
$thumbDir = __DIR__ . '/backoffice/thumbs/';
$webThumbPath = 'backoffice/thumbs/';
if (!is_dir($thumbDir)) @mkdir($thumbDir, 0755, true);

function logError($msg) {
    @file_put_contents(__DIR__ . '/backoffice/thumbs/errors.log', "[" . date('Y-m-d H:i:s') . "] $msg\n", FILE_APPEND);
}

// initial limits
$limit = 8;
?>
<!-- == Search Box Area == -->
<div class="body-popup-modal-area">
    <span class="modal-close"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
    <div class="modal-container d-flex">
        <div class="search-box-area">
            <div class="search-box-form">
                <form action="search.php" method="get">
                    <input type="search" name="q" placeholder="type keyword and hit enter"/>
                    <button class="btn" type="submit"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
// == Banner ==
$banner_query = "SELECT * FROM banners WHERE show_on_home=1 AND status='active' ORDER BY id DESC LIMIT 1";
$banner = mysqli_fetch_assoc(mysqli_query($coni, $banner_query));
if ($banner):
    $slides = mysqli_query($coni, "SELECT * FROM banner_slides WHERE banner_id=" . intval($banner['id']) . " ORDER BY slide_no ASC");
?>
<section id="banner-area" class="banner__3">
  <div class="container-fluid"><div class="row"><div class="col-lg-12">
    <div id="banner-carousel" class="owl-carousel">
      <?php while ($slide = mysqli_fetch_assoc($slides)): ?>
        <div class="single-carousel-wrap home_4_slide_<?php echo intval($slide['slide_no']); ?>">
          <div class="banner-caption">
            <?php if (!empty($slide['subtitle'])): ?><h4><?php echo htmlspecialchars($slide['subtitle']); ?></h4><?php endif;?>
            <?php if (!empty($slide['title'])): ?><h2><?php echo htmlspecialchars($slide['title']); ?></h2><?php endif;?>
            <?php if (!empty($slide['description'])): ?><p><?php echo htmlspecialchars($slide['description']); ?></p><?php endif;?>
            <?php if (!empty($slide['cta_text'])): ?>
              <a href="shop.php" class="btn-long-arrow"><?php echo htmlspecialchars($slide['cta_text']); ?></a>
            <?php endif;?>
          </div>
        </div>
      <?php endwhile;?>
    </div>
  </div></div></div>
</section>
<?php endif; ?>


<!-- == Section B: Categories == -->
<div id="exclusive-categories-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="row"><div class="col-lg-12 text-center">
      <div class="section-title">
        <h2>Explore Elleishka by Categories</h2>
        <p>Each category unveils a unique story • Curated designs that define your style.</p>
      </div>
    </div></div>

    <div class="products-wrapper products-gird" id="categories-section" data-offset="0" data-limit="<?php echo $limit; ?>">
      <div class="row custom-padding" id="categories-list"></div>
      <div class="row"><div class="col-12 text-center"><div class="loader small" id="categories-loader" style="display:none">Loading...</div></div></div>
    </div>
  </div>
</div>

<!-- == Section C: Classifications == -->
<div id="exclusive-classifications-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="row"><div class="col-lg-12 text-center">
      <div class="section-title">
        <h2>Elleishka – By Type • By Occasion • By Style</h2>
        <p>Explore thoughtfully designed pieces • Timeless fashion for every moment.</p>
      </div>
    </div></div>

    <div class="products-wrapper products-gird" id="classes-section" data-offset="0" data-limit="<?php echo $limit; ?>">
      <div class="row custom-padding" id="classes-list"></div>
      <div class="row"><div class="col-12 text-center"><div class="loader small" id="classes-loader" style="display:none">Loading...</div></div></div>
    </div>
  </div>
</div>

<!-- == Section A: Products == -->
<div id="featured-products-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="row"><div class="col-lg-12 text-center">
      <div class="section-title">
        <h2>Elleishka Signature Collections</h2>
        <p>Curated Luxury • Modern Silhouettes • Timeless Appeal • Iconic Charm</p>
      </div>
    </div></div>

    <div class="products-wrapper products-gird" id="products-section" data-offset="0" data-limit="<?php echo $limit; ?>">
      <div class="row custom-padding" id="products-list"></div>
      <div class="row"><div class="col-12 text-center"><div class="loader small" id="products-loader" style="display:none">Loading...</div></div></div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>

<style>
.lazy-card { opacity: 0; transform: translateY(8px); transition: opacity .35s ease, transform .35s ease; }
.lazy-card.show { opacity: 1; transform: translateY(0); }
.loader.small { padding: 10px 0; color: #666; }

/* ======================================================
   NEW — Uniform Image Size for Bags, Clutches, Products
   ====================================================== */
.equal-thumb {
    width: 100%;
    height: 320px; /* Adjust height as needed */
    overflow: hidden;
    border-radius: 10px;
    display: flex;
    justify-content: center;
    align-items: center;
    background: #f8f8f8;
}

.equal-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
jQuery(function($){
  var product = { offset:0, limit: <?php echo $limit; ?>, loading:false, finished:false };
  var category = { offset:0, limit: <?php echo $limit; ?>, loading:false, finished:false };
  var classes = { offset:0, limit: <?php echo $limit; ?>, loading:false, finished:false };

  function showLoader(which, on) {
    $('#' + which + '-loader').toggle(on);
  }

  function appendHtml(target, html) {
    if (!html.trim()) return;
    var $nodes = $(html);
    $nodes.addClass('lazy-card');
    $(target).append($nodes);
    setTimeout(() => $nodes.addClass('show'), 20);
  }

  function loadProducts(){
    if (product.loading || product.finished) return;
    product.loading = true; showLoader('products', true);
    $.post('ajax_load_more_products14.php', { offset: product.offset, limit: product.limit }, function(resp){
      showLoader('products', false);
      product.loading = false;
      if ($.trim(resp) === '') { product.finished = true; return; }
      appendHtml('#products-list', resp);
      product.offset += product.limit;
    }).fail(function(xhr){
      console.error('Product load failed:', xhr.responseText);
      showLoader('products', false);
    });
  }

  function loadCategories(){
    if (category.loading || category.finished) return;
    category.loading = true; showLoader('categories', true);
    $.post('uajax_load_categories14.php', { offset: category.offset, limit: category.limit }, function(resp){
      showLoader('categories', false);
      category.loading = false;
      if ($.trim(resp) === '') { category.finished = true; return; }
      appendHtml('#categories-list', resp);
      category.offset += category.limit;
    }).fail(function(xhr){
      console.error('Category load failed:', xhr.responseText);
      showLoader('categories', false);
    });
  }

  function loadClasses(){
    if (classes.loading || classes.finished) return;
    classes.loading = true; showLoader('classes', true);
    $.post('uajax_load_classifications14.php', { offset: classes.offset, limit: classes.limit }, function(resp){
      showLoader('classes', false);
      classes.loading = false;
      if ($.trim(resp) === '') { classes.finished = true; return; }
      appendHtml('#classes-list', resp);
      classes.offset += classes.limit;
    }).fail(function(xhr){
      console.error('Classifications load failed:', xhr.responseText);
      showLoader('classes', false);
    });
  }

  // Initial load
  loadCategories();
  loadClasses();
  loadProducts();

  $(window).on('scroll', function(){
    var viewportBottom = $(window).scrollTop() + $(window).height();

    var prodBottom = $('#products-section').offset().top + $('#products-section').outerHeight();
    if (!product.loading && !product.finished && viewportBottom + 200 > prodBottom) loadProducts();

    var catBottom = $('#categories-section').offset().top + $('#categories-section').outerHeight();
    if (!category.loading && !category.finished && viewportBottom + 200 > catBottom) loadCategories();

    var classBottom = $('#classes-section').offset().top + $('#classes-section').outerHeight();
    if (!classes.loading && !classes.finished && viewportBottom + 200 > classBottom) loadClasses();
  });
});
</script>
