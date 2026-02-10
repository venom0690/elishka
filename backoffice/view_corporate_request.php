<?php
$page = "catalog";
$fun = "corporate";
// =============================================
// view_corporate_request.php
// =============================================
include_once('config.php');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$res = mysqli_query($coni, "SELECT * FROM corporate_requests WHERE id = $id LIMIT 1");
$row = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;

include_once('head_nav.php');
?>

<div class="layout-page">
  <?php include_once('nav_search.php'); ?>

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <?php if ($row): ?>
        <h4 class="fw-bold mb-4">
          <i class="bx bx-gift me-2"></i> Corporate Enquiry #<?= (int)$row['id']; ?>
        </h4>

        <div class="card p-4 shadow-sm">
          <div class="row mb-3">
            <div class="col-md-6">
              <p><strong>Company / Organisation:</strong><br><?= htmlspecialchars($row['company']); ?></p>
              <p><strong>Contact Person:</strong><br><?= htmlspecialchars($row['contact_name']); ?></p>
              <p><strong>Email:</strong><br><?= htmlspecialchars($row['email']); ?></p>
              <p><strong>Phone:</strong><br><?= htmlspecialchars($row['phone']); ?></p>
            </div>
            <div class="col-md-6">
              <p><strong>Estimated Quantity:</strong><br><?= htmlspecialchars($row['quantity']); ?></p>
              <p><strong>Budget per unit:</strong><br>₹<?= htmlspecialchars($row['budget']); ?></p>
              <p><strong>Status:</strong><br>
                <span class="badge <?= $row['status'] == 'Served' ? 'bg-success' : 'bg-warning'; ?>">
                  <?= $row['status']; ?>
                </span>
              </p>
              <p><strong>Received On:</strong><br><?= date("d M Y, h:i A", strtotime($row['created_at'])); ?></p>
            </div>
          </div>

          <div class="mb-4">
            <h6 class="fw-bold text-muted"><i class="bx bx-message-detail me-2"></i> Message / Requirements</h6>
            <p class="border rounded p-3 bg-light"><?= nl2br(htmlspecialchars($row['message'])); ?></p>
          </div>

          <div class="mb-4">
            <h6 class="fw-bold text-muted"><i class="bx bx-file me-2"></i> Uploaded Product List (CSV)</h6>
            <?php if (!empty($row['csv']) && file_exists(__DIR__ . '/../' . $row['csv'])): ?>
              <div class="alert alert-success d-flex justify-content-between align-items-center">
                <span>✅ File Uploaded Successfully</span>
                <a href="../<?= $row['csv']; ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                  <i class="bx bx-download"></i> Download CSV
                </a>
              </div>
            <?php else: ?>
              <div class="alert alert-warning mb-0">
                ⚠️ No CSV file uploaded for this enquiry.
              </div>
            <?php endif; ?>
          </div>

          <div class="text-end">
            <a href="corporate.php" class="btn btn-secondary">
              <i class="bx bx-arrow-back"></i> Back
            </a>
          </div>
        </div>

      <?php else: ?>
        <div class="alert alert-warning">No record found.</div>
      <?php endif; ?>

    </div>
  </div>

  <?php include_once('footer.php'); ?>
</div>

<style>
.badge.bg-warning { background-color: #fff3cd; color: #856404; }
.badge.bg-success { background-color: #d4edda; color: #155724; }
.alert-success { background-color: #e9f7ef; border-color: #c6efce; color: #2d662d; }
.alert-warning { background-color: #fff8e5; border-color: #ffeeba; color: #856404; }
</style>
