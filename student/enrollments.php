<?php
include '../includes/config.php';
include '../includes/auth.php';
requireStudentLogin();

$message = '';

// -------------------------
// Helper Function
// -------------------------
function displayMessage($type, $message) {
    if ($type === 'success') {
        return "<div class='alert alert-success'>{$message}</div>";
    } elseif ($type === 'error') {
        return "<div class='alert alert-danger'>{$message}</div>";
    }
    return '';
}

// -------------------------
// Handle Course Drop
// -------------------------
if (isset($_POST['drop_course'])) {
    $enrollment_id = $_POST['enrollment_id'];
    
    try {
        $stmt = $pdo->prepare("DELETE FROM enrollments WHERE enrollment_id = ? AND student_id = ?");
        $stmt->execute([$enrollment_id, $_SESSION['student_id']]);
        
        if ($stmt->rowCount() > 0) {
            $message = displayMessage('success', 'Course dropped successfully!');
        } else {
            $message = displayMessage('error', 'Failed to drop course.');
        }
    } catch(PDOException $e) {
        $message = displayMessage('error', 'Error dropping course: ' . $e->getMessage());
    }
}

// -------------------------
// Get Student Enrollments
// -------------------------
$stmt = $pdo->prepare("
    SELECT e.enrollment_id, e.enrollment_date, 
           c.course_code, c.title, c.credits, c.duration_weeks,
           i.name as instructor_name
    FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    LEFT JOIN instructors i ON c.instructor_id = i.instructor_id
    WHERE e.student_id = ?
    ORDER BY e.enrollment_date DESC
");
$stmt->execute([$_SESSION['student_id']]);
$enrollments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Enrollments</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .inline-form { display: inline; }
        .enrollments-table table { width: 100%; border-collapse: collapse; }
        .enrollments-table th, .enrollments-table td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-danger { background-color: #dc3545; color: #fff; }
        .btn-danger:hover { background-color: #c82333; }
        .empty-state { text-align: center; padding: 50px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>My Course Enrollments</h1>
            <nav>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="courses.php" class="nav-link">Available Courses</a>
                <a href="enrollments.php" class="nav-link active">My Enrollments</a>
                <a href="../includes/logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <div class="content">
            <?php echo $message; ?>

            <?php if (empty($enrollments)): ?>
                <div class="empty-state">
                    <h3>No Enrollments Yet</h3>
                    <p>You haven't enrolled in any courses yet. <a href="courses.php">Browse available courses</a> to get started.</p>
                </div>
            <?php else: ?>
                <div class="enrollments-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Course Title</th>
                                <th>Instructor</th>
                                <th>Credits</th>
                                <th>Duration</th>
                                <th>Enrollment Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?php echo $enrollment['course_code']; ?></td>
                                    <td><?php echo $enrollment['title']; ?></td>
                                    <td><?php echo $enrollment['instructor_name']; ?></td>
                                    <td><?php echo $enrollment['credits']; ?></td>
                                    <td><?php echo $enrollment['duration_weeks']; ?> weeks</td>
                                    <td><?php echo date('M j, Y', strtotime($enrollment['enrollment_date'])); ?></td>
                                    <td>
                                        <form method="POST" class="inline-form">
                                            <input type="hidden" name="enrollment_id" value="<?php echo $enrollment['enrollment_id']; ?>">
                                            <button type="submit" name="drop_course" class="btn btn-danger" 
                                                    onclick="return confirm('Are you sure you want to drop this course?')">
                                                Drop
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
