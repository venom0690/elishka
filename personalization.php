<?php
// ===============================
// personalisation.php (Final PHP 5.4 compatible)
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();
$page = 'personalisation';

include_once('head_nav.php');
include_once(__DIR__ . '/config.php');

if (session_id() === '') session_start();

// folders
$uploadDir = __DIR__ . '/backoffice/uploads/personalisation/';
@mkdir($uploadDir, 0755, true);
$logFile = __DIR__ . '/backoffice/personalisation_requests.json';
@mkdir(dirname($logFile), 0755, true);

$errors = array();
$success = null;
$submitted = array();

// helpers
function read_json_file($f) {
    if (!file_exists($f)) return array();
    $d = @file_get_contents($f);
    $a = @json_decode($d, true);
    return is_array($a) ? $a : array();
}
function append_json_file($f, $entry) {
    $a = read_json_file($f);
    $a[] = $entry;
    @file_put_contents($f, json_encode($a, JSON_PRETTY_PRINT));
}

// process
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['personalisation_submit'])) {
    $name = trim(isset($_POST['name']) ? $_POST['name'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $phone = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $service = trim(isset($_POST['service']) ? $_POST['service'] : '');
    $product_ref = trim(isset($_POST['product_ref']) ? $_POST['product_ref'] : '');
    $details = trim(isset($_POST['details']) ? $_POST['details'] : '');
    $uploaded_path = '';

    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' && $phone === '') $errors[] = 'Provide at least an email or phone.';
    if ($service === '') $errors[] = 'Please select a personalization service.';

    // upload file
    if (!empty($_FILES['design_file']['name'])) {
        $f = $_FILES['design_file'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = array('jpg','jpeg','png','pdf','svg');
            if (!in_array($ext, $allowed)) $errors[] = 'Allowed file types: JPG, PNG, PDF, SVG';
            else {
                $safeName = uniqid('pers_') . '_' . mt_rand(1000,9999) . '.' . $ext;
                $dest = $uploadDir . $safeName;
                if (move_uploaded_file($f['tmp_name'], $dest))
                    $uploaded_path = 'backoffice/uploads/personalisation/' . $safeName;
                else $errors[] = 'Upload failed. Try again.';
            }
        } else $errors[] = 'File upload error.';
    }

    if (empty($errors)) {
        $req = array(
            'timestamp' => date('c'),
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'service' => $service,
            'product_ref' => $product_ref,
            'details' => $details,
            'uploaded_file' => $uploaded_path
        );
        append_json_file($logFile, $req);
        $success = 'Thank you — your personalization request has been received. We’ll get back to you shortly.';
        $submitted = $req;
        $_POST = array();
    }
}

// fetch sample products
$sample_products = array();
$sql = "SELECT id, name, price, image_path, usp FROM products WHERE stock_status='in-stock' ORDER BY RAND() LIMIT 6";
$res = mysqli_query($coni, $sql);
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) $sample_products[] = $row;
}
?>

<!--== Page Title ==-->
<div id="page-title-area" class="py-5" style="background:#f9f4f5;">
  <div class="container text-center">
    <h1 class="display-5 fw-bold text-uppercase" style="color:#d17c83;">Personalisation</h1>
    <p class="lead text-muted mb-0">Customized Offerings • Make It Yours</p>
  </div>
</div>

<!--== Product Showcase ==-->
<section class="py-5 bg-white">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color:#d17c83;">Elleishka Pieces You Can Personalise</h2>
      <p class="text-muted">Select from our luxury designs below — perfect for bespoke touches.</p>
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
              <a href="product-detail.php?id=<?php echo $p['id']; ?>" class="btn btn-sm" style="background-color:#d17c83;color:#fff;">View Details</a>
            </div>
          </div>
        </div>
      <?php endforeach; else: ?>
        <div class="col-12 text-center"><p class="text-muted">No products available for personalization.</p></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!--== Personalisation Options ==-->
<section class="py-5" style="background:#f8f6f6;">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold" style="color:#d17c83;">Personalisation Options</h2>
      <p class="text-muted mb-0">Discover eight ways to make your Elleishka piece uniquely yours.</p>
    </div>

    <div class="row text-center">
      <?php
      $options = array(
        array('fa-font','Monogramming','Add initials or name in elegant gold, silver or embossed foil.'),
        array('fa-paint-brush','Custom Colourway','Choose a custom hue or finish for your design.'),
        array('fa-gift','Gift Message & Wrap','Add a personal note and luxury wrapping.'),
        array('fa-cube','Bespoke Design','Collaborate with our atelier for a unique creation.'),
        array('fa-leaf','Sustainable Materials','Opt for eco-friendly, ethically sourced fabrics.'),
        array('fa-gem','Hardware Finish','Select gold, rose gold, matte silver, or antique brass.'),
        array('fa-align-center','Inner Lining','Choose inner textures and prints that match you.'),
        array('fa-camera-retro','Event & Bridal Editions','Design coordinated pieces for events or weddings.')
      );
      foreach ($options as $opt): ?>
      <div class="col-md-3 mb-4">
        <div class="card shadow-sm border-0 p-4 h-100">
          <i class="fa <?php echo $opt[0]; ?> fa-2x mb-3" style="color:#d17c83;"></i>
          <h5 class="fw-bold"><?php echo htmlspecialchars($opt[1]); ?></h5>
          <p class="text-muted small"><?php echo htmlspecialchars($opt[2]); ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="#form" class="btn btn-lg px-5" style="background-color:#d17c83; color:#fff;">Start Your Personalisation</a>
    </div>
  </div>
</section>

<!--== Personalisation Request Form ==-->
<section id="form" class="py-5 bg-white">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <div class="text-center mb-5">
          <h2 class="fw-bold" style="color:#d17c83;">Request a Personalised Creation</h2>
          <p class="text-muted">Complete the form to start your custom journey.</p>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-7 mb-5 mb-lg-0">
        <div class="card shadow-lg border-0 rounded-3 p-4">
          <?php if (!empty($errors)): ?>
            <div class="alert alert-danger"><ul style="margin:0;"><?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div>
          <?php endif; ?>
          <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <div class="card bg-light border mt-3 p-3">
              <strong>Summary</strong>
              <pre style="font-size:12px;"><?php echo htmlspecialchars(json_encode($submitted, JSON_PRETTY_PRINT)); ?></pre>
            </div>
          <?php endif; ?>

       
		  <form id="personalisationForm" enctype="multipart/form-data" class="mt-3">

            <div class="mb-3"><label class="form-label fw-bold">Name *</label><input name="name" class="form-control form-control-lg" value="<?php echo isset($_POST['name'])?htmlspecialchars($_POST['name']):''; ?>"></div>
            <div class="row">
              <div class="col-md-6 mb-3"><label class="form-label fw-bold">Email</label><input name="email" class="form-control form-control-lg" value="<?php echo isset($_POST['email'])?htmlspecialchars($_POST['email']):''; ?>"></div>
              <div class="col-md-6 mb-3"><label class="form-label fw-bold">Phone</label><input name="phone" class="form-control form-control-lg" value="<?php echo isset($_POST['phone'])?htmlspecialchars($_POST['phone']):''; ?>"></div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold">Service *</label>
              <select name="service" class="form-select form-control-lg">
                <option value="">-- Select a Service --</option>
                <option value="Monogramming" <?php echo (isset($_POST['service']) && $_POST['service']=='Monogramming')?'selected':''; ?>>Monogramming</option>
                <option value="Custom Colourway" <?php echo (isset($_POST['service']) && $_POST['service']=='Custom Colourway')?'selected':''; ?>>Custom Colourway</option>
                <option value="Gift Message & Wrap" <?php echo (isset($_POST['service']) && $_POST['service']=='Gift Message & Wrap')?'selected':''; ?>>Gift Message & Wrap</option>
                <option value="Bespoke Design" <?php echo (isset($_POST['service']) && $_POST['service']=='Bespoke Design')?'selected':''; ?>>Bespoke Design</option>
                <option value="Sustainable Materials" <?php echo (isset($_POST['service']) && $_POST['service']=='Sustainable Materials')?'selected':''; ?>>Sustainable Materials</option>
                <option value="Hardware Finish" <?php echo (isset($_POST['service']) && $_POST['service']=='Hardware Finish')?'selected':''; ?>>Hardware Finish</option>
                <option value="Inner Lining" <?php echo (isset($_POST['service']) && $_POST['service']=='Inner Lining')?'selected':''; ?>>Inner Lining</option>
                <option value="Event & Bridal Editions" <?php echo (isset($_POST['service']) && $_POST['service']=='Event & Bridal Editions')?'selected':''; ?>>Event & Bridal Editions</option>
              </select>
            </div>

            <div class="mb-3"><label class="form-label fw-bold">Product Reference (optional)</label><input name="product_ref" class="form-control form-control-lg" placeholder="e.g., SKU or Product ID" value="<?php echo isset($_POST['product_ref'])?htmlspecialchars($_POST['product_ref']):''; ?>"></div>
            <div class="mb-3"><label class="form-label fw-bold">Details / Instructions</label><textarea name="details" class="form-control form-control-lg" rows="4" placeholder="Describe your personalization idea"><?php echo isset($_POST['details'])?htmlspecialchars($_POST['details']):''; ?></textarea></div>
            <div class="mb-3"><label class="form-label fw-bold">Upload Design / Logo (optional)</label><input type="file" name="design_file" class="form-control form-control-lg"><small class="text-muted">Accepted: JPG, PNG, PDF, SVG • Max 5 MB</small></div>
            <div class="text-center mt-4"><button type="submit" name="personalisation_submit" class="btn btn-lg px-5" style="background-color:#d17c83; color:#fff;">Submit Request</button></div>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="card border-0 shadow-sm p-4 mb-4"><h4 class="fw-bold" style="color:#d17c83;"><i class="fa fa-lightbulb"></i> How it Works</h4><ol class="mt-3" style="padding-left:18px; line-height:1.7;"><li>Send request with product reference or idea.</li><li>We confirm feasibility & price within 48 hours.</li><li>Approve sample → production → dispatch.</li></ol></div>
        <div class="card border-0 shadow-sm p-4 mb-4"><h4 class="fw-bold" style="color:#d17c83;"><i class="fa fa-clock"></i> Turnaround</h4><p class="mb-0">Monogramming: 3–5 days<br>Bespoke: quoted per project</p></div>
        <div class="card border-0 shadow-sm p-4"><h4 class="fw-bold" style="color:#d17c83;"><i class="fa fa-headset"></i> Need Help?</h4><p class="mb-0">Call <strong>+91 85911 74473</strong><br>Email <a href="mailto:info@elleishka.in">info@elleishka.in</a></p></div>
      </div>
    </div>
  </div>
</section>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

  $('form#personalisationForm').on('submit', function(e){
    e.preventDefault();

    var formData = new FormData(this);
    $.ajax({
      url: 'ajax_personalisation.php',
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      beforeSend: function(){
        Swal.fire({
          title: 'Submitting...',
          text: 'Please wait while we record your request.',
          allowOutsideClick: false,
          didOpen: () => { Swal.showLoading(); }
        });
      },
      success: function(resp){
        Swal.close();
        if(resp.status === 'success'){
          Swal.fire({
            icon: 'success',
            title: 'Thank You!',
            text: 'Our Design Manager will get back to you soon.',
            confirmButtonColor: '#d17c83'
          });
          $('#personalisationForm')[0].reset();
        } else {
          Swal.fire({
            icon: 'error',
            title: 'Oops!',
            text: resp.message,
            confirmButtonColor: '#d17c83'
          });
        }
      },
      error: function(xhr){
        Swal.close();
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Something went wrong. Please try again later.',
          confirmButtonColor: '#d17c83'
        });
      }
    });
  });

});
</script>

<?php include_once('footer.php'); ?>
