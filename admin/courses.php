<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdminLogin();

$message = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_course'])) {
        // Add new course
        $course_code = sanitize($_POST['course_code']);
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $credits = $_POST['credits'];
        $duration_weeks = $_POST['duration_weeks'];
        $instructor_id = $_POST['instructor_id'];
        $available_seats = $_POST['available_seats'];

        try {
            $stmt = $pdo->prepare("INSERT INTO courses (course_code, title, description, credits, duration_weeks, instructor_id, available_seats) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$course_code, $title, $description, $credits, $duration_weeks, $instructor_id, $available_seats]);
            $message = displayMessage('success', 'Course added successfully!');
        } catch(PDOException $e) {
            $message = displayMessage('error', 'Failed to add course: ' . $e->getMessage());
        }
    } elseif (isset($_POST['update_course'])) {
        // Update course
        $course_id = $_POST['course_id'];
        $course_code = sanitize($_POST['course_code']);
        $title = sanitize($_POST['title']);
        $description = sanitize($_POST['description']);
        $credits = $_POST['credits'];
        $duration_weeks = $_POST['duration_weeks'];
        $instructor_id = $_POST['instructor_id'];
        $available_seats = $_POST['available_seats'];

        try {
            $stmt = $pdo->prepare("UPDATE courses SET course_code = ?, title = ?, description = ?, credits = ?, duration_weeks = ?, instructor_id = ?, available_seats = ? WHERE course_id = ?");
            $stmt->execute([$course_code, $title, $description, $credits, $duration_weeks, $instructor_id, $available_seats, $course_id]);
            $message = displayMessage('success', 'Course updated successfully!');
        } catch(PDOException $e) {
            $message = displayMessage('error', 'Failed to update course: ' . $e->getMessage());
        }
    } elseif (isset($_POST['delete_course'])) {
        // Delete course
        $course_id = $_POST['course_id'];

        try {
            $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = ?");
            $stmt->execute([$course_id]);
            $message = displayMessage('success', 'Course deleted successfully!');
        } catch(PDOException $e) {
            $message = displayMessage('error', 'Failed to delete course: ' . $e->getMessage());
        }
    }
}

// Get all courses with instructor information
$stmt = $pdo->query("
    SELECT c.*, i.name as instructor_name 
    FROM courses c 
    LEFT JOIN instructors i ON c.instructor_id = i.instructor_id 
    ORDER BY c.course_code
");
$courses = $stmt->fetchAll();

// Get instructors for dropdown
$instructors = $pdo->query("SELECT * FROM instructors ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Manage Courses</h1>
            <nav>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="courses.php" class="nav-link active">Manage Courses</a>
                <a href="instructors.php" class="nav-link">Manage Instructors</a>
                <a href="students.php" class="nav-link">Manage Students</a>
                <a href="reports.php" class="nav-link">Reports</a>
                <a href="../includes/logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <div class="content">
            <?php echo $message; ?>

            <div class="admin-section">
                <h2>Add New Course</h2>
                <form method="POST" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="course_code">Course Code:</label>
                            <input type="text" id="course_code" name="course_code" required>
                        </div>
                        <div class="form-group">
                            <label for="title">Course Title:</label>
                            <input type="text" id="title" name="title" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description:</label>
                        <textarea id="description" name="description" rows="3"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="credits">Credits:</label>
                            <select id="credits" name="credits" required>
                                <option value="1">1</option>
                                <option value="2">2</option>
                                <option value="3" selected>3</option>
                                <option value="4">4</option>
                                <option value="5">5</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="duration_weeks">Duration (weeks):</label>
                            <input type="number" id="duration_weeks" name="duration_weeks" min="1" value="14" required>
                        </div>
                        <div class="form-group">
                            <label for="available_seats">Available Seats:</label>
                            <input type="number" id="available_seats" name="available_seats" min="0" value="20" required>
                        </div>
                        <div class="form-group">
                            <label for="instructor_id">Instructor:</label>
                            <select id="instructor_id" name="instructor_id" required>
                                <option value="">Select Instructor</option>
                                <?php foreach ($instructors as $instructor): ?>
                                    <option value="<?php echo $instructor['instructor_id']; ?>">
                                        <?php echo $instructor['name']; ?> (<?php echo $instructor['department']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <button type="submit" name="add_course" class="btn btn-primary">Add Course</button>
                </form>
            </div>

            <div class="admin-section">
                <h2>Existing Courses</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Title</th>
                                <th>Instructor</th>
                                <th>Credits</th>
                                <th>Duration</th>
                                <th>Seats</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td><?php echo $course['course_code']; ?></td>
                                    <td><?php echo $course['title']; ?></td>
                                    <td><?php echo $course['instructor_name'] ?? 'Not assigned'; ?></td>
                                    <td><?php echo $course['credits']; ?></td>
                                    <td><?php echo $course['duration_weeks']; ?> weeks</td>
                                    <td><?php echo $course['available_seats']; ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-info btn-sm" onclick="editCourse(<?php echo $course['course_id']; ?>)">Edit</button>
                                            <form method="POST" class="inline-form">
                                                <input type="hidden" name="course_id" value="<?php echo $course['course_id']; ?>">
                                                <button type="submit" name="delete_course" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Are you sure you want to delete this course?')">
                                                    Delete
                                                </button>
                                            </form>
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

    <!-- Edit Course Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Edit Course</h2>
            <form id="editForm" method="POST">
                <input type="hidden" id="edit_course_id" name="course_id">
                
                <div class="form-group">
                    <label for="edit_course_code">Course Code:</label>
                    <input type="text" id="edit_course_code" name="course_code" required>
                </div>

                <div class="form-group">
                    <label for="edit_title">Course Title:</label>
                    <input type="text" id="edit_title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="edit_description">Description:</label>
                    <textarea id="edit_description" name="description" rows="3"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="edit_credits">Credits:</label>
                        <select id="edit_credits" name="credits" required>
                            <option value="1">1</option>
                            <option value="2">2</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="edit_duration_weeks">Duration (weeks):</label>
                        <input type="number" id="edit_duration_weeks" name="duration_weeks" min="1" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_available_seats">Available Seats:</label>
                        <input type="number" id="edit_available_seats" name="available_seats" min="0" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_instructor_id">Instructor:</label>
                        <select id="edit_instructor_id" name="instructor_id" required>
                            <option value="">Select Instructor</option>
                            <?php foreach ($instructors as $instructor): ?>
                                <option value="<?php echo $instructor['instructor_id']; ?>">
                                    <?php echo $instructor['name']; ?> (<?php echo $instructor['department']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <button type="submit" name="update_course" class="btn btn-primary">Update Course</button>
            </form>
        </div>
    </div>

    <script>
        // Modal functionality
        const modal = document.getElementById('editModal');
        const closeBtn = document.querySelector('.close');

        function editCourse(courseId) {
            // In a real application, you would fetch course data via AJAX
            // For this example, we'll use the existing PHP data
            const course = <?php echo json_encode(array_column($courses, null, 'course_id')); ?>[courseId];
            
            document.getElementById('edit_course_id').value = course.course_id;
            document.getElementById('edit_course_code').value = course.course_code;
            document.getElementById('edit_title').value = course.title;
            document.getElementById('edit_description').value = course.description || '';
            document.getElementById('edit_credits').value = course.credits;
            document.getElementById('edit_duration_weeks').value = course.duration_weeks;
            document.getElementById('edit_available_seats').value = course.available_seats;
            document.getElementById('edit_instructor_id').value = course.instructor_id || '';
            
            modal.style.display = 'block';
        }

        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>