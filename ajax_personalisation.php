<?php
// ===============================
// ajax_personalisation.php
// ===============================
error_reporting(E_ALL);
ini_set('display_errors', 1);
@ob_start();

include_once(__DIR__ . '/config.php');

if (session_id() === '') session_start();

header('Content-Type: application/json');

$response = array('status' => 'error', 'message' => 'Unknown error occurred.');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim(isset($_POST['name']) ? $_POST['name'] : '');
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $phone = trim(isset($_POST['phone']) ? $_POST['phone'] : '');
    $service = trim(isset($_POST['service']) ? $_POST['service'] : '');
    $product_ref = trim(isset($_POST['product_ref']) ? $_POST['product_ref'] : '');
    $details = trim(isset($_POST['details']) ? $_POST['details'] : '');
    $file_path = '';

    // Validation
    if ($name === '') {
        $response['message'] = 'Name is required.';
        echo json_encode($response);
        exit;
    }
    if ($email === '' && $phone === '') {
        $response['message'] = 'Provide at least an email or phone.';
        echo json_encode($response);
        exit;
    }
    if ($service === '') {
        $response['message'] = 'Please select a personalization service.';
        echo json_encode($response);
        exit;
    }

    // File Upload
    if (!empty($_FILES['design_file']['name'])) {
        $f = $_FILES['design_file'];
        if ($f['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
            $allowed = array('jpg','jpeg','png','pdf','svg');
            if (!in_array($ext, $allowed)) {
                $response['message'] = 'Allowed file types: JPG, PNG, PDF, SVG.';
                echo json_encode($response);
                exit;
            } else {
                $uploadDir = __DIR__ . '/backoffice/uploads/personalisation/';
                @mkdir($uploadDir, 0755, true);
                $safeName = uniqid('pers_') . '_' . mt_rand(1000,9999) . '.' . $ext;
                $dest = $uploadDir . $safeName;
                if (move_uploaded_file($f['tmp_name'], $dest))
                    $file_path = 'backoffice/uploads/personalisation/' . $safeName;
            }
        }
    }

    // Insert into DB
    $stmt = mysqli_prepare($coni, "INSERT INTO personalisation_requests (name, email, phone, service, product_ref, details, file_path) VALUES (?, ?, ?, ?, ?, ?, ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sssssss', $name, $email, $phone, $service, $product_ref, $details, $file_path);
        if (mysqli_stmt_execute($stmt)) {
            $response['status'] = 'success';
            $response['message'] = 'Thank you! Our Design Manager will get back to you soon.';
        } else {
            $response['message'] = 'Database insert failed: ' . mysqli_error($coni);
        }
        mysqli_stmt_close($stmt);
    } else {
        $response['message'] = 'DB statement error: ' . mysqli_error($coni);
    }
}

echo json_encode($response);
exit;
?>
