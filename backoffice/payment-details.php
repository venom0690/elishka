<?php
$page = "payments";
$fun="pall";
include_once('head_nav.php');
include_once('config.php');

// Get ID
if (!isset($_GET['id'])) {
    die("Payment ID missing.");
}
$payment_id = (int) $_GET['id'];

// Fetch payment + order + customer
$sql = "SELECT p.*, o.tracking_id, o.billing_name, o.billing_email, o.billing_phone, o.total, o.created_at AS order_date 
        FROM payments p
        JOIN orders o ON p.order_id = o.id
        WHERE p.id=?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $payment_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

if (!$res || mysqli_num_rows($res) == 0) {
    die("Payment not found.");
}
$payment = mysqli_fetch_assoc($res);
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-credit-card me-2"></i> Payment #P<?php echo $payment['id']; ?> Details
            </h4>

            <div class="card mb-4">
                <div class="card-body">
                    <h5>Payment Summary</h5>
                    <p><strong>Order:</strong> <a href="order-details.php?id=<?php echo $payment['order_id']; ?>">#<?php echo $payment['tracking_id']; ?></a></p>
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($payment['billing_name']); ?> (<?php echo $payment['billing_email']; ?>, <?php echo $payment['billing_phone']; ?>)</p>
                    <p><strong>Order Total:</strong> ₹<?php echo number_format($payment['total'], 2); ?></p>
                    <p><strong>Payment Method:</strong> <?php echo strtoupper($payment['payment_method']); ?></p>
                    <p><strong>Status:</strong> 
                        <?php if ($payment['payment_status'] == 'paid'): ?>
                            <span class="badge bg-success">Paid</span>
                        <?php elseif ($payment['payment_status'] == 'pending'): ?>
                            <span class="badge bg-warning">Pending</span>
                        <?php elseif ($payment['payment_status'] == 'failed'): ?>
                            <span class="badge bg-danger">Failed</span>
                        <?php elseif ($payment['payment_status'] == 'refunded'): ?>
                            <span class="badge bg-info">Refunded</span>
                        <?php endif; ?>
                    </p>
                    <p><strong>Amount:</strong> ₹<?php echo number_format($payment['amount'],2); ?></p>
                    <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($payment['transaction_id']); ?></p>
                    <p><strong>Payment Date:</strong> <?php echo $payment['created_at']; ?></p>

                    <?php if ($payment['refunded_amount'] > 0): ?>
                        <hr>
                        <h5>Refund Details</h5>
                        <p><strong>Refunded Amount:</strong> ₹<?php echo number_format($payment['refunded_amount'],2); ?></p>
                        <p><strong>Refunded At:</strong> <?php echo $payment['refunded_at']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Admin Actions</h5>
                    <?php if ($payment['payment_status'] == 'paid' && $payment['refunded_amount'] == 0): ?>
                        <a href="payment-action.php?id=<?php echo $payment_id; ?>&action=refund" class="btn btn-danger">Refund Payment</a>
                    <?php elseif ($payment['payment_status'] == 'pending'): ?>
                        <a href="payment-action.php?id=<?php echo $payment_id; ?>&action=mark_paid" class="btn btn-success">Mark as Paid</a>
                    <?php endif; ?>
                    <a href="payments-all.php" class="btn btn-secondary">Back</a>
                </div>
            </div>

        </div>

    </div>

    <?php include_once('footer.php'); ?>
</div>
