<?php
$page = "catalog";
$fun  = "homeProd";
include_once('head_nav.php');
include_once('config.php');
?>

<div class="layout-page">
<?php include_once('nav_search.php'); ?>

<div class="content-wrapper">
<div class="container-xxl flex-grow-1 container-p-y">

<h4 class="fw-bold mb-4"><i class="bx bx-images me-2"></i> Manage Products on Home Page</h4>

<!-- ================= Filters ================= -->
<div class="card mb-4">
  <div class="card-body">
    <form id="filterForm" class="row gy-3 gx-3 align-items-end">
      <!-- Category -->
      <div class="col-md-4">
        <label class="form-label">Select Category</label>
        <select id="category_id" name="category_id" class="form-select">
          <option value="">-- Select Category --</option>
          <?php
          $catRes = mysqli_query($coni, "SELECT id, name FROM categories ORDER BY name ASC");
          while ($c = mysqli_fetch_assoc($catRes)) {
            echo "<option value='{$c['id']}'>" . htmlspecialchars($c['name']) . "</option>";
          }
          ?>
        </select>
      </div>

      <!-- Subcategory -->
      <div class="col-md-4">
        <label class="form-label">Select Subcategory</label>
        <select id="subcategory_id" name="subcategory_id" class="form-select">
          <option value="">-- Select Subcategory --</option>
        </select>
      </div>

      <!-- Classification -->
      <div class="col-md-4">
        <label class="form-label">Select Classification</label>
        <select id="classification_id" name="classification_id" class="form-select">
          <option value="">-- Select Classification --</option>
          <?php
          $classRes = mysqli_query($coni, "SELECT id, CONCAT(type, ' - ', value) AS full FROM classifications ORDER BY type, value ASC");
          while ($cl = mysqli_fetch_assoc($classRes)) {
            echo "<option value='{$cl['id']}'>" . htmlspecialchars($cl['full']) . "</option>";
          }
          ?>
        </select>
      </div>

      <div class="col-12 text-end mt-3">
        <button type="button" id="loadProducts" class="btn btn-primary">
          <i class="bx bx-search-alt"></i> Load Products
        </button>
      </div>
    </form>
  </div>
</div>

<!-- ================= Product Grid ================= -->
<div class="row" id="productGrid">
  <div class="col-12 text-center text-muted py-5">Select filters and click “Load Products”</div>
</div>

</div>
</div>

<?php include_once('footer.php'); ?>
</div>

<!-- ================= Toast Container ================= -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index:1080;">
  <div id="homeToast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body fw-semibold"></div>
      <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

<!-- ================= Scripts ================= -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
.toast {
  opacity: 0.95;
  border-radius: 8px;
  box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.card.h-100:hover { box-shadow:0 0 10px rgba(0,0,0,0.15); }
</style>

<script>
$(function(){

  // Load Subcategories when category changes
  $('#category_id').change(function(){
    var catId = $(this).val();
    $('#subcategory_id').html('<option value="">-- Select Subcategory --</option>');
    if(catId){
      $.post('uajax_load_subcategories.php', { category_id: catId }, function(data){
        $('#subcategory_id').html(data);
      }).fail(function(){
        alert('Error loading subcategories.');
      });
    }
  });

  // Load Products based on filters
  $('#loadProducts').click(function(){
    var formData = $('#filterForm').serialize();
    $('#productGrid').html('<div class="col-12 text-center py-5 text-muted">Loading products...</div>');
    $.post('uajax_load_filtered_products.php', formData, function(html){
      $('#productGrid').html(html);
    }).fail(function(){
      $('#productGrid').html('<div class="col-12 text-center py-5 text-danger">Failed to load products.</div>');
    });
  });

  // Toast logic for Show-on-Home toggle
  $(document).on('change', '.show-on-home-toggle', function(){
    var productId = $(this).data('id');
    var show = $(this).is(':checked') ? 1 : 0;
    var toastEl = $('#homeToast');
    var toastBody = toastEl.find('.toast-body');

    $.post('uajax_update_show_on_home.php', { id: productId, show_on_home: show }, function(resp){
      if($.trim(resp) === 'OK'){
        if(show === 1){
          toastBody.text('✅ Product now visible on homepage');
          toastEl.removeClass('bg-secondary').addClass('bg-success text-white');
        } else {
          toastBody.text('❎ Product removed from homepage');
          toastEl.removeClass('bg-success').addClass('bg-secondary text-white');
        }
        var toast = new bootstrap.Toast(toastEl[0]);
        toast.show();
      } else {
        alert('Error updating status: ' + resp);
      }
    }).fail(function(){
      alert('Failed to reach server.');
    });
  });

});
</script>
