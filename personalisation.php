<?php
/* File: personalisation.php
   PHP 5.4 compatible
*/
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();
$page = 'personalisation';

include_once('head_nav.php');
include_once(__DIR__ . '/config.php');

if (session_id() === '') { session_start(); }

// Directories & files
$uploadDir = __DIR__ . '/backoffice/uploads/personalisation/';
@mkdir($uploadDir, 0755, true);
$logDir = __DIR__ . '/backoffice/';
@mkdir($logDir, 0755, true);
$logFile = $logDir . 'personalisation_requests.json';

$errors = array();
$success = null;
$submitted = array();

function read_json_file($file) {
    if (!file_exists($file)) return array();
    $json = @file_get_contents($file);
    $arr = @json_decode($json, true);
    if (!is_array($arr)) return array();
    return $arr;
}

function append_json_file($file, $entry) {
    $arr = read_json_file($file);
    $arr[] = $entry;
    // JSON_PRETTY_PRINT is available in PHP 5.4
    @file_put_contents($file, json_encode($arr, JSON_PRETTY_PRINT));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['personalisation_submit'])) {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $service = isset($_POST['service']) ? trim($_POST['service']) : '';
    $product_ref = isset($_POST['product_ref']) ? trim($_POST['product_ref']) : '';
    $details = isset($_POST['details']) ? trim($_POST['details']) : '';

    if ($name === '') $errors[] = 'Name is required.';
    if ($email === '' && $phone === '') $errors[] = 'Provide at least an email or phone.';
    if ($service === '') $errors[] = 'Select a personalization service.';

    $uploaded_path = '';
    if (!empty($_FILES['design_file']) && isset($_FILES['design_file']['error']) && $_FILES['design_file']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['design_file'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = array('png','jpg','jpeg','pdf','svg');
            if (!in_array($ext, $allowed)) {
                $errors[] = 'Upload must be png/jpg/pdf/svg.';
            } else {
                $safeName = uniqid('pers_') . '_' . mt_rand(1000,9999) . '.' . $ext;
                $dest = $uploadDir . $safeName;
                if (!move_uploaded_file($f['tmp_name'], $dest)) {
                    $errors[] = 'Failed to save uploaded file.';
                } else {
                    $uploaded_path = 'backoffice/uploads/personalisation/' . $safeName;
                }
            }
        } else {
            $errors[] = 'File upload error.';
        }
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
        $success = 'Thank you — your personalization request has been received. We will contact you soon.';
        $submitted = $req;
        // Clear POST values to avoid showing stale data in form fields
        $_POST = array();
    }
}
?>


<!-- HTML part -->
<section id="banner-area" class="banner__3">
  <div class="container-fluid"><div class="row"><div class="col-lg-12">
    <div id="banner-carousel" class="owl-carousel">
     
        <h1>Personalisation</h1>
        <p class="lead">Make it uniquely yours — monogramming, bespoke colours, custom linings and curated personalization services for Elleishka pieces.</p>
        <ul>
          <li>Monogramming & initial embossing</li>
          <li>Custom colour combinations</li>
          <li>Made-to-order bespoke designs</li>
          <li>Gift-wrap & personalised messages</li>
        </ul>
      </div>
      <div class="col-lg-5 text-right">
        <img src="assets/img/personalisation-hero.jpg" alt="Personalisation" class="img-fluid" style="max-width:260px;">
      </div>
    </div>
  </div>
</section>

<div id="exclusive-categories-wrapper" class="p-9">
  <div class="row">
    <div class="col-lg-8">
      <div class="section-title"><h2>Request Personalisation</h2><p>Fill the form — attach an inspiration or logo if any.</p></div>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul>
          <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <div class="card p-3">
          <strong>Summary</strong>
          <pre><?php echo htmlspecialchars(json_encode($submitted, JSON_PRETTY_PRINT)); ?></pre>
        </div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data" class="mt-4">
        <div class="form-group"><label>Name *</label><input name="name" class="form-control" value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"></div>

        <div class="form-row">
          <div class="form-group col"><label>Email</label><input name="email" class="form-control" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"></div>
          <div class="form-group col"><label>Phone</label><input name="phone" class="form-control" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"></div>
        </div>

        <div class="form-group">
          <label>Service *</label>
          <select name="service" class="form-control">
            <option value="">-- Choose --</option>
            <option value="Monogramming" <?php echo (isset($_POST['service']) && $_POST['service'] === 'Monogramming') ? 'selected' : ''; ?>>Monogramming / Initials</option>
            <option value="Custom Colors" <?php echo (isset($_POST['service']) && $_POST['service'] === 'Custom Colors') ? 'selected' : ''; ?>>Custom Colourway</option>
            <option value="Bespoke" <?php echo (isset($_POST['service']) && $_POST['service'] === 'Bespoke') ? 'selected' : ''; ?>>Bespoke Design</option>
            <option value="Gift Message" <?php echo (isset($_POST['service']) && $_POST['service'] === 'Gift Message') ? 'selected' : ''; ?>>Gift Message & Wrap</option>
          </select>
        </div>

        <div class="form-group"><label>Product Reference (optional)</label><input name="product_ref" class="form-control" placeholder="e.g., SKU or product id" value="<?php echo isset($_POST['product_ref']) ? htmlspecialchars($_POST['product_ref']) : ''; ?>"></div>

        <div class="form-group"><label>Details / Instructions</label><textarea name="details" class="form-control" rows="4"><?php echo isset($_POST['details']) ? htmlspecialchars($_POST['details']) : ''; ?></textarea></div>

        <div class="form-group"><label>Upload design / logo (optional)</label><input type="file" name="design_file" class="form-control-file"></div>

        <div class="form-group"><button name="personalisation_submit" class="btn btn-primary">Submit Request</button></div>
      </form>
    </div>

    <div class="col-lg-4">
      <div class="section-title"><h3>How it works</h3></div>
      <ol>
        <li>Send request with product ref or idea.</li>
        <li>We confirm feasibility & price within 48 hours.</li>
        <li>Approve design sample → production → dispatch.</li>
      </ol>

      <div class="card p-3 mt-3">
        <h4>Turnaround</h4>
        <p>Monogramming: 3–5 business days. Bespoke: quoted per project.</p>
      </div>

      <div class="card p-3 mt-3">
        <h4>Need help?</h4>
        <p>Call +91 85911 74473 or email info@elleishka.in</p>
      </div>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>
