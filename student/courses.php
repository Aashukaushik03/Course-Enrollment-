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
// Handle Course Enrollment
// -------------------------
if (isset($_POST['enroll_course'])) {
    $course_id = $_POST['course_id'];
    
    try {
        // Check if already enrolled
        $stmt = $pdo->prepare("SELECT * FROM enrollments WHERE student_id = ? AND course_id = ?");
        $stmt->execute([$_SESSION['student_id'], $course_id]);
        
        if ($stmt->fetch()) {
            $message = displayMessage('error', 'You are already enrolled in this course.');
        } else {
            // Check available seats
            $stmt = $pdo->prepare("SELECT available_seats FROM courses WHERE course_id = ?");
            $stmt->execute([$course_id]);
            $course = $stmt->fetch();
            
            if ($course && $course['available_seats'] > 0) {
                // Enroll student
                $stmt = $pdo->prepare("INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)");
                $stmt->execute([$_SESSION['student_id'], $course_id]);
                $message = displayMessage('success', 'Successfully enrolled in the course!');
            } else {
                $message = displayMessage('error', 'No available seats in this course.');
            }
        }
    } catch(PDOException $e) {
        $message = displayMessage('error', 'Enrollment failed: ' . $e->getMessage());
    }
}

// -------------------------
// Get Available Courses
// -------------------------
$stmt = $pdo->query("
    SELECT c.*, i.name as instructor_name, i.department 
    FROM courses c 
    LEFT JOIN instructors i ON c.instructor_id = i.instructor_id 
    ORDER BY c.course_code
");
$courses = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Courses</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        nav {
            margin-top: 10px;
        }
        .nav-link {
            color: white;
            text-decoration: none;
            margin: 0 10px;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active {
            text-decoration: underline;
        }
        .container {
            padding: 30px;
        }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }

        .courses-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
            gap: 20px; 
        }
        .course-card { 
            border: 1px solid #ccc; 
            padding: 20px; 
            border-radius: 10px; 
            background-color: #fff; 
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .course-card:hover {
            transform: scale(1.02);
        }
        .course-card h3 { margin-top: 0; color: #007bff; }
        .course-details p { margin: 5px 0; }
        .btn { 
            padding: 8px 12px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            display: inline-block; 
            text-align: center;
            font-size: 14px;
        }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-primary:hover { background-color: #0056b3; }
        .btn-secondary { background-color: #28a745; color: white; }
        .btn-secondary:hover { background-color: #218838; }

        /* Progress Bar Styles */
        .progress-container {
            margin-top: 15px;
            background-color: #e9ecef;
            border-radius: 20px;
            overflow: hidden;
            height: 12px;
            width: 100%;
        }
        .progress-bar {
            height: 12px;
            background-color: #28a745;
            transition: width 0.5s ease;
        }
        .progress-text {
            text-align: right;
            font-size: 13px;
            margin-top: 5px;
            color: #555;
        }
    </style>
</head>
<body>
    <header>
        <h1>Available Courses</h1>
        <nav>
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="courses.php" class="nav-link active">Available Courses</a>
            <a href="enrollments.php" class="nav-link">My Enrollments</a>
            <a href="../includes/logout.php" class="nav-link logout">Logout</a>
        </nav>
    </header>

    <div class="container">
        <?php echo $message; ?>

        <div class="courses-grid">
            <?php foreach ($courses as $course): ?>
                <?php 
                    // Simulated visual progress (random % for now)
                    $fakeProgress = rand(20, 90); 
                    $coursePage = strtolower($course['course_code']) . ".php";
                ?>
                <div class="course-card">
                    <h3><?php echo htmlspecialchars($course['title']); ?> (<?php echo htmlspecialchars($course['course_code']); ?>)</h3>
                    <p class="course-description"><?php echo htmlspecialchars($course['description']); ?></p>
                    
                    <div class="course-details">
                        <p><strong>Instructor:</strong> <?php echo htmlspecialchars($course['instructor_name']); ?></p>
                        <p><strong>Department:</strong> <?php echo htmlspecialchars($course['department']); ?></p>
                        <p><strong>Credits:</strong> <?php echo htmlspecialchars($course['credits']); ?></p>
                        <p><strong>Duration:</strong> <?php echo htmlspecialchars($course['duration_weeks']); ?> weeks</p>
                        <p><strong>Available Seats:</strong> <?php echo htmlspecialchars($course['available_seats']); ?></p>
                    </div>

                    <div class="progress-container">
                        <div class="progress-bar" style="width: <?php echo $fakeProgress; ?>%;"></div>
                    </div>
                    <div class="progress-text"><?php echo $fakeProgress; ?>% Completed</div>

                    <form method="POST" class="enroll-form" style="margin-top: 10px;">
                        <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                        <button type="submit" name="enroll_course" class="btn btn-primary">Enroll Now</button>
                    </form>

                    <?php 
                        if (file_exists($coursePage)) {
                            echo "<a href='$coursePage' class='btn btn-secondary' style='margin-top:10px;'>View Course</a>";
                        } else {
                            echo "<p style='margin-top:10px; color:#888;'>Learning page not available</p>";
                        }
                    ?>
                </div>
            <?php endforeach; ?>

            <?php if (empty($courses)): ?>
                <p>No courses available for enrollment at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
