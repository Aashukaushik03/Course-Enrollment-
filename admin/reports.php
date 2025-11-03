<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdminLogin();

// Get course enrollment summary using the view
$stmt = $pdo->query("
    SELECT * FROM course_enrollment_summary 
    ORDER BY enrolled_students DESC, course_code
");
$course_summary = $stmt->fetchAll();

// Get overall statistics
$total_students = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_courses = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$total_enrollments = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
$avg_enrollments = $total_students > 0 ? round($total_enrollments / $total_students, 2) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Reports & Analytics</h1>
            <nav>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="courses.php" class="nav-link">Manage Courses</a>
                <a href="instructors.php" class="nav-link">Manage Instructors</a>
                <a href="students.php" class="nav-link">Manage Students</a>
                <a href="reports.php" class="nav-link active">Reports</a>
                <a href="../includes/logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <div class="content">
            <div class="admin-section">
                <h2>System Overview</h2>
                <div class="stats">
                    <div class="stat-card">
                        <h3>Total Students</h3>
                        <p class="stat-number"><?php echo $total_students; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Courses</h3>
                        <p class="stat-number"><?php echo $total_courses; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Total Enrollments</h3>
                        <p class="stat-number"><?php echo $total_enrollments; ?></p>
                    </div>
                    <div class="stat-card">
                        <h3>Avg Enrollments/Student</h3>
                        <p class="stat-number"><?php echo $avg_enrollments; ?></p>
                    </div>
                </div>
            </div>

            <div class="admin-section">
                <h2>Course Enrollment Summary</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Instructor</th>
                                <th>Department</th>
                                <th>Credits</th>
                                <th>Duration</th>
                                <th>Available Seats</th>
                                <th>Enrolled Students</th>
                                <th>Utilization</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($course_summary as $course): 
                                $total_capacity = $course['enrolled_students'] + $course['available_seats'];
                                $utilization = $total_capacity > 0 ? round(($course['enrolled_students'] / $total_capacity) * 100, 1) : 0;
                            ?>
                                <tr>
                                    <td><?php echo $course['course_code']; ?></td>
                                    <td><?php echo $course['title']; ?></td>
                                    <td><?php echo $course['instructor_name'] ?? 'Not assigned'; ?></td>
                                    <td><?php echo $course['department'] ?? 'N/A'; ?></td>
                                    <td><?php echo $course['credits']; ?></td>
                                    <td><?php echo $course['duration_weeks']; ?> weeks</td>
                                    <td><?php echo $course['available_seats']; ?></td>
                                    <td><?php echo $course['enrolled_students']; ?></td>
                                    <td>
                                        <div class="utilization-bar">
                                            <div class="utilization-fill" style="width: <?php echo $utilization; ?>%"></div>
                                            <span><?php echo $utilization; ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>