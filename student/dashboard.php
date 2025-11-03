<?php
include '../includes/config.php';
include '../includes/auth.php';
requireStudentLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Dashboard</h1>
            <nav>
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
                <a href="courses.php" class="nav-link">Available Courses</a>
                <a href="enrollments.php" class="nav-link">My Enrollments</a>
                <a href="../includes/logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <div class="dashboard">
            <div class="welcome-section">
                <h2>Welcome, <?php echo $_SESSION['student_name']; ?>!</h2>
                <p>You can browse available courses and manage your enrollments from here.</p>
            </div>

            <div class="stats">
                <?php
                // Get student enrollment stats
                $stmt = $pdo->prepare("
                    SELECT COUNT(*) as total_enrollments 
                    FROM enrollments 
                    WHERE student_id = ?
                ");
                $stmt->execute([$_SESSION['student_id']]);
                $enrollment_count = $stmt->fetch()['total_enrollments'];
                ?>

                <div class="stat-card">
                    <h3>Current Enrollments</h3>
                    <p class="stat-number"><?php echo $enrollment_count; ?></p>
                </div>

                <div class="stat-card">
                    <h3>Available Courses</h3>
                    <p class="stat-number">
                        <?php
                        $stmt = $pdo->query("SELECT COUNT(*) as total_courses FROM courses WHERE available_seats > 0");
                        echo $stmt->fetch()['total_courses'];
                        ?>
                    </p>
                </div>
            </div>

            <div class="quick-actions">
                <h3>Quick Actions</h3>
                <div class="action-buttons">
                    <a href="courses.php" class="btn btn-primary">Browse Courses</a>
                    <a href="enrollments.php" class="btn btn-secondary">View My Enrollments</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>