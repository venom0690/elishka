<?php
$page = "payments";
$fun  = "ppending";
include_once('head_nav.php');
include_once('config.php');

// Flash
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Fetch pending payments
$sql = "SELECT p.*, o.tracking_id, o.billing_name, o.total 
        FROM payments p 
        JOIN orders o ON p.order_id = o.id 
        WHERE p.payment_status='pending' 
        ORDER BY p.created_at DESC";
$res = mysqli_query($coni, $sql);
?>
<div class="layout-page">
  <?php include_once('nav_search.php'); ?>
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <h4 class="fw-bold py-3 mb-4"><i class="bx bx-time-five me-2"></i>Pending Payments</h4>

      <?php if (!empty($flash)): ?>
        <div class="alert alert-info"><?php echo $flash; ?></div>
      <?php endif; ?>

      <div class="card">
        <div class="card-body table-responsive">
          <table class="table table-bordered">
            <thead class="table-light">
              <tr>
                <th>Payment ID</th>
                <th>Order</th>
                <th>Customer</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Created</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
            <?php if ($res && mysqli_num_rows($res)>0): ?>
              <?php while($row=mysqli_fetch_assoc($res)): ?>
                <tr>
                  <td>#P<?php echo $row['id']; ?></td>
                  <td><?php echo $row['tracking_id']; ?></td>
                  <td><?php echo htmlspecialchars($row['billing_name']); ?></td>
                  <td><?php echo strtoupper($row['payment_method']); ?></td>
                  <td>₹<?php echo number_format($row['amount'],2); ?></td>
                  <td><?php echo $row['created_at']; ?></td>
                  <td>
                    <a href="payment-view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">View</a>
                    <a href="payment-action.php?id=<?php echo $row['id']; ?>&action=mark_paid" class="btn btn-sm btn-success">Mark Paid</a>
                    <a href="payment-action.php?id=<?php echo $row['id']; ?>&action=fail" class="btn btn-sm btn-danger">Mark Failed</a>
					<a href="payment-logs.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-sm btn-secondary">View Logs</a>

                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center">No pending payments found.</td></tr>
            <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
  <?php include_once('footer.php'); ?>
</div>
