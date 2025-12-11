<?php
require_once 'config.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $student_id = $_GET['id'];

    // Step 1: Find photo path to delete file
    $sql_select = "SELECT photo_path FROM students WHERE id = ?";
    $stmt_select = $conn->prepare($sql_select);
    $stmt_select->bind_param("i", $student_id);
    $stmt_select->execute();
    $result_select = $stmt_select->get_result();

    if ($result_select->num_rows > 0) {
        $row = $result_select->fetch_assoc();
        $photo_path = $row['photo_path'];
        if (!empty($photo_path) && file_exists($photo_path)) {
            unlink($photo_path); // Delete file from server
        }
    }
    $stmt_select->close();

    // Step 2: Delete record from database
    $sql_delete = "DELETE FROM students WHERE id = ?";
    $stmt_delete = $conn->prepare($sql_delete);
    $stmt_delete->bind_param("i", $student_id);

    if ($stmt_delete->execute()) {
        header("Location: dashboard.php?delete_status=success");
    } else {
        header("Location: dashboard.php?delete_status=error");
    }

    $stmt_delete->close();
} else {
    header("Location: dashboard.php");
}

$conn->close();
