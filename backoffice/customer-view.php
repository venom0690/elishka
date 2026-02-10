<?php
$page = "customers";
$fun = "clist";
include_once('head_nav.php');
include_once('config.php');

if (!isset($_GET['id'])) { die("Invalid request."); }
$id = (int) $_GET['id'];

// Fetch customer
$sql = "SELECT * FROM users WHERE id=?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res)==0) { die("Customer not found."); }
$customer = mysqli_fetch_assoc($res);

// Fetch customer orders
$sql = "SELECT id, tracking_id, total, status, created_at 
        FROM orders WHERE user_id=? ORDER BY created_at DESC";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>

<div class="layout-page">
  <?php include_once('nav_search.php'); ?>
  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <h4 class="fw-bold py-3 mb-4">
        <i class="bx bx-user-circle me-2"></i>Customer Profile - <?php echo htmlspecialchars($customer['first_name']." ".$customer['last_name']); ?>
      </h4>

      <div class="row">
        <div class="col-md-4">
          <div class="card mb-4">
            <div class="card-body">
              <h5>Details</h5>
              <p><strong>Email:</strong> <?php echo htmlspecialchars($customer['email']); ?></p>
              <p><strong>Phone:</strong> <?php echo htmlspecialchars($customer['phone']); ?></p>
              <p><strong>Address:</strong> <?php echo htmlspecialchars($customer['address'].", ".$customer['city']." ".$customer['postcode']); ?></p>
              <p><strong>Status:</strong> <?php echo ucfirst($customer['status']); ?></p>
              <p><strong>Type:</strong> <?php echo $customer['is_guest'] ? "Guest" : "Registered"; ?></p>
              <a href="customer-action.php?id=<?php echo $id; ?>&action=block" class="btn btn-warning btn-sm">Block</a>
              <a href="customer-action.php?id=<?php echo $id; ?>&action=delete" class="btn btn-danger btn-sm">Delete</a>
            </div>
          </div>
        </div>
        <div class="col-md-8">
          <div class="card">
            <div class="card-header"><h5>Orders</h5></div>
            <div class="card-body table-responsive">
              <table class="table table-bordered">
                <thead><tr><th>ID</th><th>Tracking</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                  <?php if ($orders && mysqli_num_rows($orders)>0): ?>
                    <?php while($o=mysqli_fetch_assoc($orders)): ?>
                      <tr>
                        <td>#<?php echo $o['id']; ?></td>
                        <td><?php echo $o['tracking_id']; ?></td>
                        <td>₹<?php echo number_format($o['total'],2); ?></td>
                        <td><?php echo ucfirst($o['status']); ?></td>
                        <td><?php echo date("d M Y", strtotime($o['created_at'])); ?></td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr><td colspan="5" class="text-center">No orders found.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
  <?php include_once('footer.php'); ?>
</div>
