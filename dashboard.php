<?php
require_once 'config.php';


$action = $_GET['action'] ?? 'list'; // Determine if we show 'list' or 'add' form
$current_page_url = basename($_SERVER['PHP_SELF']);

// Global data
$total_students = getTotalStudents($conn);

if ($action == 'list') {
    // Fetch all students for the list view
    $sql = "SELECT id, name, class, phone, major, photo_path, place_of_birth, created_at FROM students ORDER BY id DESC";
    $result = $conn->query($sql);
}

// Close connection as data fetching is complete
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
        }

        body {
            display: flex;
            background-color: #f8f9fa;
        }

        .sidebar {
            width: var(--sidebar-width);
            background-color: #212529;
            color: white;
            height: 100vh;
            position: fixed;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
            padding-top: 15px;
        }

        .sidebar .logo {
            padding: 15px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            border-bottom: 1px solid #495057;
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            padding: 15px;
            color: #adb5bd;
            transition: 0.3s;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid transparent;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #495057;
            color: white;
            border-left: 5px solid #0d6efd;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
            width: calc(100% - var(--sidebar-width));
        }

        .student-photo {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo">ADMIN PANEL</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?php echo ($action == 'list' || $action == 'edit') ? 'active' : ''; ?>" href="<?php echo $current_page_url; ?>?action=list">
                    <span class="me-2"><i class="fas fa-list-ul"></i> Student List</span>
                    <span class="badge bg-danger rounded-pill"><?php echo $total_students; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="index.php">
                    <span class="me-2"><i class="fas fa-plus-circle"></i> Add New Student</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="report.php">
                    <span class="me-2"><i class="fas fa-chart-bar"></i> Reports</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="me-2"><i class="fas fa-cog"></i> Settings</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">

        <?php
        // Display status messages (e.g., after update or delete)
        if (isset($_GET['status'])) {
            $status_class = ($_GET['status'] == 'success') ? 'alert-success' : 'alert-danger';
            $status_icon = ($_GET['status'] == 'success') ? '✅' : '❌';
            $message = ($_GET['status'] == 'success') ? 'Operation successful!' : 'An error occurred!';
            echo '<div class="alert ' . $status_class . ' mt-2">' . $status_icon . ' ' . $message . '</div>';
        }
        ?>

        <?php if ($action == 'list'): ?>
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                <h1><i class="fas fa-users text-primary me-2"></i> Student Management</h1>
                <a href="<?php echo $current_page_url; ?>?action=add" class="btn btn-primary"><i class="fas fa-plus"></i> Add Student</a>
            </div>

            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Total Records: <span class="badge bg-info text-dark"><?php echo $total_students; ?></span></h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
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
                                            <?php
                                            $dateTime = new DateTime($row["created_at"]);
                                            ?>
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
                </div>
            </div>



        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>