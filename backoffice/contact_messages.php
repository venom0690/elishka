<?php
$page = 'marketing';
$fun  = 'contact_messages';
include_once('head_nav.php');
include_once('config.php');
?>



<div class="layout-page">

  <?php include_once('nav_search.php'); ?>

  <div class="content-wrapper">
  
  
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">📩 Contact Messages</h4>

  <div class="card">
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Message</th>
            <th>Submitted On</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $sql = "SELECT * FROM contact_messages ORDER BY id DESC";
          $res = mysqli_query($coni, $sql);
          if ($res && mysqli_num_rows($res) > 0) {
            while ($row = mysqli_fetch_assoc($res)) {
              echo '<tr>';
              echo '<td>' . $row['id'] . '</td>';
              echo '<td>' . htmlspecialchars($row['name']) . '</td>';
              echo '<td>' . htmlspecialchars($row['email']) . '</td>';
              echo '<td>' . htmlspecialchars($row['phone']) . '</td>';
              echo '<td>' . nl2br(htmlspecialchars($row['message'])) . '</td>';
              echo '<td>' . $row['created_at'] . '</td>';
              echo '</tr>';
            }
          } else {
            echo '<tr><td colspan="6" class="text-center text-muted">No messages yet.</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include_once('footer.php'); ?>
