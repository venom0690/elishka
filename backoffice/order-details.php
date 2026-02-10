<?php
$page = "orders";
$fun  = "all";
include_once('head_nav.php');
include_once('config.php');

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$order_id = (int) $_GET['id'];

// Flash
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// === Fetch order ===
$sql = "SELECT o.*, p.payment_method, p.payment_status, p.transaction_id, 
               p.amount, p.refunded_amount, p.refunded_at
        FROM orders o
        LEFT JOIN payments p ON o.id = p.order_id
        WHERE o.id = ?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res) == 0) {
    die("Order not found.");
}
$order = mysqli_fetch_assoc($res);

// === Fetch ordered items (with colors) ===
$sql = "SELECT oi.product_id, 
               IFNULL(oi.product_name, pr.name) AS product_name,
               oi.color_name, oi.color_hex, oi.price, oi.qty, oi.line_total
        FROM order_items oi
        LEFT JOIN products pr ON oi.product_id = pr.id
        WHERE oi.order_id = ?";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-receipt me-2"></i>
                Order #<?php echo $order['id']; ?> Details
            </h4>

            <?php if (!empty($flash)): ?>
                <div class="alert alert-info"><?php echo $flash; ?></div>
            <?php endif; ?>

            <!-- === Order Summary === -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Order Summary</h5>
                    <p><strong>Tracking ID:</strong> <?php echo htmlspecialchars($order['tracking_id']); ?></p>
                    <p><strong>Status:</strong>
                        <span class="badge 
                            <?php 
                                if ($order['status']=='pending') echo 'bg-warning';
                                elseif ($order['status']=='completed') echo 'bg-success';
                                elseif ($order['status']=='cancelled') echo 'bg-danger';
                                elseif ($order['status']=='shipped') echo 'bg-primary';
                                else echo 'bg-secondary';
                            ?>">
                            <?php echo ucfirst(str_replace("_"," ",$order['status'])); ?>
                        </span>
                    </p>
                    <p><strong>Order Date:</strong> <?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></p>
                    <p><strong>Total:</strong> ₹<?php echo number_format($order['total'],2); ?></p>
                </div>
            </div>

            <!-- === Billing & Shipping === -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Billing Details</h5>
                            <p><?php echo htmlspecialchars($order['billing_name']); ?></p>
                            <p><?php echo htmlspecialchars($order['billing_email']); ?></p>
                            <p><?php echo htmlspecialchars($order['billing_phone']); ?></p>
                            <p><?php echo htmlspecialchars($order['billing_address']); ?>,
                               <?php echo htmlspecialchars($order['billing_city']); ?> -
                               <?php echo htmlspecialchars($order['billing_postcode']); ?>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h5>Shipping Details</h5>
                            <p><?php echo htmlspecialchars($order['shipping_address']); ?>,
                               <?php echo htmlspecialchars($order['shipping_city']); ?> -
                               <?php echo htmlspecialchars($order['shipping_postcode']); ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- === Ordered Items === -->
            <div class="card mb-4">
                <div class="card-body table-responsive">
                    <h5>Ordered Products</h5>
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Color</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($items && mysqli_num_rows($items) > 0): ?>
                                <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                                        <td>
                                            <?php if (!empty($item['color_name']) || !empty($item['color_hex'])): ?>
                                                <span style="display:inline-block;width:16px;height:16px;border-radius:50%;
                                                             border:1px solid #999;
                                                             background:<?php echo htmlspecialchars($item['color_hex']); ?>;
                                                             vertical-align:middle;margin-right:6px;"></span>
                                                <?php echo htmlspecialchars($item['color_name']); ?>
                                            <?php else: ?>
                                                <em class="text-muted">Default</em>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo (int)$item['qty']; ?></td>
                                        <td>₹<?php echo number_format($item['price'],2); ?></td>
                                        <td>₹<?php echo number_format($item['line_total'],2); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="5" class="text-center text-muted">No items found for this order.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- === Payment Info === -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5>Payment Information</h5>
                    <p><strong>Method:</strong> <?php echo strtoupper($order['payment_method'] ?: '-'); ?></p>
                    <p><strong>Status:</strong>
                        <span class="badge 
                            <?php 
                                if ($order['payment_status']=='paid') echo 'bg-success';
                                elseif ($order['payment_status']=='pending') echo 'bg-warning';
                                elseif ($order['payment_status']=='failed') echo 'bg-danger';
                                elseif ($order['payment_status']=='refunded') echo 'bg-info';
                                else echo 'bg-secondary';
                            ?>">
                            <?php echo ucfirst($order['payment_status'] ?: 'N/A'); ?>
                        </span>
                    </p>
                    <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($order['transaction_id'] ?: '-'); ?></p>
                    <p><strong>Amount:</strong> ₹<?php echo number_format($order['amount'],2); ?></p>
                    <?php if (!empty($order['refunded_amount']) && $order['refunded_amount'] > 0): ?>
                        <p><strong>Refunded:</strong> ₹<?php echo number_format($order['refunded_amount'],2); ?> 
                        on <?php echo htmlspecialchars($order['refunded_at']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- === Admin CTAs === -->
            <div class="card">
                <div class="card-body">
                    <h5>Admin Actions</h5>
                    <div class="btn-group">
                        <?php if ($order['status']=='pending'): ?>
                            <a href="order-action.php?id=<?php echo $order['id']; ?>&action=ship" class="btn btn-sm btn-primary">Mark Shipped</a>
                            <a href="order-action.php?id=<?php echo $order['id']; ?>&action=cancel" class="btn btn-sm btn-danger">Cancel</a>
                        <?php elseif (in_array($order['status'], ['shipped','in_transit'])): ?>
                            <a href="order-action.php?id=<?php echo $order['id']; ?>&action=complete" class="btn btn-sm btn-success">Mark Completed</a>
                        <?php endif; ?>

                        <?php if ($order['payment_status']=='pending'): ?>
                            <a href="payment-action.php?id=<?php echo $order['id']; ?>&action=mark_paid" class="btn btn-sm btn-success">Mark Paid</a>
                        <?php elseif ($order['payment_status']=='paid'): ?>
                            <a href="payment-action.php?id=<?php echo $order['id']; ?>&action=refund" class="btn btn-sm btn-warning">Refund</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>
