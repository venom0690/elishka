<?php
$page = "dashboard";
$fun = "dashboard";
include_once('head_nav.php');
?>

<div class="layout-page">

    <?php include_once('nav_search.php'); ?>

    <!-- Content wrapper -->
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <!-- Row 1: Store Performance Summary -->
            <div class="row mb-4">

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" style="cursor:pointer;" onclick="showStats('sales')">
                        <div class="card-body">
                            <i class="bx bx-line-chart display-4 text-primary"></i>
                            <h5 class="mt-2">Sales</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Total monthly sales (auto-calculated)</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" style="cursor:pointer;" onclick="showStats('orders')">
                        <div class="card-body">
                            <i class="bx bx-cart-alt display-4 text-success"></i>
                            <h5 class="mt-2">Orders</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Total confirmed customer orders</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" style="cursor:pointer;" onclick="showStats('revenue')">
                        <div class="card-body">
                            <i class="bx bx-wallet display-4 text-warning"></i>
                            <h5 class="mt-2">Revenue</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Gross revenue (post-returns)</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" style="cursor:pointer;" onclick="showStats('low_stock')">
                        <div class="card-body">
                            <i class="bx bx-bell display-4 text-danger"></i>
                            <h5 class="mt-2">Low-Stock Alerts</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Auto-triggered stock threshold alerts</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Row 2: Orders & Customers -->
            <div class="row mb-4">

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('new_orders')">
                        <div class="card-body">
                            <i class="bx bx-plus-circle display-4 text-primary"></i>
                            <h5 class="mt-2">New Orders Today</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Orders received since midnight</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('pending_orders')">
                        <div class="card-body">
                            <i class="bx bx-time display-4 text-warning"></i>
                            <h5 class="mt-2">Pending Orders</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Awaiting payment or fulfillment</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('customers')">
                        <div class="card-body">
                            <i class="bx bx-user display-4 text-info"></i>
                            <h5 class="mt-2">Customers</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Active registered users</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('feedback')">
                        <div class="card-body">
                            <i class="bx bx-comment-detail display-4 text-secondary"></i>
                            <h5 class="mt-2">Customer Feedback</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Feedback, reviews, or ratings</small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Row 3: Promotions & Operations -->
            <div class="row mb-4">
                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('discounts')">
                        <div class="card-body">
                            <i class="bx bx-tag display-4 text-success"></i>
                            <h5 class="mt-2">Discounts</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Active discount campaigns</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('banners')">
                        <div class="card-body">
                            <i class="bx bx-image display-4 text-warning"></i>
                            <h5 class="mt-2">Banners</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Currently visible marketing banners</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-12 mb-4">
                    <div class="card text-center" onclick="showStats('campaigns')">
                        <div class="card-body">
                            <i class="bx bx-chat display-4 text-danger"></i>
                            <h5 class="mt-2">Campaigns</h5>
                            <h3 class="text-muted">—</h3>
                            <small class="text-muted">Active digital campaigns</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>

<!-- Modal -->
<div class="modal fade" id="statsModal" tabindex="-1" aria-labelledby="statsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="statsModalLabel">Data Overview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="statsModalBody">
                <p class="text-center text-muted">Select a card to view detailed data metrics.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function showStats(cardKey) {
    const modalBody = document.getElementById('statsModalBody');
    modalBody.innerHTML = '<p class="text-center text-muted">Loading...</p>';
    const statsModal = new bootstrap.Modal(document.getElementById('statsModal'));
    statsModal.show();

    const statTemplates = {
        sales: `<h5>Sales Data Overview</h5><p>This section will display total sales, trends by month, and top-performing products once sales data is recorded.</p>`,
        orders: `<h5>Order Summary</h5><p>Will show order statuses, order value trends, and fulfillment timelines.</p>`,
        revenue: `<h5>Revenue Insights</h5><p>Will display gross vs net revenue, tax, and discounts once transactions are captured.</p>`,
        low_stock: `<h5>Inventory Alerts</h5><p>Will list products that fall below defined stock thresholds, based on live inventory data.</p>`,
        new_orders: `<h5>New Orders</h5><p>Will show today’s newly placed orders with order IDs and timestamps.</p>`,
        pending_orders: `<h5>Pending Orders</h5><p>Will display orders awaiting confirmation, payment, or dispatch.</p>`,
        customers: `<h5>Customer Data</h5><p>Will display active/inactive customer counts, new sign-ups, and purchase frequency.</p>`,
        feedback: `<h5>Customer Feedback</h5><p>Will summarize customer ratings, satisfaction indices, and comments once collected.</p>`,
        discounts: `<h5>Discount Campaigns</h5><p>Will show all active discount codes, durations, and engagement stats.</p>`,
        banners: `<h5>Promotional Banners</h5><p>Will show active banners with impressions and click-through metrics.</p>`,
        campaigns: `<h5>Marketing Campaigns</h5><p>Will list ongoing digital marketing initiatives with performance analytics.</p>`
    };

    const content = statTemplates[cardKey] || `<p>No data available yet.</p>`;
    setTimeout(() => modalBody.innerHTML = content, 300);
}
</script>
