<?php
// process.php
require_once 'config.php';

// Define the redirect location for errors and success
$redirect_add_error = "Location: index.php?status=error"; // Redirect to index.php on error
$redirect_dashboard_success = "Location: dashboard.php?action=list&status=success";
$redirect_dashboard_list = "Location: dashboard.php?action=list";

if (isset($_POST['submit'])) {

    // 1. Sanitize and validate inputs
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $major = trim($_POST['major'] ?? '');
    $place_of_birth = trim($_POST['place_of_birth'] ?? '');
    $target_dir = "uploads/"; // Make sure this directory exists!
    $photo_path = "";

    // Basic validation
    if (empty($name)) {
        header($redirect_add_error);
        $conn->close();
        exit();
    }

    // 2. Handle Photo Upload
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
        // Create a unique file name: time_uniqueid.ext
        $new_file_name = time() . "_" . uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_file_name;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $photo_path = $target_file;
        } else {
            // Upload failure
            header($redirect_add_error);
            $conn->close();
            exit();
        }
    }

    // 3. Insert data into database using prepared statements for security
    $sql = "INSERT INTO students (name, class, phone, major, photo_path, place_of_birth) 
             VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        // Handle prepare error
        header($redirect_add_error);
        $conn->close();
        exit();
    }

    $stmt->bind_param("ssssss", $name, $class, $phone, $major, $photo_path, $place_of_birth);

    if ($stmt->execute()) {
        // Insertion successful, redirect to dashboard list view
        header($redirect_dashboard_success);
    } else {
        // Database error
        header($redirect_add_error);
    }

    $stmt->close();
    $conn->close();
    exit();
} else {
    // If accessed directly without form submission, redirect to student list
    header($redirect_dashboard_list);
    $conn->close();
    exit();
}
