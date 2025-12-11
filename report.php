<?php
// report.php
require_once 'config.php';

// Get all necessary data
$total_students = getTotalStudents($conn);
$major_distribution = getMajorDistribution($conn); // Get the major report data

// We also need to count total unique majors for the info card
$total_majors = count($major_distribution);

// We also need to count total unique classes (optional, but good for info card)
$class_sql = "SELECT COUNT(DISTINCT class) AS total_classes FROM students WHERE class IS NOT NULL AND class != ''";
$class_result = $conn->query($class_sql);
$total_classes = $class_result ? $class_result->fetch_assoc()['total_classes'] : 0;


$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Student Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* CSS សម្រាប់ Sidebar - ដូចគ្នានឹង dashboard.php */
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
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo">ADMIN PANEL</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php">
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
                <a class="nav-link active" href="report.php">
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
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h1><i class="fas fa-chart-line text-success me-2"></i> Student Reports</h1>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users"></i> Total Students</h5>
                        <p class="card-text fs-2"><?php echo $total_students; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-graduation-cap"></i> Total Unique Majors</h5>
                        <p class="card-text fs-2"><?php echo $total_majors; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-list-ol"></i> Total Unique Classes</h5>
                        <p class="card-text fs-2"><?php echo $total_classes; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-light">
                <h5 class="mb-0">Detailed Student Distribution Report by Major</h5>
            </div>
            <div class="card-body">

                <h6 class="mt-4">Students by Major</h6>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-striped">
                        <thead class="table-secondary">
                            <tr>
                                <th>#</th>
                                <th>Major Name</th>
                                <th>Student Count</th>
                                <th>Percentage (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($major_distribution)): ?>
                                <?php $row_num = 1; ?>
                                <?php foreach ($major_distribution as $row):
                                    $percentage = ($row['major_count'] > 0 && $total_students > 0) ?
                                        round(($row['major_count'] / $total_students) * 100, 2) : 0;
                                ?>
                                    <tr>
                                        <td><?php echo $row_num++; ?></td>
                                        <td><?php echo htmlspecialchars($row['major']); ?></td>
                                        <td><span class="badge bg-primary"><?php echo $row['major_count']; ?></span></td>
                                        <td>
                                            <?php echo $percentage; ?>%
                                            <div class="progress" style="height: 5px;">
                                                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $percentage; ?>%" aria-valuenow="<?php echo $percentage; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">No student records with a specified Major found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>