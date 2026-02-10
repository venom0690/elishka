<?php
$page = "orders";
$fun = "pending";
include_once('head_nav.php');
include_once('config.php');

// Flash
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Fetch pending orders
$sql = "SELECT 
            o.id, o.tracking_id, o.billing_name, o.total, o.status, o.created_at,
            p.payment_method, p.payment_status, p.transaction_id
        FROM orders o
        LEFT JOIN payments p ON o.id = p.order_id
        WHERE o.status='pending'
        ORDER BY o.created_at DESC";
$res = mysqli_query($coni, $sql);
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-hourglass me-2"></i>Pending Orders
            </h4>

            <?php if (!empty($flash)): ?>
                <div class="alert alert-info"><?php echo $flash; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Tracking</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($res && mysqli_num_rows($res) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($res)): ?>
                                <tr>
                                    <td>#<?php echo $row['id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['tracking_id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['billing_name']); ?></td>
                                    <td>₹<?php echo number_format($row['total'], 2); ?></td>
                                    <td><?php echo strtoupper($row['payment_method'] ?: '-'); ?></td>
                                    <td>
                                        <span class="badge <?php 
                                            if ($row['payment_status']=='paid') echo 'bg-success';
                                            elseif ($row['payment_status']=='pending') echo 'bg-warning';
                                            elseif ($row['payment_status']=='failed') echo 'bg-danger';
                                            elseif ($row['payment_status']=='refunded') echo 'bg-info';
                                            else echo 'bg-secondary';
                                        ?>">
                                            <?php echo ucfirst($row['payment_status'] ?: 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date("d M Y, h:i A", strtotime($row['created_at'])); ?></td>
                                    <td>
                                        <a href="order-details.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">View</a>
                                        <a href="order-action.php?id=<?php echo $row['id']; ?>&action=ship" class="btn btn-sm btn-success">Mark Shipped</a>
                                        <a href="order-action.php?id=<?php echo $row['id']; ?>&action=cancel" class="btn btn-sm btn-danger">Cancel</a>
										<a href="order-logs.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-sm btn-secondary">View Logs</a>

										
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">No pending orders found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>
