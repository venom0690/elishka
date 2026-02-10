<?php
include_once('config.php');

if (!$coni) {
    die("Connection failed: " . mysqli_connect_error());
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

function deleteBannerImages($banner_id, $coni) {
    $slides = mysqli_query($coni, "SELECT image_path FROM banner_slides WHERE banner_id=$banner_id");
    while ($s = mysqli_fetch_assoc($slides)) {
        $path = realpath(__DIR__ . '/../' . $s['image_path']);
        if ($path && file_exists($path)) {
            unlink($path);
        }
    }
}

if ($action == 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    deleteBannerImages($id, $coni);
    mysqli_query($coni, "DELETE FROM banners WHERE id=$id");
    header("Location: banners.php?msg=deleted");
    exit;
}

if ($action == 'retire' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    mysqli_query($coni, "UPDATE banners SET status='retired', updated_at=NOW() WHERE id=$id");
    header("Location: banners.php?msg=retired");
    exit;
}

if (isset($_POST['save'])) {
    $id           = intval($_POST['id']);
    $show_on_home = isset($_POST['show_on_home']) ? intval($_POST['show_on_home']) : 0;

    if ($id > 0) {
        $sql = "UPDATE banners SET show_on_home=$show_on_home, updated_at=NOW() WHERE id=$id";
        mysqli_query($coni, $sql);
        $banner_id = $id;
    } else {
        $sql = "INSERT INTO banners (show_on_home, status, created_at, updated_at)
                VALUES ($show_on_home, 'active', NOW(), NOW())";
        mysqli_query($coni, $sql);
        $banner_id = mysqli_insert_id($coni);
    }

    if (!empty($_POST['slides'])) {
        foreach ($_POST['slides'] as $slide_no => $data) {
            $title       = mysqli_real_escape_string($coni, $data['title']);
            $subtitle    = mysqli_real_escape_string($coni, $data['subtitle']);
            $description = mysqli_real_escape_string($coni, $data['description']);
            $cta_text    = mysqli_real_escape_string($coni, $data['cta_text']);

            $upload_dir = realpath(__DIR__ . '/../assets/img') . '/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $image_name = "home_4_slide_" . $slide_no . ".jpg";
            $image_path = $upload_dir . $image_name;

            if (isset($_FILES['images']['tmp_name'][$slide_no]) && $_FILES['images']['tmp_name'][$slide_no]) {
                move_uploaded_file($_FILES['images']['tmp_name'][$slide_no], $image_path);
            }

            $db_path = "assets/img/" . $image_name;

            $check = mysqli_query($coni, "SELECT id FROM banner_slides WHERE banner_id=$banner_id AND slide_no=$slide_no");
            if (mysqli_num_rows($check) > 0) {
                mysqli_query($coni, "
                    UPDATE banner_slides 
                    SET title='$title', subtitle='$subtitle', description='$description', cta_text='$cta_text', image_path='$db_path', updated_at=NOW()
                    WHERE banner_id=$banner_id AND slide_no=$slide_no
                ");
            } else {
                mysqli_query($coni, "
                    INSERT INTO banner_slides (banner_id, slide_no, title, subtitle, description, cta_text, image_path, created_at, updated_at)
                    VALUES ($banner_id, $slide_no, '$title', '$subtitle', '$description', '$cta_text', '$db_path', NOW(), NOW())
                ");
            }
        }
    }

    header("Location: banners.php?msg=saved");
    exit;
}
?>
