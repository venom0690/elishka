<?php 
$page='shipping';
include_once('head_header_nav.php');
include_once('config.php');

// Fetch the latest shipping policy
$query = "SELECT * FROM shipping_policy ORDER BY updated_at DESC LIMIT 1";
$result = mysqli_query($coni, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $policy = mysqli_fetch_assoc($result);
} else {
    $policy = [
        'title'   => 'Shipping Policy',
        'content' => '<p>Shipping policy content is not available at the moment.</p>',
        'updated_at' => date('Y-m-d H:i:s')
    ];
}
?>

<!--== Search Box Area Start ==-->
<div class="body-popup-modal-area">
    <span class="modal-close"><img src="assets/img/cancel.png" alt="Close" class="img-fluid"/></span>
    <div class="modal-container d-flex">
        <div class="search-box-area">
            <div class="search-box-form">
                <form action="#" method="post">
                    <input type="search" placeholder="type keyword and hit enter"/>
                    <button class="btn" type="button"><i class="fa fa-search"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>
<!--== Search Box Area End ==-->

<!--== Page Title Area Start ==-->
<div id="page-title-area">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <div class="page-title-content">
                    <h1><?php echo htmlspecialchars($policy['title']); ?></h1>
                    <ul class="breadcrumb">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#" class="active"><?php echo htmlspecialchars($policy['title']); ?></a></li>
                    </ul>
                   
                </div>
            </div>
        </div>
    </div>
</div>
<!--== Page Title Area End ==-->

<!--== Page Content Wrapper Start ==-->
<div id="page-content-wrapper" class="p-9">
  <div class="container">
    <div class="row">
      <!-- Shipping Policy Content Start -->
      <div class="col-lg-8">
        <div class="policy-content-wrap">
          <div class="single-policy-wrap">
            <div class="policy-details">
                <h2 class="mb-4"><?php echo htmlspecialchars($policy['title']); ?></h2>

                            <?php if (!empty($policy['updated_at'])): ?>
                                <p><em>Updated on: <?php echo date('F d, Y \a\t H:i:s', strtotime($policy['updated_at'])); ?></em></p>
                            <?php endif; ?>

                            <!-- Dynamic policy content loaded from DB -->
                            <div class="policy-content">
                                <?php echo $policy['content']; ?>
                            </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Shipping Policy Content End -->

      <!-- Sidebar Start -->
      <div class="col-lg-4 mt-5 mt-lg-0">
        <div id="sidebar-area-wrap">
          <!-- Sidebar Quick Links -->
          <div class="single-sidebar-wrap">
            <h2 class="sidebar-title">Quick Links</h2>
            <div class="sidebar-body">
              <ul class="sidebar-list">
			   <li><a href="privacypolicy.php">Privacy Policy</a></li>
                <li><a href="terms.php">Terms of Service</a></li>
                <li><a href="refunds.php">Refund & Cancellation Policy</a></li>
               
                <li><a href="#">Disclaimer</a></li>
              </ul>
            </div>
          </div>

          <!-- Sidebar Support -->
          <div class="single-sidebar-wrap">
            <h2 class="sidebar-title">Support</h2>
            <div class="sidebar-body">
              <p>Need help or clarification? Reach out to our support team anytime.</p>
              <a href="mailto:info@elleishka.in" class="btn-add-to-cart">Contact Us <i class="fa fa-envelope"></i></a>
            </div>
          </div>
        </div>
      </div>
      <!-- Sidebar End -->
    </div>
  </div>
</div>
<!--== Page Content Wrapper End ==-->

<?php 
include_once('footer.php');
?>
