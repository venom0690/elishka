<?php
$page = "marketing";
$fun = "emails";
include_once('head_nav.php');
?>

<div class="layout-page">
    <?php include_once('nav_search.php'); ?>

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="fw-bold py-3 mb-4"><i class="bx bx-envelope me-2"></i>Admin: Email Campaigns</h4>

            <!-- Create New Campaign -->
            <div class="mb-4">
                <button class="btn btn-primary" onclick="createCampaign()">Create New Campaign</button>
            </div>

            <!-- Email Campaigns Table -->
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Campaign ID</th>
                                <th>Title</th>
                                <th>Target Audience</th>
                                <th>Schedule</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#E1001</td>
                                <td>Festive Sale Announcement</td>
                                <td>All Customers</td>
                                <td>2025-09-15 10:00 AM</td>
                                <td>Scheduled</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="modifyCampaign('E1001')">Modify</button>
                                    <button class="btn btn-sm btn-warning" onclick="withdrawCampaign('E1001')">Withdraw</button>
                                </td>
                            </tr>
                            <tr>
                                <td>#E1002</td>
                                <td>New Product Launch</td>
                                <td>Subscribers Only</td>
                                <td>2025-09-20 09:00 AM</td>
                                <td>Active</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="modifyCampaign('E1002')">Modify</button>
                                    <button class="btn btn-sm btn-warning" onclick="withdrawCampaign('E1002')">Withdraw</button>
                                </td>
                            </tr>
                            <tr>
                                <td>#E1003</td>
                                <td>Loyalty Reward Offer</td>
                                <td>High-Value Customers</td>
                                <td>2025-09-25 12:00 PM</td>
                                <td>Inactive</td>
                                <td>
                                    <button class="btn btn-sm btn-info" onclick="modifyCampaign('E1003')">Modify</button>
                                    <button class="btn btn-sm btn-warning" onclick="withdrawCampaign('E1003')">Withdraw</button>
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
// Create new email campaign
function createCampaign() {
    const title = prompt("Enter campaign title:");
    if(!title) return;
    const audience = prompt("Target Audience (All Customers / Subscribers / Segment: <name>):");
    if(!audience) return;
    const schedule = prompt("Schedule date & time (YYYY-MM-DD HH:MM):");
    if(!schedule) return;
    const subject = prompt("Email Subject:");
    const content = prompt("Email Content / HTML:");

    alert("Campaign Created!\nTitle: " + title + "\nAudience: " + audience + "\nSchedule: " + schedule + 
          "\nSubject: " + subject + "\nContent: " + content);
    // TODO: AJAX call to backend to save campaign
}

// Modify existing campaign
function modifyCampaign(campaignId) {
    const newTitle = prompt("Enter new title for " + campaignId + " (leave blank to retain current):");
    const newAudience = prompt("Enter new target audience (leave blank to retain current):");
    const newSchedule = prompt("Enter new schedule (leave blank to retain current):");
    const newSubject = prompt("Enter new subject (leave blank to retain current):");
    const newContent = prompt("Enter new content (leave blank to retain current):");

    alert("Campaign " + campaignId + " updated.\nTitle: " + (newTitle || "unchanged") + 
          "\nAudience: " + (newAudience || "unchanged") + 
          "\nSchedule: " + (newSchedule || "unchanged") +
          "\nSubject: " + (newSubject || "unchanged") +
          "\nContent: " + (newContent || "unchanged"));
    // TODO: AJAX call to backend to update campaign
}

// Withdraw campaign
function withdrawCampaign(campaignId) {
    const reason = prompt("Provide reason to withdraw campaign " + campaignId + ":");
    if(reason) {
        if(confirm("Are you sure you want to withdraw campaign " + campaignId + "?")) {
            alert("Campaign " + campaignId + " withdrawn. Reason: " + reason);
            // TODO: AJAX call to backend to mark campaign as inactive
        }
    }
}
</script>
