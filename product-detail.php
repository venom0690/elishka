<?php
$page = "product";
include_once('head_nav.php');
include_once('config.php');

/* === Ensure Reviews Table Exists === */
mysqli_query($coni, "CREATE TABLE IF NOT EXISTS product_reviews (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  user_name VARCHAR(255) NOT NULL,
  rating INT DEFAULT 5,
  review_text TEXT,
  approved TINYINT(1) DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

/* === Validate and Fetch Product === */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) die("Invalid product ID");
$product_id = (int) $_GET['id'];
$res = mysqli_query($coni, "SELECT * FROM products WHERE id=$product_id LIMIT 1");
if (!$res || mysqli_num_rows($res) == 0) die("Product not found");
$product = mysqli_fetch_assoc($res);

/* === Fetch Product Images === */
$images = array();
$imgq = mysqli_query($coni, "SELECT image_path FROM product_images WHERE product_id=$product_id ORDER BY id ASC");
if ($imgq && mysqli_num_rows($imgq) > 0) {
    while ($r = mysqli_fetch_assoc($imgq)) $images[] = $r['image_path'];
} else {
    $images[] = "assets/img/default-product.jpg";
}

/* === Fetch Reviews === */
$reviews = array();
$rq = mysqli_query($coni, "SELECT * FROM product_reviews WHERE product_id=$product_id AND approved=1 ORDER BY created_at DESC");
if ($rq) {
    while ($row = mysqli_fetch_assoc($rq)) $reviews[] = $row;
}
?>

<!--== Page Title Area ==-->
<div id="page-title-area">
  <div class="container text-center">
    <div class="page-title-content">
      <ul class="breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li><a href="#">Product</a></li>
        <li class="active"><?php echo htmlspecialchars($product['name']); ?></li>
      </ul>
    </div>
  </div>
</div>

<!--== Page Content ==-->
<div id="page-content-wrapper" class="p-9">
  <div class="ruby-container">
    <div class="single-product-page-content">
      <div class="row">

        <!-- Product Images -->
        <div class="col-lg-5">
          <div class="product-thumbnail-wrap">
            <div id="product-main-carousel" class="owl-carousel">
              <?php foreach ($images as $img): ?>
              <div class="single-thumb-item"><img class="img-fluid" src="backoffice/<?php echo htmlspecialchars($img); ?>"></div>
              <?php endforeach; ?>
            </div>
            <div id="product-thumb-carousel" class="owl-carousel mt-3">
              <?php foreach ($images as $img): ?>
              <div class="single-thumb-item"><img class="img-fluid" src="backoffice/<?php echo htmlspecialchars($img); ?>"></div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

       <!-- Product Details -->
<div class="col-lg-7 mt-5 mt-lg-0">
  <div class="product-details" style="font-family: 'Poppins', Arial, sans-serif; color:#222;">

    <!-- Product Title -->
    <h2 class="product-title" style="font-size:2.6rem; font-weight:700; color:#111; margin-bottom:1rem; line-height:1.3;">
      <?php echo htmlspecialchars($product['name']); ?>
    </h2>

    <!-- Price Box -->
    <div class="product-price-box mt-2 mb-4" style="font-size:1.8rem; font-weight:600; color:#111;">
      <span class="price" style="font-size:2.2rem; font-weight:700; color:#000;">
        ₹<?php echo number_format($product['price'],2); ?>
      </span>
      <?php if(!empty($product['strike_price']) && $product['strike_price']>$product['price']): ?>
        <span class="strike-price" style="font-size:1.6rem; color:#888; margin-left:15px;">
          <s>₹<?php echo number_format($product['strike_price'],2); ?></s>
        </span>
      <?php endif; ?>
    </div>

    <!-- Stock + SKU -->
    <div class="product-info-stock-sku mb-4" style="font-size:1.35rem; color:#333; display:flex; align-items:center; flex-wrap:wrap;">
      <span class="product-stock-status badge bg-light text-dark" 
        style="font-size:1.5rem; font-weight:600; background:#f8f8f8; color:#111; padding:10px 20px; border-radius:8px; box-shadow:0 1px 3px rgba(0,0,0,0.1);">
        <?php echo ucfirst($product['stock_status']); ?>
      </span>
      <span class="product-sku-status" 
        style="margin-left:25px; font-size:1.4rem; font-weight:500; letter-spacing:0.3px;">
        <strong>SKU:</strong> <?php echo htmlspecialchars($product['sku']); ?>
      </span>
    </div>

    <!-- Description -->
    <div class="product-description mt-4">
      <h5 class="section-heading" style="font-size:1.6rem; font-weight:600; color:#444; margin-bottom:8px;">Description</h5>
      <p class="product-text" style="font-size:1.4rem; line-height:1.9; color:#222; text-align:justify;">
        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
      </p>
    </div>

    <!-- USP -->
    <?php if(!empty($product['usp'])): ?>
    <div class="product-usp mt-4">
      <h5 class="section-heading" style="font-size:1.6rem; font-weight:600; color:#444; margin-bottom:8px;">USP</h5>
      <p class="product-text" style="font-size:1.4rem; line-height:1.9; color:#222; text-align:justify;">
        <?php echo nl2br(htmlspecialchars($product['usp'])); ?>
      </p>
    </div>
    <?php endif; ?>

    <!-- Colors -->
    <div class="product-colors mt-5">
      <h5 class="section-heading" style="font-size:1.6rem; font-weight:600; color:#444; margin-bottom:8px;">Available Colors</h5>
      <div id="color-options" style="display:flex; flex-wrap:wrap; gap:10px; margin-top:5px; font-size:1.4rem; color:#555;">
        <span class="text-muted">Fetching available colors...</span>
      </div>
    </div>

    <!-- Add to Cart -->
    <div class="product-quantity mt-5 d-flex align-items-center">
      <form id="addToCartForm" method="get" action="cart.php" style="margin-top:15px;">
        <input type="hidden" name="add" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="qty" value="1">
        <input type="hidden" name="color" id="selectedColor" value="">

        <?php if(strtolower($product['stock_status'])==='in-stock'): ?>
          <button type="submit" class="btn btn-add-to-cart" 
            style="background-color:#d96c49; color:#fff; font-size:1.5rem; padding:12px 30px; border:none; border-radius:8px; font-weight:600; cursor:pointer; transition:all .2s;">
            + Add to Cart
          </button>
        <?php else: ?>
          <button class="btn btn-secondary" disabled
            style="background-color:#ccc; color:#555; font-size:1.5rem; padding:12px 30px; border:none; border-radius:8px; font-weight:600;">
            Out of Stock
          </button>
        <?php endif; ?>
      </form>
    </div>

  </div>
</div>

		
		
      </div>

      <!-- Tabs -->
      <div class="row mt-5">
        <div class="col-lg-12">
          <div class="product-full-info-reviews">
            <nav class="nav" id="nav-tab">
              <a class="active" data-toggle="tab" href="#description">Description</a>
              <a data-toggle="tab" href="#specs">Specifications</a>
              <a data-toggle="tab" href="#material">Material</a>
              <a data-toggle="tab" href="#reviews">Reviews</a>
              <a data-toggle="tab" href="#exchange">Exchange & Return</a>
            </nav>

            <div class="tab-content mt-4" style="font-family:'Poppins', Arial, sans-serif; color:#222;">

  <!-- Description -->
  <div class="tab-pane fade show active" id="description" style="padding:15px;">
   
    <p style="font-size:1.7rem; line-height:1.9; color:#222; text-align:justify;">
      <?php echo nl2br(htmlspecialchars($product['description'])); ?>
    </p>
  </div>

  <!-- Specifications -->
  <div class="tab-pane fade" id="specs" style="padding:15px;">
   
    <p style="font-size:1.7rem; line-height:1.9; color:#222; text-align:justify;">
      <?php echo !empty($product['specifications']) ? nl2br(htmlspecialchars($product['specifications'])) : "No specifications available."; ?>
    </p>
  </div>

  <!-- Material -->
  <div class="tab-pane fade" id="material" style="padding:15px;">
   
    <p style="font-size:1.7rem; line-height:1.9; color:#222; text-align:justify;">
      <?php echo !empty($product['material']) ? nl2br(htmlspecialchars($product['material'])) : "Material details coming soon."; ?>
    </p>
  </div>

  <!-- Reviews -->
  <div class="tab-pane fade" id="reviews" style="padding:15px;">
   

    <div id="review-list" class="mt-3">
      <?php if(!empty($reviews)): foreach($reviews as $rev): ?>
        <div class="border-bottom mb-4 pb-3" style="padding-bottom:10px;">
          <strong style="font-size:1.3rem; color:#000;"><?php echo htmlspecialchars($rev['user_name']); ?></strong>
          <span class="text-warning ms-2" style="font-size:1.3rem;"><?php echo str_repeat("★", (int)$rev['rating']); ?></span>
          <p style="font-size:1.25rem; line-height:1.8; color:#333; margin-top:8px;">
            <?php echo nl2br(htmlspecialchars($rev['review_text'])); ?>
          </p>
          <small style="font-size:1.05rem; color:#777;">
            <?php echo date('M d, Y', strtotime($rev['created_at'])); ?>
          </small>
        </div>
      <?php endforeach; else: ?>
        <p style="font-size:1.7rem; color:#666;">No reviews yet. Be the first to review!</p>
      <?php endif; ?>
    </div>

    <hr style="margin:20px 0; border-top:1px solid #ccc;">

    <!-- Review Form -->
    <h6 style="font-size:1.5rem; font-weight:600; color:#444;">Write a Review</h6>
    <form id="reviewForm" style="margin-top:10px;">
      <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">

      <div class="form-group mb-2">
        <input name="user_name" class="form-control" placeholder="Your Name" required
          style="font-size:1.2rem; padding:10px; border-radius:6px;">
      </div>

      <div class="form-group mb-2">
        <select name="rating" class="form-control" required
          style="font-size:1.2rem; padding:10px; border-radius:6px;">
          <option value="">Rating</option>
          <option>5</option><option>4</option><option>3</option><option>2</option><option>1</option>
        </select>
      </div>

      <div class="form-group mb-2">
        <textarea name="review_text" class="form-control" placeholder="Your Review" required
          style="font-size:1.2rem; padding:10px; border-radius:6px; line-height:1.6;"></textarea>
      </div>

      <button type="submit" class="btn btn-primary btn-sm"
        style="font-size:1.2rem; padding:10px 20px; border-radius:6px; font-weight:600;">
        Submit Review
      </button>
    </form>
  </div>

  <!-- Exchange / Return Policy -->
  <div class="tab-pane fade" id="exchange" style="padding:15px;">
    
    <p style="font-size:1.7rem; line-height:1.9; color:#222; text-align:justify;">
      <?php echo !empty($product['return_policy']) ? nl2br(htmlspecialchars($product['return_policy'])) : "Standard 7-day exchange/return policy."; ?>
    </p>
  </div>

</div>

			
			
			
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<style>



#color-options { display:flex; flex-wrap:wrap; gap:10px; margin-top:8px; }
.color-dot { width:32px; height:32px; border-radius:50%; border:2px solid #bbb; cursor:pointer; transition:all .2s ease; }
.color-dot:hover { transform:scale(1.2); border-color:#d96c49; }
.single-thumb-item img { width:100%; border-radius:6px; }

.product-title { font-size: 2rem; font-weight: 600; color: #222; }
.product-text { font-size: 1.5rem; line-height: 1.9; color: #333; }
.section-heading { font-weight: 600; font-size: 1.15rem; margin-bottom: .5rem; color: #444; }
.tab-dynamic-text { font-size: 1.25rem; line-height: 1.9; color: #222; word-spacing: 1px; }
.review-text { font-size: 1.1rem; color: #333; line-height: 1.7; }
.reviewer-name { font-size: 1.1rem; color: #111; }
.review-stars { font-size: 1.1rem; }
.nav a { font-weight: 600; font-size: 1.1rem; margin-right: 15px; }
.products-desc, .lead { font-size: 1.2rem; line-height: 1.9; color: #333; }
.tab-pane p { margin-bottom: 1.5rem; }
</style>

<?php include_once('footer.php'); ?>

<script>
jQuery(function($){
  var productId = <?php echo $product_id; ?>;
  var mainCarousel = $("#product-main-carousel");
  var thumbCarousel = $("#product-thumb-carousel");

  if($.fn.owlCarousel){
    mainCarousel.owlCarousel({items:1,nav:true,dots:false,loop:true});
    thumbCarousel.owlCarousel({items:4,margin:10,nav:false,dots:false});
    thumbCarousel.on('click','.owl-item',function(){mainCarousel.trigger('to.owl.carousel',[$(this).index(),300,true]);});
  }

  // === Fetch Colors ===
  $.getJSON('ajax_fetch_colors.php',{product_id:productId},function(resp){
    var cont=$('#color-options').empty();
    if(resp.success && resp.data.length){
      $.each(resp.data,function(i,c){
        cont.append('<div class="color-dot" title="'+c.name+'" data-name="'+c.name+'" data-hex="'+c.hex+'" style="background:'+c.hex+'"></div>');
      });
    } else {
      cont.html('<span class="text-muted">No color variants available.</span>');
    }
  });

  // === Handle Color Selection ===
  $(document).on('click','.color-dot',function(){
    var colorHex=$(this).data('hex');
    var colorName=$(this).data('name');
    $('#selectedColor').val(JSON.stringify({name:colorName,hex:colorHex}));
    $('.color-dot').css('border','2px solid #bbb');
    $(this).css('border','2px solid #d96c49');
    var loading='<div class="single-thumb-item text-center p-5"><em>Loading images...</em></div>';
    mainCarousel.trigger('replace.owl.carousel',[loading]).trigger('refresh.owl.carousel');
    thumbCarousel.trigger('replace.owl.carousel',[loading]).trigger('refresh.owl.carousel');

    $.getJSON('ajax_fetch_color_images.php',{product_id:productId,color_hex:colorHex},function(resp){
      if(resp.success && resp.images.length){
        var first=resp.images[0];
        var rest=resp.images.slice(1);
        mainCarousel.trigger('replace.owl.carousel',['<div class="single-thumb-item"><img class="img-fluid" src="backoffice/'+first+'"></div>']).trigger('refresh.owl.carousel');
        thumbCarousel.trigger('replace.owl.carousel',['']).trigger('refresh.owl.carousel');
        $.each(rest,function(i,img){
          thumbCarousel.trigger('add.owl.carousel',['<div class="single-thumb-item"><img src="backoffice/'+img+'"></div>']);
        });
        thumbCarousel.trigger('refresh.owl.carousel');
      } else {
        mainCarousel.trigger('replace.owl.carousel',['<div class="p-5 text-center">No images for this color.</div>']).trigger('refresh.owl.carousel');
      }
    }).fail(function(){
      mainCarousel.trigger('replace.owl.carousel',['<div class="p-5 text-center text-danger">Error loading images.</div>']).trigger('refresh.owl.carousel');
    });
  });

  // === Add to Cart ===
  $('#addToCartForm').on('submit', function (e) {
    var selected = $('#selectedColor').val();
    if (selected && selected !== '') {
      var encoded = encodeURIComponent(selected);
      $('#selectedColor').val(encoded);
    }
  });

  // === Reviews AJAX ===
  $('#reviewForm').on('submit', function (e) {
    e.preventDefault();
    $.post('ajax_add_review.php', $(this).serialize(), function (res) {
      if (res.success) {
        $('#review-list .text-muted:contains("No reviews yet")').remove();
        $('#review-list').prepend(
          "<div class='border-bottom mb-3 pb-2 review-item'>" +
          "<strong class='reviewer-name'>"+res.data.user_name+"</strong> " +
          "<span class='text-warning review-stars'>" + '★'.repeat(res.data.rating) + "</span>" +
          "<p class='review-text'>"+res.data.review_text+"</p>" +
          "<small class='text-muted'>Just now</small></div>"
        );
        $('#reviewForm')[0].reset();
      } else {
        alert(res.message);
      }
    }, 'json').fail(function(){ alert('Failed to post review.'); });
  });
});
</script>
