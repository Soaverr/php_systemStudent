<?php

// ត្រូវតែមាន config.php ដើម្បីបង្កើត $conn សម្រាប់ getTotalStudents
require_once 'config.php';

// Fetch required data
$total_students = getTotalStudents($conn);

// Close connection immediately after fetching data
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        /* ========================================================= */
        /* BASE & LAYOUT STYLES (Modern Approach) */
        /* ========================================================= */
        :root {
            --sidebar-width: 250px;
        }

        body {
            display: flex;
            background-color: #f0f2f5;
            /* Light modern background */
        }

        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            background-color: #2c3e50;
            /* Darker, modern navy blue */
            color: white;
            height: 100vh;
            position: fixed;
            box-shadow: 4px 0 8px rgba(0, 0, 0, 0.1);
            padding-top: 15px;
            z-index: 1000;
            /* Ensure sidebar is on top */
        }

        .sidebar .logo {
            padding: 15px;
            text-align: center;
            font-size: 1.6rem;
            font-weight: 700;
            /* Bolder logo */
            color: #ecf0f1;
            /* Light color for contrast */
            border-bottom: 1px solid #34495e;
            margin-bottom: 20px;
        }

        .sidebar .nav-link {
            padding: 15px 20px;
            /* More padding */
            color: #bdc3c7;
            /* Subtle text color */
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 5px solid transparent;
        }

        .sidebar .nav-link:hover {
            background-color: #34495e;
            /* Hover effect */
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: #1abc9c;
            /* Bright action color */
            color: white;
            font-weight: bold;
            border-left: 5px solid #2ecc71;
        }

        /* Main Content Area */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 30px;
            /* More overall padding */
            width: calc(100% - var(--sidebar-width));
        }

        /* Form Card Styling */
        .card {
            border: none;
            border-radius: 12px;
            /* Smoother edges */
        }

        /* Status Message Styling */
        .alert {
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div class="logo"><i class="fas fa-graduation-cap me-2"></i> Student Panel</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php?action=list">
                    <span class="me-2"><i class="fas fa-list-ul"></i> Student List</span>
                    <span class="badge bg-danger rounded-pill"><?php echo $total_students; ?></span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="index.php">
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
        <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
            <h1><i class="fas fa-user-plus text-success me-2"></i> Add New Student Record</h1>
            <a href="dashboard.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-1"></i> Back to Student List</a>
        </div>

        <?php
        if (isset($_GET['status']) && $_GET['status'] == 'error') {
            echo '<div class="alert alert-danger mt-2" role="alert">❌ **Failed!** An error occurred while saving the record. Please check the inputs and try again.</div>';
        }
        ?>

        <div class="card shadow p-5">
            <h4 class="card-title mb-4 text-primary">Student Information Form</h4>
            <form action="process.php" method="POST" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Full Name:</label>
                    <input type="text" class="form-control" id="name" name="name" required autofocus>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="class" class="form-label fw-bold">Class:</label>
                        <input type="text" class="form-control" id="class" name="class">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label fw-bold">Phone Number:</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="major" class="form-label fw-bold">Major / Department:</label>
                    <input type="text" class="form-control" id="major" name="major">
                </div>

                <div class="mb-3">
                    <label for="place_of_birth" class="form-label fw-bold">Place of Birth:</label>
                    <input type="text" class="form-control" id="place_of_birth" name="place_of_birth">
                </div>

                <div class="mb-4">
                    <label for="photo" class="form-label fw-bold">Student Photo (Required):</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*" required>
                </div>

                <button type="submit" name="submit" class="btn btn-success btn-lg w-100 mt-3 shadow-sm">
                    <i class="fas fa-save me-2"></i> Save New Student
                </button>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>