<?php
$page = "payments";
$fun = "logs";
include_once('head_nav.php');
include_once('config.php');

$payment_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch logs
$sql = "SELECT * FROM payment_logs WHERE payment_id=? ORDER BY created_at DESC";
$stmt = mysqli_prepare($coni, $sql);
mysqli_stmt_bind_param($stmt, "i", $payment_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-history me-2"></i> Payment Logs (Payment #<?php echo $payment_id; ?>)</h4>
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Admin</th>
                                <th>Action</th>
                                <th>Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res && mysqli_num_rows($res) > 0): ?>
                                <?php while($row = mysqli_fetch_assoc($res)): ?>
                                    <tr>
                                        <td><?php echo $row['created_at']; ?></td>
                                        <td><?php echo htmlspecialchars($row['admin_name']); ?></td>
                                        <td><?php echo htmlspecialchars($row['action']); ?></td>
                                        <td><?php echo htmlspecialchars($row['note']); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center">No logs found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php include_once('footer.php'); ?>
</div>
