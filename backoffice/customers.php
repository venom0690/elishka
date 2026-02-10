<?php
$page = "customers";
$fun = "list";
include_once('head_nav.php');
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">

        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-user-circle me-2"></i>Customer Analytics & Insights Dashboard</h4>

            <div class="row g-4">

                <!-- Card: Total Customers -->
                <div class="col-md-4">
                    <div class="card h-100 cursor-pointer" data-bs-toggle="modal" data-bs-target="#totalCustomersModal">
                        <div class="card-body text-center">
                            <i class="bx bx-group fs-1 mb-2"></i>
                            <h5>Total Customers</h5>
                            <h3>1,500</h3>
                            <small class="text-success">Active & Engaged</small>
                        </div>
                    </div>
                </div>

                <!-- Card: Returning Customers -->
                <div class="col-md-4">
                    <div class="card h-100 cursor-pointer" data-bs-toggle="modal" data-bs-target="#returningCustomersModal">
                        <div class="card-body text-center">
                            <i class="bx bx-recycle fs-1 mb-2"></i>
                            <h5>Returning Customers</h5>
                            <h3>620</h3>
                            <small class="text-info">Repeated purchases</small>
                        </div>
                    </div>
                </div>

                <!-- Card: Churned Customers -->
                <div class="col-md-4">
                    <div class="card h-100 cursor-pointer" data-bs-toggle="modal" data-bs-target="#churnedCustomersModal">
                        <div class="card-body text-center">
                            <i class="bx bx-log-out fs-1 mb-2"></i>
                            <h5>Churned Customers</h5>
                            <h3>180</h3>
                            <small class="text-warning">Inactive for 6+ months</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Customer Behavior Table -->
            <div class="row mt-4">
                <div class="col-xl">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="m-0">Customer Behavior Overview</h5>
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Customer ID</th>
                                        <th>Name</th>
                                        <th>Total Orders</th>
                                        <th>Avg. Order Value</th>
                                        <th>Last Purchase</th>
                                        <th>Behavior Segment</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#C1001</td>
                                        <td>John Doe</td>
                                        <td>12</td>
                                        <td>₹3,200</td>
                                        <td>2025-09-05</td>
                                        <td>Frequent Buyer</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#customerDetailsModal1001">View Insights</a>
                                            <a href="#" class="btn btn-sm btn-info">Send Offer</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>#C1002</td>
                                        <td>Priya Sharma</td>
                                        <td>3</td>
                                        <td>₹1,500</td>
                                        <td>2025-07-20</td>
                                        <td>At Risk</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#customerDetailsModal1002">View Insights</a>
                                            <a href="#" class="btn btn-sm btn-warning">Re-engage</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>#C1003</td>
                                        <td>Alex Kim</td>
                                        <td>0</td>
                                        <td>₹0</td>
                                        <td>–</td>
                                        <td>New / Prospect</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#customerDetailsModal1003">View Insights</a>
                                            <a href="#" class="btn btn-sm btn-success">Send Welcome Offer</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modals for Analytics Stats -->

            <!-- Total Customers Modal -->
            <div class="modal fade" id="totalCustomersModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Total Customers Overview</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Total Customers:</strong> 1,500</p>
                            <p><strong>Active This Month:</strong> 1,100</p>
                            <p><strong>Top Region:</strong> Mumbai (450 customers)</p>
                            <p><strong>Preferred Category:</strong> Handbags</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Returning Customers Modal -->
            <div class="modal fade" id="returningCustomersModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Returning Customers Insights</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Returning Customers:</strong> 620</p>
                            <p><strong>Average Repeat Purchase Frequency:</strong> Every 45 days</p>
                            <p><strong>Top Products:</strong> Evening Clutch, Leather Tote Bag</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Churned Customers Modal -->
            <div class="modal fade" id="churnedCustomersModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Churned Customers Overview</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Churned Customers:</strong> 180</p>
                            <p><strong>Average Time Since Last Purchase:</strong> 6+ months</p>
                            <p><strong>Top Reasons for Churn:</strong> Price sensitivity, Infrequent Need, Competitor Purchase</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Individual Customer Detail Modals -->
            <div class="modal fade" id="customerDetailsModal1001" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Customer #C1001 Insights</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Name:</strong> John Doe</p>
                            <p><strong>Total Orders:</strong> 12</p>
                            <p><strong>Average Order Value:</strong> ₹3,200</p>
                            <p><strong>Last Purchase Date:</strong> 2025-09-05</p>
                            <p><strong>Preferred Categories:</strong> Handbags, Accessories</p>
                            <p><strong>Loyalty Segment:</strong> Frequent Buyer</p>
                            <p><strong>Recommended Action:</strong> Offer exclusive loyalty discounts or early access to new collections.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <?php include_once('footer.php'); ?>
</div>
