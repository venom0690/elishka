<?php
$page = "marketing";
$fun = "coupons";
include_once('head_nav.php');
include_once('config.php');
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-gift me-2"></i>Admin: Discounts & Coupons Management</h4>

            <!-- Add / Create New Coupon -->
            <div class="mb-4">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#couponModal">Create / Modify Coupon</button>
            </div>

            <!-- Discounts & Coupons Table -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>ID / Code</th>
                                <th>Type</th>
                                <th>Value</th>
                                <th>Min Order</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query = "SELECT * FROM coupons ORDER BY id DESC";
                            $result = mysqli_query($coni, $query);
                            while($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr>
                                <td>#<?= $row['id'] ?> (<?= htmlspecialchars($row['code']) ?>)</td>
                                <td><?= ucfirst($row['type']) ?></td>
                                <td><?= $row['type']=='percentage' ? $row['discount'].'%' : '₹'.$row['discount'] ?></td>
                                <td>₹<?= number_format($row['min_order'],2) ?></td>
                                <td><?= $row['expiry_date'] ?: 'N/A' ?></td>
                                <td><?= ucfirst($row['status']) ?></td>
                                <td>
                                    <?php if($row['status']=='active'): ?>
                                        <button class="btn btn-sm btn-info" onclick="editCoupon(<?= $row['id'] ?>)">Modify</button>
                                        <button class="btn btn-sm btn-warning" onclick="withdrawCoupon(<?= $row['id'] ?>)">Withdraw</button>
                                    <?php else: ?>
                                        <span class="text-muted">Withdrawn</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>

<!-- Coupon Modal -->
<div class="modal fade" id="couponModal" tabindex="-1" aria-labelledby="couponModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="couponForm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="couponModalLabel">Create / Modify Coupon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" id="coupon-id" value="">
                <div class="mb-3">
                    <label class="form-label">Coupon Code</label>
                    <input type="text" class="form-control" name="code" id="coupon-code" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select class="form-select" name="type" id="coupon-type" required>
                        <option value="percentage">Percentage</option>
                        <option value="fixed">Fixed Amount</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Discount Value</label>
                    <input type="number" step="0.01" class="form-control" name="discount" id="coupon-discount" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Minimum Order</label>
                    <input type="number" step="0.01" class="form-control" name="min_order" id="coupon-min-order" value="0">
                </div>
                <div class="mb-3">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" class="form-control" name="expiry_date" id="coupon-expiry">
                </div>
                <div class="mb-3">
                    <label class="form-label">Reason (for Modify / Withdraw)</label>
                    <textarea class="form-control" name="reason" id="coupon-reason"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Save Coupon</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </form>
  </div>
</div>

<script>
function editCoupon(id){
    // Fetch data via AJAX
    fetch('coupon-process.php', {
        method: 'POST',
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: 'action=fetch&id='+id
    }).then(res=>res.json()).then(data=>{
        if(data.success){
            document.getElementById('coupon-id').value = data.coupon.id;
            document.getElementById('coupon-code').value = data.coupon.code;
            document.getElementById('coupon-type').value = data.coupon.type;
            document.getElementById('coupon-discount').value = data.coupon.discount;
            document.getElementById('coupon-min-order').value = data.coupon.min_order;
            document.getElementById('coupon-expiry').value = data.coupon.expiry_date;
            document.getElementById('coupon-reason').value = '';
            new bootstrap.Modal(document.getElementById('couponModal')).show();
        } else {
            alert('Coupon not found');
        }
    });
}

function withdrawCoupon(id){
    let reason = prompt("Provide reason for withdrawal:");
    if(!reason) return;
    if(confirm("Are you sure to withdraw this coupon?")){
        fetch('coupon-process.php', {
            method:'POST',
            headers: {'Content-Type':'application/x-www-form-urlencoded'},
            body: `action=withdraw&id=${id}&reason=${encodeURIComponent(reason)}`
        }).then(res=>res.text()).then(res=>{
            alert(res);
            location.reload();
        });
    }
}

// Form submission
document.getElementById('couponForm').addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    formData.append('action', 'save');

    fetch('coupon-process.php', {
        method:'POST',
        body: formData
    }).then(res=>res.text()).then(res=>{
        alert(res);
        location.reload();
    });
});
</script>
