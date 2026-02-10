<?php 
$page = 'privacy';
include_once('head_header_nav.php');
include_once('config.php');

// Fetch the latest privacy policy record
$query = "SELECT * FROM privacy_policy ORDER BY updated_at DESC LIMIT 1";
$result = mysqli_query($coni, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $policy = mysqli_fetch_assoc($result);
} else {
    $policy = [
        'title'       => 'Privacy Policy',
        'content'     => '<p>No privacy policy has been set yet.</p>',
        'updated_at'  => ''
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

            <!-- Privacy Policy Content Start -->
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
            <!-- Privacy Policy Content End -->

            <!-- Sidebar Start -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <div id="sidebar-area-wrap">

                    <div class="single-sidebar-wrap">
                        <h2 class="sidebar-title">Quick Links</h2>
                        <div class="sidebar-body">
                            <ul class="sidebar-list">
                                <li><a href="terms-of-use.php">Terms of Service</a></li>
                                <li><a href="returns-refunds.php">Returns, Refund & Cancellation Policy</a></li>
                                <li><a href="shipping-policy.php">Shipping Policy</a></li>
                                <li><a href="#">Disclaimer</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="single-sidebar-wrap">
                        <h2 class="sidebar-title">Support</h2>
                        <div class="sidebar-body">
                            <p>Need help or clarification? Reach out to our support team anytime.</p>
                            <a href="mailto:info@elleishla.in" class="btn-add-to-cart">Contact Us <i class="fa fa-envelope"></i></a>
                        </div>
                    </div>

                </div>
            </div>
            <!-- Sidebar End -->

        </div>
    </div>
</div>
<!--== Page Content Wrapper End ==-->

<?php include_once('footer.php'); ?>
