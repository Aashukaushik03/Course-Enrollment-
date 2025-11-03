<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdminLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Admin Dashboard</h1>
            <nav>
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="courses.php" class="nav-link">Manage Courses</a>
                <a href="instructors.php" class="nav-link">Manage Instructors</a>
                <a href="students.php" class="nav-link">Manage Students</a>
                <a href="reports.php" class="nav-link">Reports</a>
                <a href="../includes/logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <div class="dashboard">
            <div class="welcome-section">
                <h2>Welcome, <?php echo $_SESSION['admin_name']; ?>!</h2>
                <p>You can manage courses, instructors, students, and view reports from here.</p>
            </div>

            <div class="stats">
                <?php
                // Get system statistics
                $students_count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
                $instructors_count = $pdo->query("SELECT COUNT(*) FROM instructors")->fetchColumn();
                $courses_count = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
                $enrollments_count = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
                ?>

                <div class="stat-card">
                    <h3>Total Students</h3>
                    <p class="stat-number"><?php echo $students_count; ?></p>
                </div>

                <div class="stat-card">
                    <h3>Total Instructors</h3>
                    <p class="stat-number"><?php echo $instructors_count; ?></p>
                </div>

                <div class="stat-card">
                    <h3>Total Courses</h3>
                    <p class="stat-number"><?php echo $courses_count; ?></p>
                </div>

                <div class="stat-card">
                    <h3>Total Enrollments</h3>
                    <p class="stat-number"><?php echo $enrollments_count; ?></p>
                </div>
            </div>

            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="courses.php" class="btn btn-primary">Manage Courses</a>
                    <a href="instructors.php" class="btn btn-secondary">Manage Instructors</a>
                    <a href="students.php" class="btn btn-info">View Students</a>
                    <a href="reports.php" class="btn btn-admin">View Reports</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>