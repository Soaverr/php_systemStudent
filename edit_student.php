<?php
require_once 'config.php';

$student_data = null;
$message = '';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $student_id = $_GET['id'];
    $sql = "SELECT id, name, class, phone, major, photo_path, place_of_birth FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $student_data = $result->fetch_assoc();
    } else {
        $message = "❌ Record not found!";
    }
    $stmt->close();
} else if (isset($_POST['update_student'])) {

    $student_id = $_POST['student_id'];
    $name = $_POST['name'];
    $class = $_POST['class'];
    $phone = $_POST['phone'];
    $major = $_POST['major'];
    $place_of_birth = $_POST['place_of_birth'];
    $old_photo_path = $_POST['old_photo_path'];
    $new_photo_path = $old_photo_path;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $target_dir = "uploads/";
        $file_name = basename($_FILES["photo"]["name"]);
        $target_file = $target_dir . time() . "_" . $file_name;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
            $new_photo_path = $target_file;
            if (!empty($old_photo_path) && file_exists($old_photo_path)) {
                unlink($old_photo_path);
            }
        } else {
            $message = "❌ Error uploading new photo.";
        }
    }

    $sql_update = "UPDATE students SET name = ?, class = ?, phone = ?, major = ?, photo_path = ?, place_of_birth = ? WHERE id = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ssssssi", $name, $class, $phone, $major, $new_photo_path, $place_of_birth, $student_id);

    if ($stmt_update->execute()) {
        $message = "✅ Record updated successfully!";
        // Reload updated data
        $student_data = ['id' => $student_id, 'name' => $name, 'class' => $class, 'phone' => $phone, 'major' => $major, 'photo_path' => $new_photo_path, 'place_of_birth' => $place_of_birth];
    } else {
        $message = "❌ Error updating record: " . $conn->error;
    }
    $stmt_update->close();
} else if (!isset($_GET['id']) && !isset($_POST['update_student'])) {
    $message = "❌ No Student ID provided for editing.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student Record</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body class="bg-light">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg">
                    <div class="card-header bg-warning text-dark">
                        <h3 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Student Record</h3>
                    </div>
                    <div class="card-body">
                        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

                        <?php if ($message): ?>
                            <div class="alert <?php echo strpos($message, '✅') !== false ? 'alert-success' : 'alert-danger'; ?> mt-2">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($student_data): ?>
                            <form action="edit_student.php" method="POST" enctype="multipart/form-data">

                                <input type="hidden" name="student_id" value="<?php echo htmlspecialchars($student_data['id']); ?>">
                                <input type="hidden" name="old_photo_path" value="<?php echo htmlspecialchars($student_data['photo_path']); ?>">

                                <div class="text-center mb-4">
                                    <p class="fw-bold mb-1">Current Photo:</p>
                                    <?php if (!empty($student_data['photo_path']) && file_exists($student_data['photo_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($student_data['photo_path']); ?>" alt="Current Photo" class="img-thumbnail" style="max-width: 150px;">
                                    <?php else: ?>
                                        <span class="text-muted">No photo available</span>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="name" class="form-label fw-bold">Full Name:</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($student_data['name']); ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="class" class="form-label fw-bold">Class:</label>
                                        <input type="text" class="form-control" id="class" name="class" value="<?php echo htmlspecialchars($student_data['class']); ?>">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label fw-bold">Phone Number:</label>
                                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($student_data['phone']); ?>">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="major" class="form-label fw-bold">Major/Specialization:</label>
                                    <input type="text" class="form-control" id="major" name="major" value="<?php echo htmlspecialchars($student_data['major']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="place_of_birth" class="form-label fw-bold">Place of Birth:</label>
                                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth" value="<?php echo htmlspecialchars($student_data['place_of_birth']); ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="photo" class="form-label fw-bold">Change Photo (Leave blank to keep current):</label>
                                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                </div>

                                <button type="submit" name="update_student" class="btn btn-warning btn-lg w-100 mt-3"><i class="fas fa-sync-alt me-2"></i> Update Record</button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-danger text-center">Data not available. Check the provided ID.</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>