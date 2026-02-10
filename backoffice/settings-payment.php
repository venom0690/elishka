<?php
$page = "settings";
$fun = "payment";
include_once('head_nav.php');   // your admin header
include_once('config.php');

// Fetch the latest payment settings if exist
$query  = "SELECT * FROM payment_settings ORDER BY updated_at DESC LIMIT 1";
$result = mysqli_query($coni, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $settings = mysqli_fetch_assoc($result);
} else {
    $settings = [
        'payment_gateway' => '',
        'api_key' => '',
        'api_secret' => '',
        'mode' => 'Test',
        'status' => 'Disabled',
        'updated_at' => date('Y-m-d H:i:s')
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Payment Settings</title>
</head>
<body class="layout-wrapper layout-content-navbar">
    <div class="layout-page">
        <?php include_once('nav_search.php'); ?>

        <div class="content-wrapper">
            <div class="container-xxl flex-grow-1 container-p-y">

                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert <?php echo ($_GET['msg'] === 'success') ? 'alert-success' : 'alert-danger'; ?>" role="alert">
                        <?php echo ($_GET['msg'] === 'success') ? '✅ Payment settings saved successfully!' : '❌ Failed to save payment settings.'; ?>
                    </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-xl">
                        <div class="container mt-3">
                            <h2>Edit Payment Settings</h2>

                            <form method="post" action="save_settings-payment.php">
                                <div class="form-group mt-3">
                                    <label for="paymentGateway">Payment Gateway</label>
                                    <input type="text" class="form-control" name="payment_gateway" id="paymentGateway"
                                           value="<?php echo htmlspecialchars($settings['payment_gateway']); ?>" required>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="apiKey">API Key</label>
                                    <input type="text" class="form-control" name="api_key" id="apiKey"
                                           value="<?php echo htmlspecialchars($settings['api_key']); ?>" required>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="apiSecret">API Secret</label>
                                    <input type="text" class="form-control" name="api_secret" id="apiSecret"
                                           value="<?php echo htmlspecialchars($settings['api_secret']); ?>" required>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="mode">Mode</label>
                                    <select class="form-control" name="mode" id="mode" required>
                                        <option value="Live" <?php echo ($settings['mode'] === 'Live') ? 'selected' : ''; ?>>Live</option>
                                        <option value="Test" <?php echo ($settings['mode'] === 'Test') ? 'selected' : ''; ?>>Test</option>
                                    </select>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="status">Status</label>
                                    <select class="form-control" name="status" id="status" required>
                                        <option value="Enabled" <?php echo ($settings['status'] === 'Enabled') ? 'selected' : ''; ?>>Enabled</option>
                                        <option value="Disabled" <?php echo ($settings['status'] === 'Disabled') ? 'selected' : ''; ?>>Disabled</option>
                                    </select>
                                </div>

                                <div class="form-group mt-3">
                                    <label for="updatedAt">Updated On</label>
                                    <input type="text" class="form-control" name="updated_at" id="updatedAt"
                                           value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
                                </div>

                                <button type="submit" class="btn btn-primary mt-3">Save Settings</button>
                            </form>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</body>
</html>
