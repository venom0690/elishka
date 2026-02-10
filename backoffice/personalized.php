<?php
// ========================================================
// personalized.php — Manage Personalisation Requests
// ========================================================
$page = "catalog";
$fun = "person";
include_once('head_nav.php');
include_once('config.php');
?>

<div class="layout-page">
  <?php include_once('nav_search.php'); ?>

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <h4 class="fw-bold py-3 mb-4">
        <i class="bx bx-paint me-2"></i> Personalisation Requests
      </h4>

      <div class="card">
        <div class="card-body">
          <table class="table table-striped table-bordered align-middle" id="requestsTable">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Contact</th>
                <th>Service</th>
                <th>Product Ref</th>
               
                <th>File</th>
                <th>Status</th>
               
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM personalisation_requests ORDER BY created_at DESC";
              $result = mysqli_query($coni, $sql);

              if ($result && mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
                  $id = (int)$row['id'];
                  $filePath = !empty($row['file_path']) ? $row['file_path'] : '';
                  $status = $row['status'];
              ?>
                  <tr id="row-<?php echo $id; ?>">
                    <td><?php echo $id; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                      <strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?><br>
                      <strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?>
                    </td>
                    <td><span class="badge bg-label-primary"><?php echo htmlspecialchars($row['service']); ?></span></td>
                    <td><?php echo htmlspecialchars($row['product_ref']); ?></td>
                   
                    <td>
                      <?php if ($filePath && file_exists(__DIR__ . '/../' . $filePath)): ?>
                        <a href="../<?php echo $filePath; ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                          <i class="bx bx-download"></i> Download
                        </a>
                      <?php else: ?>
                        <span class="text-muted small">No File</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="badge <?php echo ($status == 'Served') ? 'bg-success' : 'bg-warning'; ?> status-label">
                        <?php echo $status; ?>
                      </span>
                      <button class="btn btn-sm btn-outline-secondary mt-1 toggle-status" data-id="<?php echo $id; ?>" data-status="<?php echo $status; ?>">
                        Mark as <?php echo ($status == 'Served') ? 'Pending' : 'Served'; ?>
                      </button>
                    </td>
                   
                    <td>
                      <a href="view_personalisation.php?id=<?php echo $id; ?>" class="btn btn-sm btn-info mb-1">
                        <i class="bx bx-show-alt"></i> View
                      </a>
                      <a href="delete_personalisation.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger"
                         onclick="return confirm('Delete this request?');">
                        <i class="bx bx-trash"></i>
                      </a>
                    </td>
                  </tr>
              <?php
                endwhile;
              else:
              ?>
                <tr><td colspan="10" class="text-center">No personalization requests found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

  <?php include_once('footer.php'); ?>
</div>

<style>
.table td, .table th { vertical-align: middle; }
.badge.bg-label-primary { background: #f3e9eb; color: #c76c7c; padding: 5px 8px; border-radius: 4px; }
.badge.bg-warning { background-color: #fff3cd; color: #856404; }
.badge.bg-success { background-color: #d4edda; color: #155724; }
</style>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
  $(".toggle-status").click(function(){
    var btn = $(this);
    var id = btn.data("id");
    var currentStatus = btn.data("status");
    var newStatus = (currentStatus === "Served") ? "Pending" : "Served";

    $.post("update_personalisation_status.php", { id: id, status: newStatus }, function(resp){
      if(resp.trim() === "ok"){
        var row = $("#row-" + id);
        var badge = row.find(".status-label");
        badge.text(newStatus);

        if(newStatus === "Served"){
          badge.removeClass("bg-warning").addClass("bg-success");
          btn.text("Mark as Pending");
        } else {
          badge.removeClass("bg-success").addClass("bg-warning");
          btn.text("Mark as Served");
        }

        btn.data("status", newStatus);
      } else {
        alert("Error updating status. Try again.");
      }
    });
  });
});
</script>
