<?php
$page = "customers";
$fun = "profile";
include_once('head_nav.php');
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-user me-2"></i>Customer Profile: John Doe</h4>

            <!-- Profile Header -->
            <div class="card mb-4">
                <div class="card-body d-flex align-items-center">
                    <img src="assets/img/avatars/1.png" alt="John Doe" class="rounded-circle me-3" width="80">
                    <div>
                        <h5 class="mb-1">John Doe</h5>
                        <p class="mb-0"><strong>Loyalty Tier:</strong> Gold</p>
                        <p class="mb-0"><strong>Total Spend:</strong> ₹38,400</p>
                        <p class="mb-0"><strong>Engagement Level:</strong> High</p>
                    </div>
                </div>
            </div>

            <!-- Behavior & Metrics -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Total Orders</h6>
                            <h4>12</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Avg. Order Value</h6>
                            <h4>₹3,200</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Last Purchase</h6>
                            <h4>2025-09-05</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <h6>Loyalty Segment</h6>
                            <h4>Frequent Buyer</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs for Insights -->
            <div class="card">
                <div class="card-body">
                    <ul class="nav nav-tabs" id="customerProfileTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">Orders</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="returns-tab" data-bs-toggle="tab" data-bs-target="#returns" type="button" role="tab">Returns / RMA</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="feedback-tab" data-bs-toggle="tab" data-bs-target="#feedback" type="button" role="tab">Feedback</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="recommendations-tab" data-bs-toggle="tab" data-bs-target="#recommendations" type="button" role="tab">Recommendations</button>
                        </li>
                    </ul>
                    <div class="tab-content mt-3" id="customerProfileTabContent">
                        <!-- Orders Tab -->
                        <div class="tab-pane fade show active" id="orders" role="tabpanel">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Date</th>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#1026</td>
                                        <td>2025-09-05</td>
                                        <td>Leather Tote Bag</td>
                                        <td>2</td>
                                        <td>₹6,400</td>
                                        <td>Delivered</td>
                                    </tr>
                                    <tr>
                                        <td>#1019</td>
                                        <td>2025-08-20</td>
                                        <td>Evening Clutch</td>
                                        <td>1</td>
                                        <td>₹3,200</td>
                                        <td>Delivered</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Returns Tab -->
                        <div class="tab-pane fade" id="returns" role="tabpanel">
                            <p>No pending returns.</p>
                        </div>

                        <!-- Feedback Tab -->
                        <div class="tab-pane fade" id="feedback" role="tabpanel">
                            <p>Customer gave a 5-star rating for last purchase. Suggested interest in new handbag collection.</p>
                        </div>

                        <!-- Recommendations Tab -->
                        <div class="tab-pane fade" id="recommendations" role="tabpanel">
                            <ul>
                                <li>Send exclusive offer for new arrivals.</li>
                                <li>Offer loyalty points for next purchase.</li>
                                <li>Engage via personalized email campaign.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>
