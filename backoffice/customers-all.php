<?php
$page = "customers";
$fun = "clist";
include_once('head_nav.php');
include_once('config.php');

// Fetch all customers
$sql = "SELECT id, first_name, last_name, email, phone, city, status, created_at, is_guest 
        FROM users ORDER BY created_at DESC";
$res = mysqli_query($coni, $sql);
?>

<div class="layout-page">

  <?php include_once('nav_search.php'); ?>

  <div class="content-wrapper">

    <div class="container-xxl flex-grow-1 container-p-y">

      <h4 class="fw-bold py-3 mb-4">
        <i class="bx bx-user me-2"></i>Customer Management
      </h4>

      <div class="card">
        <div class="card-header">
          <h5 class="m-0">All Customers</h5>
        </div>
        <div class="card-body table-responsive">
          <table class="table table-bordered">
            <thead class="table-light">
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Type</th>
                <th>Status</th>
                <th>Joined</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($res && mysqli_num_rows($res) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                  <tr>
                    <td>#<?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['first_name']." ".$row['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['phone']); ?></td>
                    <td><?php echo htmlspecialchars($row['city']); ?></td>
                    <td><?php echo $row['is_guest'] ? "Guest" : "Registered"; ?></td>
                    <td>
                      <?php if ($row['status']=='active'): ?>
                        <span class="badge bg-success">Active</span>
                      <?php elseif ($row['status']=='blocked'): ?>
                        <span class="badge bg-warning">Blocked</span>
                      <?php else: ?>
                        <span class="badge bg-danger">Deleted</span>
                      <?php endif; ?>
                    </td>
                    <td><?php echo date("d M Y", strtotime($row['created_at'])); ?></td>
                    <td>
                      <a href="customer-view.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">View</a>
                      <?php if ($row['status']=='active'): ?>
                        <a href="customer-action.php?id=<?php echo $row['id']; ?>&action=block" class="btn btn-sm btn-warning">Block</a>
                        <a href="customer-action.php?id=<?php echo $row['id']; ?>&action=delete" class="btn btn-sm btn-danger">Delete</a>
                      <?php elseif ($row['status']=='blocked'): ?>
                        <a href="customer-action.php?id=<?php echo $row['id']; ?>&action=activate" class="btn btn-sm btn-success">Activate</a>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="9" class="text-center">No customers found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>

  <?php include_once('footer.php'); ?>
</div>
