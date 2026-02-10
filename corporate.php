<?php
// ===============================
// corporate.php – Elleishka Corporate Gifting (Final Version)
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();
$page = 'corporate';

include_once('head_nav.php');
include_once(__DIR__ . '/config.php');
if (session_id() === '') session_start();

// === Fetch sample products ===
$sample_products = array();
$sql = "SELECT id, name, price, image_path, usp FROM products WHERE stock_status='in-stock' ORDER BY RAND() LIMIT 6";
$res = mysqli_query($coni, $sql);
if ($res) while ($r = mysqli_fetch_assoc($res)) $sample_products[] = $r;

// === Define gifting options ===
$gift_opts = array(
  array('fa-gift','Branded Gift Sets','Personalized Elleishka products with logo & messaging.'),
  array('fa-star','Employee Milestones','Celebrate achievements with elegant designs.'),
  array('fa-heart','Festive Hampers','Luxury hampers curated for festivals & events.'),
  array('fa-briefcase','Client Appreciation','Express gratitude through timeless style.'),
  array('fa-industry','Brand Collaborations','Co-create limited edition branded collections.'),
  array('fa-users','Event Giveaways','Memorable souvenirs for corporate occasions.'),
  array('fa-leaf','Sustainable Edit','Eco-friendly, ethically handcrafted products.'),
  array('fa-truck','Bulk Fulfilment','Pan-India logistics & premium packaging support.')
);
?>

<!-- == Hero == -->
<section class="py-5" style="background:linear-gradient(to right,#f8f6f6,#fff);">
  <div class="container text-center">
    <h1 class="display-5 fw-bold text-uppercase" style="color:#d17c83;">Corporate Gifting</h1>
    <p class="lead text-muted mx-auto" style="max-width:800px;">
      Build lasting relationships with timeless luxury gifting from <strong>Elleishka Bags & Clutches</strong>.
    </p>

    <!-- Brochure Button -->
    <div class="mt-4">
      <button id="downloadBrochure" class="btn btn-lg px-5 py-3 shadow-sm"
              style="background-color:#d17c83;color:#fff;border-radius:50px;font-weight:bold;">
        <i class="fa fa-file-pdf-o me-2"></i> Download Corporate Gifting Brochure
      </button>
      <p class="text-muted small mt-2">Discover our curated gifting collections & bespoke packaging.</p>
    </div>
  </div>
</section>



<!-- == Sample Products == -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color:#d17c83;">Popular Picks for Corporate Gifting</h2>
      <p class="text-muted">Elegant handcrafted designs ideal for client gifts and festive hampers.</p>
    </div>
    <div class="row">
      <?php if (!empty($sample_products)): foreach ($sample_products as $p): ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm border-0 h-100 rounded-3">
            <img src="<?php echo htmlspecialchars($p['image_path'] ? 'backoffice/'. $p['image_path'] : 'assets/img/no-image.png'); ?>" 
                 alt="<?php echo htmlspecialchars($p['name']); ?>" 
                 class="card-img-top" style="object-fit:cover;height:280px;">
            <div class="card-body text-center">
              <h5 class="fw-bold" style="color:#d17c83;"><?php echo htmlspecialchars($p['name']); ?></h5>
              <p class="text-muted small mb-1"><?php echo htmlspecialchars(substr($p['usp'],0,80)); ?></p>
              <p class="fw-bold">₹<?php echo number_format($p['price'],2); ?></p>
              <a href="product-detail.php?id=<?php echo $p['id']; ?>" class="btn btn-sm me-2" style="background-color:#d17c83;color:#fff;">View Details</a>
              <a href="#corporateForm" class="btn btn-sm btn-outline-dark">Enquire for Bulk Order</a>
            </div>
          </div>
        </div>
      <?php endforeach; else: ?>
        <div class="col-12 text-center"><p class="text-muted">No products available currently.</p></div>
      <?php endif; ?>
    </div>
  </div>
</section>




<!-- == Corporate Gifting Options == -->
<section class="py-5" style="background:#f9f4f5;">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color:#d17c83;">Corporate Gifting Options</h2>
      <p class="text-muted">Tailored solutions crafted for every corporate occasion.</p>
    </div>
    <div class="row text-center">
      <?php foreach($gift_opts as $o){ ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 p-4 h-100">
          <i class="fa <?php echo $o[0]; ?> fa-2x mb-3" style="color:#d17c83;"></i>
          <h5 class="fw-bold"><?php echo $o[1]; ?></h5>
          <p class="text-muted small"><?php echo $o[2]; ?></p>
        </div>
      </div>
      <?php } ?>
    </div>
  </div>
</section>

<!-- == Corporate Enquiry Form == -->
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color:#d17c83;">Corporate Enquiry Form</h2>
      <p class="text-muted">Share your details below — our team will craft a tailored proposal for you.</p>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow-lg border-0 p-4 rounded-3">
          <form id="corporateForm" enctype="multipart/form-data">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Company / Organisation *</label>
                <input name="company" class="form-control form-control-lg">
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Contact Person *</label>
                <input name="contact_name" class="form-control form-control-lg">
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Email</label>
                <input name="email" class="form-control form-control-lg">
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Phone</label>
                <input name="phone" class="form-control form-control-lg">
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Product / SKU (optional)</label>
                <input name="product_ref" class="form-control form-control-lg" placeholder="e.g., ELLB5295">
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Gifting Option *</label>
                <select name="gift_option" class="form-select form-control-lg">
                  <option value="">-- Select a Corporate Gifting Option --</option>
                  <?php foreach($gift_opts as $o){ ?>
                    <option value="<?php echo htmlspecialchars($o[1]); ?>"><?php echo htmlspecialchars($o[1]); ?></option>
                  <?php } ?>
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Estimated Quantity *</label>
                <input type="number" name="quantity" min="1" class="form-control form-control-lg">
              </div>
              <div class="col-md-6 mb-3">
                <label class="fw-bold">Budget per Unit (optional)</label>
                <input name="budget" class="form-control form-control-lg" placeholder="₹">
              </div>
            </div>

            <div class="mb-3">
              <label class="fw-bold">Message / Requirements</label>
              <textarea name="message" rows="4" class="form-control form-control-lg" placeholder="Describe your requirement or purpose"></textarea>
            </div>

            <div class="mb-3">
              <label class="fw-bold">Upload Product List (CSV optional)</label>
              <input type="file" name="product_csv" class="form-control form-control-lg">
              <small class="text-muted">Upload SKU list if available.</small>
            </div>

            <div class="text-center mt-4">
              <button type="submit" class="btn btn-lg px-5" style="background-color:#d17c83;color:#fff;">
                <i class="fa fa-paper-plane"></i> Submit Enquiry
              </button>
            </div>
          </form>

          <div class="text-center mt-4">
            <button id="downloadBrochure2" class="btn btn-link fw-bold" style="color:#d17c83;text-decoration:none;">
              <i class="fa fa-file-pdf-o me-1"></i> Download our Corporate Gifting Brochure
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- == JS == -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function checkBrochure() {
  $.getJSON('ajax_check_brochure.php', function(res) {
    if (res.status === 'ok') {
      window.open(res.path, '_blank');
    } else {
      Swal.fire({
        icon: 'info',
        title: 'Coming Soon!',
        text: 'Our Corporate Brochure will be available shortly.',
        confirmButtonColor: '#d17c83'
      });
    }
  }).fail(function() {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Unable to check brochure availability right now.',
      confirmButtonColor: '#d17c83'
    });
  });
}

$(function(){
  $('#downloadBrochure, #downloadBrochure2').on('click', function(e){
    e.preventDefault();
    checkBrochure();
  });

  $('#corporateForm').on('submit', function(e){
    e.preventDefault();
    var fd = new FormData(this);
    $.ajax({
      url: 'ajax_corporate.php', type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json',
      beforeSend: function(){
        Swal.fire({title:'Submitting...',text:'Recording your enquiry...',allowOutsideClick:false,didOpen:()=>Swal.showLoading()});
      },
      success: function(r){
        Swal.close();
        if(r.status==='success'){
          Swal.fire({icon:'success',title:'Thank You!',text:'Our Corporate Liaison Manager will reach you soon.',confirmButtonColor:'#d17c83'});
          $('#corporateForm')[0].reset();
        } else {
          Swal.fire({icon:'error',title:'Oops!',text:r.message,confirmButtonColor:'#d17c83'});
        }
      },
      error: function(){
        Swal.close();
        Swal.fire({icon:'error',title:'Error',text:'Something went wrong. Please try again later.',confirmButtonColor:'#d17c83'});
      }
    });
  });
});
</script>

<?php include_once('footer.php'); ?>
