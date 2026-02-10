<?php
$page = "payments";
$fun = "pall";
include_once('head_nav.php');
include_once('config.php');

// Flash message (optional success/error)
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Fetch payment counts by status
$counts = [
    'pending' => 0,
    'paid'    => 0,
    'failed'  => 0,
    'refunded'=> 0
];

$sql = "SELECT payment_status, COUNT(*) as cnt FROM payments GROUP BY payment_status";
$res = mysqli_query($coni, $sql);
while ($row = mysqli_fetch_assoc($res)) {
    $status = isset($row['payment_status']) ? $row['payment_status'] : '';
    $counts[$status] = isset($row['cnt']) ? (int)$row['cnt'] : 0;
}

// Fetch all payments with order info (latest first)
$sql = "SELECT p.*, o.tracking_id, o.billing_name
        FROM payments p
        LEFT JOIN orders o ON p.order_id = o.id
        ORDER BY p.created_at DESC";
$res = mysqli_query($coni, $sql);
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-credit-card me-2"></i>Payments
                <a href="payment_logs.php" class="btn btn-sm btn-outline-secondary float-end">View Payment Logs</a>
            </h4>

            <?php if (!empty($flash)): ?>
                <div class="alert alert-info"><?php echo htmlspecialchars($flash); ?></div>
            <?php endif; ?>

            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Pending</h6>
                            <h3><?php echo (int)$counts['pending']; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Paid</h6>
                            <h3><?php echo (int)$counts['paid']; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Failed</h6>
                            <h3><?php echo (int)$counts['failed']; ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Refunded</h6>
                            <h3><?php echo (int)$counts['refunded']; ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="m-0">All Payments</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Amount</th>
                                <th>Transaction</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($res && mysqli_num_rows($res) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($res)): 
                                $pid = isset($row['id']) ? (int)$row['id'] : 0;
                                $method = !empty($row['payment_method']) ? strtoupper($row['payment_method']) : '-';
                                $status = !empty($row['payment_status']) ? $row['payment_status'] : 'pending';
                                $amount = isset($row['amount']) ? number_format($row['amount'],2) : '0.00';
                                $trans = !empty($row['transaction_id']) ? $row['transaction_id'] : '-';
                                $date = !empty($row['created_at']) ? date("d M Y, H:i", strtotime($row['created_at'])) : '-';
                                $tracking = !empty($row['tracking_id']) ? htmlspecialchars($row['tracking_id']) : '-';
                                $customer = !empty($row['billing_name']) ? htmlspecialchars($row['billing_name']) : '-';
                            ?>
                                <tr>
                                    <td>#P<?php echo $pid; ?></td>
                                    <td><?php echo $tracking; ?></td>
                                    <td><?php echo $customer; ?></td>
                                    <td><?php echo $method; ?></td>
                                    <td>
                                        <?php 
                                            $badge = 'bg-secondary';
                                            if ($status=='paid') $badge='bg-success';
                                            elseif ($status=='pending') $badge='bg-warning';
                                            elseif ($status=='failed') $badge='bg-danger';
                                            elseif ($status=='refunded') $badge='bg-info';
                                        ?>
                                        <span class="badge <?php echo $badge; ?>"><?php echo ucfirst($status); ?></span>
                                    </td>
                                    <td>₹<?php echo $amount; ?></td>
                                    <td><?php echo htmlspecialchars($trans); ?></td>
                                    <td><?php echo $date; ?></td>
                                    <td>
                                        <a href="payment-view.php?id=<?php echo $pid; ?>" class="btn btn-sm btn-primary">View</a>
                                        <?php if ($status=='pending'): ?>
                                            <a href="payment-action.php?id=<?php echo $pid; ?>&action=mark_paid" class="btn btn-sm btn-success">Mark Paid</a>
                                            <a href="payment-action.php?id=<?php echo $pid; ?>&action=fail" class="btn btn-sm btn-danger">Mark Failed</a>
                                        <?php elseif ($status=='paid'): ?>
                                            <a href="payment-action.php?id=<?php echo $pid; ?>&action=refund" class="btn btn-sm btn-warning">Refund</a>
                                        <?php endif; ?>
										<a href="payment-logs.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-sm btn-secondary">View Logs</a>

                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="9" class="text-center">No payments found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>

    <?php include_once('footer.php'); ?>
</div>
