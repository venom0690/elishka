<?php
$page = "orders";
$fun = "returned";
include_once('head_nav.php');
include_once('config.php');

// Flash
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Fetch returns with order + payment
$sql = "SELECT 
            r.id AS rma_id, r.reason, r.status, r.qty, r.created_at,
            o.billing_name, o.tracking_id,
            p.name AS product_name,
            pay.payment_status
        FROM returns r
        JOIN orders o ON r.order_id = o.id
        JOIN products p ON r.product_id = p.id
        LEFT JOIN payments pay ON r.order_id = pay.order_id
        ORDER BY r.created_at DESC";
$res = mysqli_query($coni, $sql);
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4">
                <i class="bx bx-rotate-left me-2"></i>Returns & RMAs
            </h4>

            <?php if (!empty($flash)): ?>
                <div class="alert alert-info"><?php echo $flash; ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>RMA ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Qty</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($res && mysqli_num_rows($res) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($res)): ?>
                                <tr>
                                    <td>#R<?php echo $row['rma_id']; ?></td>
                                    <td><?php echo htmlspecialchars($row['billing_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                                    <td><?php echo (int)$row['qty']; ?></td>
                                    <td><?php echo htmlspecialchars($row['reason']); ?></td>
                                    <td><?php echo ucfirst(str_replace("_"," ",$row['status'])); ?></td>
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
                                    <td>
                                        <a href="return-details.php?id=<?php echo $row['rma_id']; ?>" class="btn btn-sm btn-primary">View</a>
                                        <?php if ($row['status']=='pending'): ?>
                                            <a href="return-action.php?id=<?php echo $row['rma_id']; ?>&action=approve" class="btn btn-sm btn-success">Approve</a>
                                            <a href="return-action.php?id=<?php echo $row['rma_id']; ?>&action=reject" class="btn btn-sm btn-danger">Reject</a>
                                        <?php elseif ($row['status']=='in_process'): ?>
                                            <a href="return-action.php?id=<?php echo $row['rma_id']; ?>&action=complete" class="btn btn-sm btn-success">Mark Completed</a>
                                        <?php endif; ?>
										<a href="order-logs.php?id=<?php echo $row['id']; ?>" 
   class="btn btn-sm btn-secondary">View Logs</a>

                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">No returns found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>
