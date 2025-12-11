<?php
require_once 'config.php';

// Fetch all students
$sql = "SELECT id, name, class, phone, major, photo_path, place_of_birth, created_at FROM students ORDER BY id DESC";
$result = $conn->query($sql);
$total_students = getTotalStudents($conn);
?>

<h5 class="mb-0">Total Records: <span class="badge bg-info text-dark" id="total-students-count"><?php echo $total_students; ?></span></h5>
<div class="table-responsive mt-3">
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>Class</th>
                    <th>Major</th>
                    <th>Phone</th>
                    <th>P.O.B</th>
                    <th>Entry Time</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $row_num = 1;
                while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row_num++; ?></td>
                        <td>
                            <?php if (!empty($row["photo_path"]) && file_exists($row["photo_path"])): ?>
                                <img src="<?php echo htmlspecialchars($row["photo_path"]); ?>" alt="Student Photo" class="student-photo">
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row["name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["class"]); ?></td>
                        <td><?php echo htmlspecialchars($row["major"]); ?></td>
                        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($row["place_of_birth"]); ?></td>
                        <?php $dateTime = new DateTime($row["created_at"]); ?>
                        <td><?php echo $dateTime->format('H:i:s, d-M-Y'); ?></td>
                        <td>
                            <a href="edit_student.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-warning me-1"><i class="fas fa-edit"></i> Edit</a>
                            <a href="delete_student.php?id=<?php echo $row["id"]; ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure you want to delete this record?')">
                                <i class="fas fa-trash-alt"></i> Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">No student records found. Please add a new record.</div>
    <?php endif; ?>
</div>

<?php $conn->close(); ?>