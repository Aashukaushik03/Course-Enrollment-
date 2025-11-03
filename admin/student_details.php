<?php
// student_details.php
include '../includes/config.php';
include '../includes/auth.php';
requireAdminLogin();

// Check if student_id is provided
if (!isset($_GET['student_id']) || empty($_GET['student_id'])) {
    header("Location: students.php");
    exit();
}

$student_id = $_GET['student_id'];

// Get student details
$stmt = $pdo->prepare("
    SELECT * FROM students 
    WHERE student_id = ?
");
$stmt->execute([$student_id]);
$student = $stmt->fetch();

// Check if student exists
if (!$student) {
    header("Location: students.php");
    exit();
}

// Get student's enrolled courses
$stmt = $pdo->prepare("
    SELECT c.course_id, c.title, c.description, 
           e.enrollment_date, e.enrollment_id
    FROM enrollments e
    JOIN courses c ON e.course_id = c.course_id
    WHERE e.student_id = ?
    ORDER BY e.enrollment_date DESC
");
$stmt->execute([$student_id]);
$enrolled_courses = $stmt->fetchAll();

// Count total enrollments
$enrollment_count = count($enrolled_courses);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - <?php echo $student['name']; ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .student-info {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #007bff;
        }
        
        .student-info h3 {
            margin-top: 0;
            color: #333;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .info-item {
            padding: 10px;
            background: white;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        
        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 0.9em;
        }
        
        .info-value {
            color: #333;
            margin-top: 5px;
        }
        
        .courses-section {
            margin-top: 30px;
        }
        
        .course-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .course-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .course-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }
        
        .course-title {
            font-size: 1.2em;
            font-weight: bold;
            color: #007bff;
            margin: 0;
            flex: 1;
        }
        
        .enrollment-date {
            color: #666;
            font-size: 0.9em;
        }
        
        .course-description {
            color: #555;
            line-height: 1.5;
            margin-bottom: 10px;
        }
        
        .no-courses {
            text-align: center;
            padding: 40px;
            color: #666;
            background: #f9f9f9;
            border-radius: 8px;
        }
        
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: #007bff;
            text-decoration: none;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .action-buttons {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9em;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .btn-info {
            background-color: #17a2b8;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9em;
        }
        
        .btn-info:hover {
            background-color: #138496;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Student Details</h1>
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
            <a href="students.php" class="back-link">&larr; Back to Students</a>
            
            <div class="student-info">
                <h3>Student Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Student ID</div>
                        <div class="info-value"><?php echo $student['student_id']; ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['name']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($student['email']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Registration Date</div>
                        <div class="info-value"><?php echo date('M j, Y', strtotime($student['registration_date'])); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Total Enrollments</div>
                        <div class="info-value"><?php echo $enrollment_count; ?> course(s)</div>
                    </div>
                </div>
            </div>

            <div class="courses-section">
                <h3>Enrolled Courses (<?php echo $enrollment_count; ?>)</h3>
                
                <?php if ($enrollment_count > 0): ?>
                    <div class="courses-list">
                        <?php foreach ($enrolled_courses as $course): ?>
                            <div class="course-card">
                                <div class="course-header">
                                    <h4 class="course-title"><?php echo htmlspecialchars($course['title']); ?></h4>
                                    <div class="enrollment-date">
                                        Enrolled: <?php echo date('M j, Y', strtotime($course['enrollment_date'])); ?>
                                    </div>
                                </div>
                                
                                <?php if (!empty($course['description'])): ?>
                                    <div class="course-description">
                                        <?php echo htmlspecialchars($course['description']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="action-buttons">
                                    <a href="course_details.php?course_id=<?php echo $course['course_id']; ?>" class="btn-info">View Course</a>
                                    <a href="unenroll.php?enrollment_id=<?php echo $course['enrollment_id']; ?>&student_id=<?php echo $student_id; ?>" 
                                       class="btn-danger" 
                                       onclick="return confirm('Are you sure you want to unenroll this student from the course?')">
                                        Unenroll
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-courses">
                        <p>This student hasn't enrolled in any courses yet.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        // Confirm before unenrolling
        document.addEventListener('DOMContentLoaded', function() {
            const unenrollLinks = document.querySelectorAll('.btn-danger');
            unenrollLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to unenroll this student from the course?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>