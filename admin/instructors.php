<?php
include '../includes/config.php';
include '../includes/auth.php';
requireAdminLogin();

$message = '';

// -------------------------
// Helper Functions
// -------------------------
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function displayMessage($type, $message) {
    if ($type === 'success') {
        return "<div class='alert alert-success'>{$message}</div>";
    } elseif ($type === 'error') {
        return "<div class='alert alert-danger'>{$message}</div>";
    }
    return '';
}

// -------------------------
// Handle Form Submissions
// -------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_instructor'])) {
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $department = sanitize($_POST['department']);

        try {
            $stmt = $pdo->prepare("INSERT INTO instructors (name, email, department) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $department]);
            $message = displayMessage('success', 'Instructor added successfully!');
        } catch(PDOException $e) {
            $message = displayMessage('error', 'Failed to add instructor: ' . $e->getMessage());
        }
    } elseif (isset($_POST['update_instructor'])) {
        $instructor_id = $_POST['instructor_id'];
        $name = sanitize($_POST['name']);
        $email = sanitize($_POST['email']);
        $department = sanitize($_POST['department']);

        try {
            $stmt = $pdo->prepare("UPDATE instructors SET name = ?, email = ?, department = ? WHERE instructor_id = ?");
            $stmt->execute([$name, $email, $department, $instructor_id]);
            $message = displayMessage('success', 'Instructor updated successfully!');
        } catch(PDOException $e) {
            $message = displayMessage('error', 'Failed to update instructor: ' . $e->getMessage());
        }
    } elseif (isset($_POST['delete_instructor'])) {
        $instructor_id = $_POST['instructor_id'];

        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM courses WHERE instructor_id = ?");
            $stmt->execute([$instructor_id]);
            $course_count = $stmt->fetchColumn();

            if ($course_count > 0) {
                $message = displayMessage('error', 'Cannot delete instructor. They are assigned to courses.');
            } else {
                $stmt = $pdo->prepare("DELETE FROM instructors WHERE instructor_id = ?");
                $stmt->execute([$instructor_id]);
                $message = displayMessage('success', 'Instructor deleted successfully!');
            }
        } catch(PDOException $e) {
            $message = displayMessage('error', 'Failed to delete instructor: ' . $e->getMessage());
        }
    }
}

// -------------------------
// Get All Instructors
// -------------------------
$instructors = $pdo->query("SELECT * FROM instructors ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Instructors</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Simple alert styling */
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .alert-success { background-color: #d4edda; color: #155724; }
        .alert-danger { background-color: #f8d7da; color: #721c24; }
        .inline-form { display: inline; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                 background-color: rgba(0,0,0,0.5); justify-content: center; align-items: center; }
        .modal-content { background-color: #fff; padding: 20px; border-radius: 8px; width: 400px; position: relative; }
        .close { position: absolute; top: 10px; right: 15px; font-size: 20px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1>Manage Instructors</h1>
        <nav>
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="courses.php" class="nav-link">Manage Courses</a>
            <a href="instructors.php" class="nav-link active">Manage Instructors</a>
            <a href="students.php" class="nav-link">Manage Students</a>
            <a href="reports.php" class="nav-link">Reports</a>
            <a href="../includes/logout.php" class="nav-link logout">Logout</a>
        </nav>
    </header>

    <div class="content">
        <?php echo $message; ?>

        <!-- Add Instructor -->
        <div class="admin-section">
            <h2>Add New Instructor</h2>
            <form method="POST" class="admin-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="department">Department:</label>
                        <input type="text" id="department" name="department" required>
                    </div>
                </div>
                <button type="submit" name="add_instructor" class="btn btn-primary">Add Instructor</button>
            </form>
        </div>

        <!-- Existing Instructors -->
        <div class="admin-section">
            <h2>Existing Instructors</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Department</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($instructors as $instructor): ?>
                            <tr>
                                <td><?php echo $instructor['name']; ?></td>
                                <td><?php echo $instructor['email']; ?></td>
                                <td><?php echo $instructor['department']; ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-info btn-sm" onclick="editInstructor(<?php echo $instructor['instructor_id']; ?>)">Edit</button>
                                        <form method="POST" class="inline-form">
                                            <input type="hidden" name="instructor_id" value="<?php echo $instructor['instructor_id']; ?>">
                                            <button type="submit" name="delete_instructor" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Are you sure you want to delete this instructor?')">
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

<!-- Edit Instructor Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Edit Instructor</h2>
        <form id="editForm" method="POST">
            <input type="hidden" id="edit_instructor_id" name="instructor_id">

            <div class="form-group">
                <label for="edit_name">Name:</label>
                <input type="text" id="edit_name" name="name" required>
            </div>

            <div class="form-group">
                <label for="edit_email">Email:</label>
                <input type="email" id="edit_email" name="email" required>
            </div>

            <div class="form-group">
                <label for="edit_department">Department:</label>
                <input type="text" id="edit_department" name="department" required>
            </div>

            <button type="submit" name="update_instructor" class="btn btn-primary">Update Instructor</button>
        </form>
    </div>
</div>

<script>
    const modal = document.getElementById('editModal');
    const closeBtn = document.querySelector('.close');

    const instructors = <?php echo json_encode(array_column($instructors, null, 'instructor_id')); ?>;

    function editInstructor(instructorId) {
        const instructor = instructors[instructorId];
        document.getElementById('edit_instructor_id').value = instructor.instructor_id;
        document.getElementById('edit_name').value = instructor.name;
        document.getElementById('edit_email').value = instructor.email;
        document.getElementById('edit_department').value = instructor.department;
        modal.style.display = 'flex';
    }

    closeBtn.onclick = () => modal.style.display = 'none';
    window.onclick = (event) => { if (event.target === modal) modal.style.display = 'none'; };
</script>
</body>
</html>
