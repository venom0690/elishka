<?php
// ===================================
// ajax_corporate.php (Fixed Version)
// ===================================
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();

include_once(__DIR__ . '/config.php');
if (session_id() === '') session_start();
header('Content-Type: application/json');

$response = array('status' => 'error', 'message' => 'Unknown error');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company = trim(isset($_POST['company']) ? $_POST['company'] : '');
    $contact = trim(isset($_POST['contact_name']) ? $_POST['contact_name'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $phone = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    $budget = trim(isset($_POST['budget']) ? $_POST['budget'] : '');
    $message = trim(isset($_POST['message']) ? $_POST['message'] : '');
    $csv_path = '';

    // === Basic Validation ===
    if ($company === '') {
        $response['message'] = 'Company name required';
        echo json_encode($response);
        exit;
    }
    if ($contact === '') {
        $response['message'] = 'Contact person required';
        echo json_encode($response);
        exit;
    }
    if ($email === '' && $phone === '') {
        $response['message'] = 'Provide email or phone';
        echo json_encode($response);
        exit;
    }
    if ($qty <= 0) {
        $response['message'] = 'Enter estimated quantity';
        echo json_encode($response);
        exit;
    }

    // === File Upload (optional) ===
    if (!empty($_FILES['product_csv']['name'])) {
        $f = $_FILES['product_csv'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));

            // Validate only if extension is NOT csv
            if ($ext !== 'csv') {
                $response['message'] = 'Only CSV files are accepted for bulk product lists.';
                echo json_encode($response);
                exit;
            }

            // Upload directory
            $uploadDir = __DIR__ . '/backoffice/uploads/corporate/';
            @mkdir($uploadDir, 0755, true);

            $safeName = uniqid('corp_') . '_' . mt_rand(1000, 9999) . '.csv';
            $dest = $uploadDir . $safeName;

            if (move_uploaded_file($f['tmp_name'], $dest)) {
                $csv_path = 'backoffice/uploads/corporate/' . $safeName;
            }
        }
        // Ignore if user didn't actually pick a file
    }

    // === Insert into Database ===
    $stmt = mysqli_prepare($coni, "INSERT INTO corporate_requests (company, contact_name, email, phone, quantity, budget, message, csv_path) VALUES (?,?,?,?,?,?,?,?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'ssssisss', $company, $contact, $email, $phone, $qty, $budget, $message, $csv_path);
        if (mysqli_stmt_execute($stmt)) {
            $response['status'] = 'success';
            $response['message'] = 'Thank you! Our Corporate Liaison Manager will reach you soon.';
        } else {
            $response['message'] = 'Database error: ' . mysqli_error($coni);
        }
        mysqli_stmt_close($stmt);
    } else {
        $response['message'] = 'Database prepare failed: ' . mysqli_error($coni);
    }
}

echo json_encode($response);
exit;
?>
