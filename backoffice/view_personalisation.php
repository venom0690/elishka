<?php
$page = "catalog";
$fun = "person";
include_once('config.php');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$res = mysqli_query($coni, "SELECT * FROM personalisation_requests WHERE id = $id LIMIT 1");
$row = ($res && mysqli_num_rows($res) > 0) ? mysqli_fetch_assoc($res) : null;
?>

<?php include_once('head_nav.php'); ?>
<div class="layout-page">
  <?php include_once('nav_search.php'); ?>

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <?php if ($row): ?>
        <h4 class="fw-bold mb-4"><i class="bx bx-paint me-2"></i> Personalisation Request #<?= $row['id'] ?></h4>
        <div class="card p-4">
          <p><strong>Name:</strong> <?= htmlspecialchars($row['name']) ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($row['email']) ?></p>
          <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
          <p><strong>Service:</strong> <?= htmlspecialchars($row['service']) ?></p>
          <p><strong>Product Ref:</strong> <?= htmlspecialchars($row['product_ref']) ?></p>
          <p><strong>Details:</strong><br><?= nl2br(htmlspecialchars($row['details'])) ?></p>
          <p><strong>Received On:</strong> <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></p>
          <?php if (!empty($row['file_path']) && file_exists(__DIR__ . '/../' . $row['file_path'])): ?>
            <p><a href="../<?= $row['file_path'] ?>" class="btn btn-primary" target="_blank"><i class="bx bx-download"></i> Download File</a></p>
          <?php endif; ?>
          <a href="personalized.php" class="btn btn-secondary"><i class="bx bx-arrow-back"></i> Back</a>
        </div>
      <?php else: ?>
        <div class="alert alert-warning">No request found.</div>
      <?php endif; ?>
    </div>
  </div>

  <?php include_once('footer.php'); ?>
</div>
