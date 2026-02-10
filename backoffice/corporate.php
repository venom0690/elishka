<?php
// ========================================================
// corporate_requests.php — Manage Corporate Gift Enquiries
// ========================================================
$page = "catalog";
$fun = "corporate";
include_once('head_nav.php');
include_once('config.php');
?>

<div class="layout-page">
  <?php include_once('nav_search.php'); ?>

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">

      <h4 class="fw-bold py-3 mb-4">
        <i class="bx bx-gift me-2"></i> Corporate Gifting Enquiries
      </h4>

      <div class="card">
        <div class="card-body">

          <table class="table table-striped table-bordered align-middle" id="corporateTable">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Company</th>
                <th>Contact Person</th>
                <th>Contact Info</th>
                <th>Quantity</th>
                <th>Budget</th>
                <th>Message</th>
               
                <th>Status</th>
              
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT * FROM corporate_requests ORDER BY created_at DESC";
              $result = mysqli_query($coni, $sql);

              if ($result && mysqli_num_rows($result) > 0):
                while ($row = mysqli_fetch_assoc($result)):
                  $id = (int)$row['id'];
                  $csv = !empty($row['csv']) ? $row['csv'] : '';
                  $status = $row['status'];
              ?>
                <tr id="row-<?php echo $id; ?>">
                  <td><?php echo $id; ?></td>
                  <td><?php echo htmlspecialchars($row['company']); ?></td>
                  <td><?php echo htmlspecialchars($row['contact_name']); ?></td>
                  <td>
                    <strong>Email:</strong> <?php echo htmlspecialchars($row['email']); ?><br>
                    <strong>Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?>
                  </td>
                  <td><?php echo htmlspecialchars($row['quantity']); ?></td>
                  <td>₹<?php echo htmlspecialchars($row['budget']); ?></td>
                  <td style="max-width:250px;"><?php echo nl2br(htmlspecialchars($row['message'])); ?></td>

                 

                  <td>
                    <span class="badge <?php echo ($status == 'Served') ? 'bg-success' : 'bg-warning'; ?> status-label">
                      <?php echo $status; ?>
                    </span><br>
                    <button class="btn btn-sm btn-outline-secondary mt-1 toggle-status"
                            data-id="<?php echo $id; ?>" data-status="<?php echo $status; ?>">
                      Mark as <?php echo ($status == 'Served') ? 'Pending' : 'Served'; ?>
                    </button>
                  </td>



                  <td>
                    <a href="view_corporate_request.php?id=<?php echo $id; ?>" class="btn btn-sm btn-info mb-1">
                      <i class="bx bx-show-alt"></i> View
                    </a>
                    <a href="delete_corporate_request.php?id=<?php echo $id; ?>" class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this enquiry?');">
                      <i class="bx bx-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php
                endwhile;
              else:
              ?>
                <tr><td colspan="11" class="text-center">No corporate gift enquiries found.</td></tr>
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
.badge.bg-success { background-color: #d4edda; color: #155724; }
.badge.bg-warning { background-color: #fff3cd; color: #856404; }
</style>

<!--== JS ==-->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function(){
  $(".toggle-status").click(function(){
    var btn = $(this);
    var id = btn.data("id");
    var currentStatus = btn.data("status");
    var newStatus = (currentStatus === "Served") ? "Pending" : "Served";

    $.post("update_corporate_status.php", { id: id, status: newStatus }, function(resp){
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
