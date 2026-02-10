<?php
// ===================================================
// productsBy_subcategory.php  (PHP 5.4 compatible)
// ===================================================

error_reporting(E_ALL);
ini_set('display_errors', 1);

$page = 'subcategory';
include_once('head_nav.php');
include_once('config.php');

// --- Get subcategory ---
$subcat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$subcategory = null;
$category = null;
if ($subcat_id > 0) {
    $sub_sql = "SELECT * FROM subcategories WHERE id = " . $subcat_id;
    $sub_res = mysqli_query($coni, $sub_sql);
    if ($sub_res && mysqli_num_rows($sub_res) > 0) {
        $subcategory = mysqli_fetch_assoc($sub_res);
        $cat_sql = "SELECT * FROM categories WHERE id = " . (int)$subcategory['category_id'];
        $cat_res = mysqli_query($coni, $cat_sql);
        if ($cat_res && mysqli_num_rows($cat_res) > 0) {
            $category = mysqli_fetch_assoc($cat_res);
        }
    }
}

// --- Sorting setup ---
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'Position';
switch ($sort) {
    case 'Name Ascen': $orderBy = "ORDER BY p.name ASC"; break;
    case 'Name Decen': $orderBy = "ORDER BY p.name DESC"; break;
    case 'Price Ascen': $orderBy = "ORDER BY p.price ASC"; break;
    case 'Price Decen': $orderBy = "ORDER BY p.price DESC"; break;
    default: $orderBy = "ORDER BY p.id DESC";
}

$limit = 12;
?>

<!--== Title ==-->
<div id="page-title-area">
  <div class="container text-center">
    <div class="page-title-content">
      <h1><?php echo htmlspecialchars($subcategory ? $subcategory['name'] : 'Subcategory'); ?></h1>
      <ul class="breadcrumb">
        <li><a href="shopAll.php">Shop All</a></li>
        <li><a href="#" class="active"><?php echo htmlspecialchars($subcategory ? $subcategory['name'] : ''); ?></a></li>
      </ul>
    </div>
  </div>
</div>

<!--== Content ==-->
<div id="page-content-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="shop-page-content-wrap">

      <!-- Sort + View -->
      <div class="products-settings-option d-block d-md-flex mb-3">
        <div class="product-cong-left d-flex align-items-center">
          <ul class="product-view d-flex align-items-center">
            <li class="current column-gird"><i class="fa fa-bars fa-rotate-90"></i></li>
            <li class="box-gird"><i class="fa fa-th"></i></li>
            <li class="list"><i class="fa fa-list-ul"></i></li>
          </ul>
          <span class="show-items">Loading products...</span>
        </div>

        <div class="product-sort_by d-flex align-items-center mt-3 mt-md-0">
          <form id="sortForm">
            <input type="hidden" name="id" value="<?php echo $subcat_id; ?>">
            <label for="sort">Sort By:</label>
            <select name="sort" id="sort">
              <option value="Position" <?php if ($sort=='Position') echo 'selected'; ?>>Relevance</option>
              <option value="Name Ascen" <?php if ($sort=='Name Ascen') echo 'selected'; ?>>Name, A to Z</option>
              <option value="Name Decen" <?php if ($sort=='Name Decen') echo 'selected'; ?>>Name, Z to A</option>
              <option value="Price Ascen" <?php if ($sort=='Price Ascen') echo 'selected'; ?>>Price low to high</option>
              <option value="Price Decen" <?php if ($sort=='Price Decen') echo 'selected'; ?>>Price high to low</option>
            </select>
          </form>
        </div>
      </div>

      <div id="product-container" class="products-wrapper grid-view row"></div>

      <div class="text-center mt-4">
        <button id="loadMoreBtn" class="btn btn-outline-dark" style="min-width:180px;">Load More</button>
      </div>

    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>

<!--== Quick View Modal ==-->
<div class="modal fade" id="quickView" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <button type="button" class="close" data-dismiss="modal">
        <span><img src="assets/img/cancel.png" alt="Close"></span>
      </button>
      <div class="modal-body">
        <div id="quickViewContent"><p class="text-center">Loading...</p></div>
      </div>
    </div>
  </div>
</div>

<style>
.products-wrapper.list-view .product-item{width:100%;display:flex;align-items:center;text-align:left;margin-bottom:25px;}
.products-wrapper.list-view .product-thumb{width:35%;margin-right:25px;}
.products-wrapper.list-view .product-details{width:55%;}
.products-wrapper.list-view .product-meta{width:10%;text-align:right;}
.products-wrapper.list-view img{border-radius:10px;max-width:100%;}
</style>

<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script>
$(function(){
  var page = 1;
  var loading = false;
  var finished = false;
  var subcatId = <?php echo $subcat_id; ?>;
  var limit = <?php echo $limit; ?>;

  loadProducts();

  $('#loadMoreBtn').click(function(){
    if(!loading && !finished) loadProducts();
  });

  $('#sort').change(function(){
    page = 1;
    finished = false;
    $('#product-container').html('');
    loadProducts();
  });

  $('.product-view .list').click(function(){
    $('.products-wrapper').removeClass('grid-view').addClass('list-view');
  });
  $('.product-view .box-gird').click(function(){
    $('.products-wrapper').removeClass('list-view').addClass('grid-view');
  });

  function loadProducts(){
    loading = true;
    $('#loadMoreBtn').text('Loading...');
    var sort = $('#sort').val();

    $.ajax({
      url: 'fetch_subcategory_products.php',
      type: 'GET',
      data: { id: subcatId, page: page, sort: sort, limit: limit },
      success: function(data){
        if($.trim(data)==='' || data=='0'){
          finished = true;
          $('#loadMoreBtn').hide();
          if(page===1) $('#product-container').html('<p class="text-center w-100">No products found.</p>');
        } else {
          $('#product-container').append(data);
          page++;
        }
        $('#loadMoreBtn').text('Load More');
        loading = false;
      },
      error: function(){
        $('#loadMoreBtn').text('Retry');
        loading = false;
      }
    });
  }

  $(document).on('click','.btn-quickview',function(){
    var pid=$(this).data('id');
    $("#quickViewContent").html("<p class='text-center'>Loading...</p>");
    $.get("product-quickview.php",{id:pid},function(data){
      $("#quickViewContent").html(data);
    });
  });
});
</script>
