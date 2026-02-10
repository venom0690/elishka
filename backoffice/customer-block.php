<?php
$page = "customers";
$fun = "block";
include_once('head_nav.php');
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-user-x me-2"></i>Inactive Customers Management</h4>

            <!-- Inactive Customers Table -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Total Orders</th>
                                <th>Last Purchase</th>
                                <th>Inactivity Period</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#C1050</td>
                                <td>Rohit Mehra</td>
                                <td>2</td>
                                <td>2025-06-10</td>
                                <td>3 Months</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="blockCustomer('C1050')">Block</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteCustomer('C1050')">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>#C1051</td>
                                <td>Sanya Kapoor</td>
                                <td>5</td>
                                <td>2025-03-01</td>
                                <td>6 Months</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="blockCustomer('C1051')">Block</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteCustomer('C1051')">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>#C1052</td>
                                <td>Aditya Singh</td>
                                <td>1</td>
                                <td>2024-12-15</td>
                                <td>>6 Months</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" onclick="blockCustomer('C1052')">Block</button>
                                    <button class="btn btn-sm btn-danger" onclick="deleteCustomer('C1052')">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <?php include_once('footer.php'); ?>
</div>

<script>
// Block customer function
function blockCustomer(customerId) {
    const reason = prompt("Please provide a reason to block customer " + customerId + ":");
    if(reason) {
        alert("Customer " + customerId + " has been blocked for reason: " + reason);
        // TODO: Make AJAX call to backend to mark customer as blocked
    }
}

// Delete customer function
function deleteCustomer(customerId) {
    const reason = prompt("Please provide a reason to delete customer " + customerId + ":");
    if(reason) {
        if(confirm("Are you sure you want to permanently delete customer " + customerId + "?")) {
            alert("Customer " + customerId + " has been deleted for reason: " + reason);
            // TODO: Make AJAX call to backend to delete customer from database
        }
    }
}
</script>
