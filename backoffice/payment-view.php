<?php
$page="payments";
$fun="pall";
include_once('head_nav.php');
include_once('config.php');

if (!isset($_GET['id'])) die("Payment ID missing.");
$pid = (int)$_GET['id'];

$sql = "SELECT p.*, o.tracking_id, o.billing_name, o.total FROM payments p JOIN orders o ON p.order_id = o.id WHERE p.id = ?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res)==0) die("Payment not found.");
$payment = mysqli_fetch_assoc($res);

// fetch logs
$sql = "SELECT * FROM payment_logs WHERE payment_id = ? ORDER BY created_at DESC";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $pid);
mysqli_stmt_execute($stmt);
$logs = mysqli_stmt_get_result($stmt);
?>
<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-credit-card me-2"></i>Payment #P<?php echo $payment['id']; ?> Details</h4>

            <div class="card mb-4">
                <div class="card-body">
                    <p><strong>Order:</strong> <?php echo htmlspecialchars($payment['tracking_id']); ?> (Order #<?php echo $payment['order_id']; ?>)</p>
                    <p><strong>Customer:</strong> <?php echo htmlspecialchars($payment['billing_name']); ?></p>
                    <p><strong>Method:</strong> <?php echo strtoupper($payment['payment_method']); ?></p>
                    <p><strong>Status:</strong> <?php echo ucfirst($payment['payment_status']); ?></p>
                    <p><strong>Amount:</strong> ₹<?php echo number_format($payment['amount'],2); ?></p>
                    <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($payment['transaction_id']); ?></p>
                    <?php if (!empty($payment['refunded_amount']) && $payment['refunded_amount']>0): ?>
                        <p><strong>Refunded:</strong> ₹<?php echo number_format($payment['refunded_amount'],2); ?> on <?php echo $payment['refunded_at']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5>Payment Audit Logs</h5>
                    <table class="table table-bordered">
                        <thead><tr><th>Action</th><th>Note</th><th>By</th><th>At</th></tr></thead>
                        <tbody>
                            <?php if ($logs && mysqli_num_rows($logs)>0): while($l=mysqli_fetch_assoc($logs)): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($l['action']); ?></td>
                                    <td><?php echo htmlspecialchars($l['note']); ?></td>
                                    <td><?php echo htmlspecialchars($l['admin_name']); ?></td>
                                    <td><?php echo date("d M Y H:i", strtotime($l['created_at'])); ?></td>
                                </tr>
                            <?php endwhile; else: ?>
                                <tr><td colspan="4" class="text-center">No logs found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="mt-3">
                        <a href="payment-action.php?id=<?php echo $payment['id']; ?>&action=mark_paid" class="btn btn-success btn-sm">Mark Paid</a>
                        <a href="payment-action.php?id=<?php echo $payment['id']; ?>&action=refund" class="btn btn-warning btn-sm">Refund</a>
                        <a href="payment-action.php?id=<?php echo $payment['id']; ?>&action=fail" class="btn btn-danger btn-sm">Mark Failed</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>