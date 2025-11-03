<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdminLogin();

// Get all students with their enrollment counts
$stmt = $pdo->query("
    SELECT s.*, COUNT(e.enrollment_id) as enrollment_count
    FROM students s
    LEFT JOIN enrollments e ON s.student_id = e.student_id
    GROUP BY s.student_id
    ORDER BY s.registration_date DESC
");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Manage Students</h1>
            <nav>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="courses.php" class="nav-link">Manage Courses</a>
                <a href="instructors.php" class="nav-link">Manage Instructors</a>
                <a href="students.php" class="nav-link active">Manage Students</a>
                <a href="reports.php" class="nav-link">Reports</a>
                <a href="../includes/logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <div class="content">
            <div class="admin-section">
                <h2>All Students</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Registration Date</th>
                                <th>Enrollments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo $student['student_id']; ?></td>
                                    <td><?php echo $student['name']; ?></td>
                                    <td><?php echo $student['email']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($student['registration_date'])); ?></td>
                                    <td><?php echo $student['enrollment_count']; ?></td>
                                    <td>
                                        <a href="student_details.php?student_id=<?php echo $student['student_id']; ?>" class="btn btn-info btn-sm">View Details</a>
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