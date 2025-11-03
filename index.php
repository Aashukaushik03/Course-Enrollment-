<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Course Enrollment System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Online Course Enrollment System</h1>
            <p>Welcome to our course management platform</p>
        </header>

        <div class="main-content">
            <div class="welcome-section">
                <h2>Get Started</h2>
                <div class="action-buttons">
                    <a href="student/register.php" class="btn btn-primary">Student Registration</a>
                    <a href="student/login.php" class="btn btn-secondary">Student Login</a>
                    <a href="admin/login.php" class="btn btn-admin">Admin Login</a>
                </div>
            </div>

            <div class="features">
                <div class="feature-card">
                    <h3>For Students</h3>
                    <ul>
                        <li>Browse available courses</li>
                        <li>Enroll in courses</li>
                        <li>Track your enrollments</li>
                        <li>Drop courses if needed</li>
                    </ul>
                </div>
                <div class="feature-card">
                    <h3>For Administrators</h3>
                    <ul>
                        <li>Manage courses and instructors</li>
                        <li>View student enrollments</li>
                        <li>Generate reports</li>
                        <li>Monitor system activity</li>
                    </ul>
                </div>
            </div>
        </div>

        <footer>
            <p>&copy; <?php echo date('Y'); ?> Online Course Enrollment System</p>
        </footer>
    </div>
</body>
</html>