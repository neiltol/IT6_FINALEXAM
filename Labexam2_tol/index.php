<?php
include_once 'config.php';
include_once 'course.php';
include_once 'student.php';

$database = new Database();
$db = $database->getConnection();

$course = new Course($db);
$student = new Student($db);

$action = $_GET['action'] ?? '';
$message = $_GET['message'] ?? '';
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSkills Institute - Student Management System</title>
    <style>
        .message, .error {
    transition: opacity 0.2s ease;
}
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .header { background: #2c3e50; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .nav { margin: 20px 0; }
        .nav button { padding: 10px 20px; margin-right: 10px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .nav button:hover { background: #2980b9; }
        .message { background: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        .form-container { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #219a52; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn-edit:hover { background: #d68910; }
        .btn-delete:hover { background: #c0392b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>TechSkills Institute</h1>
            <p>Student and Course Management System</p>
        </div>
        
        <?php if (isset($_GET['message']) && !empty($_GET['message'])): ?>
    <div class="message" id="autoMessage">
        <?php echo htmlspecialchars(urldecode($_GET['message'])); ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error']) && !empty($_GET['error'])): ?>
    <div class="error" id="autoError">
        <?php echo htmlspecialchars(urldecode($_GET['error'])); ?>
    </div>
<?php endif; ?>

        <div class="nav">
            <button onclick="showSection('students')">View Students</button>
            <button onclick="showSection('courses')">View Courses</button>
            <button onclick="showSection('addStudent')">Add Student</button>
            <button onclick="showSection('addCourse')">Add Course</button>
        </div>

        <!-- Students List -->
        <div id="students" class="section">
            <h2>Student List</h2>
            <?php
            $stmt = $student->read();
            if($stmt->rowCount() > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Enrollment Date</th><th>Course</th><th>Actions</th></tr>";
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>{$row['student_id']}</td>";
                    echo "<td>{$row['first_name']} {$row['last_name']}</td>";
                    echo "<td>{$row['email']}</td>";
                    echo "<td>{$row['phone']}</td>";
                    echo "<td>{$row['enrollment_date']}</td>";
                    echo "<td>{$row['course_name']}</td>";
                    echo "<td>";
                    echo "<button class='btn-edit' onclick=\"editStudent({$row['student_id']})\">Edit</button> ";
                    echo "<button class='btn-delete' onclick=\"deleteStudent({$row['student_id']})\">Delete</button>";
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No students found.</p>";
            }
            ?>
        </div>

        <!-- Courses List -->
        <div id="courses" class="section" style="display: none;">
            <h2>Course List</h2>
            <?php
            $stmt = $course->read();
            if($stmt->rowCount() > 0) {
                echo "<table>";
                echo "<tr><th>ID</th><th>Course Name</th><th>Description</th><th>Duration (Weeks)</th><th>Fee</th><th>Actions</th></tr>";
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>{$row['course_id']}</td>";
                    echo "<td>{$row['course_name']}</td>";
                    echo "<td>{$row['course_description']}</td>";
                    echo "<td>{$row['duration_weeks']}</td>";
                    echo "<td>₱" . number_format($row['fee'], 2) . "</td>";
                    echo "<td>";
                    echo "<button class='btn-edit' onclick=\"editCourse({$row['course_id']})\">Edit</button> ";
                    echo "<button class='btn-delete' onclick=\"deleteCourse({$row['course_id']})\">Delete</button>";
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No courses found.</p>";
            }
            ?>
        </div>

        <!-- Add Student Form -->
        <div id="addStudent" class="section" style="display: none;">
            <h2>Add New Student</h2>
            <div class="form-container">
                <form action="process.php" method="POST">
                    <input type="hidden" name="action" value="add_student">
                    <div class="form-group">
                        <label for="first_name">First Name *</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name *</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone</label>
                        <input type="text" id="phone" name="phone">
                    </div>
                    <div class="form-group">
                        <label for="enrollment_date">Enrollment Date *</label>
                        <input type="date" id="enrollment_date" name="enrollment_date" required>
                    </div>
                    <div class="form-group">
                        <label for="course_id">Course</label>
                        <select id="course_id" name="course_id">
                            <option value="">Select Course</option>
                            <?php
                            $stmt = $course->read();
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo "<option value='{$row['course_id']}'>{$row['course_name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <button type="submit">Add Student</button>
                </form>
            </div>
        </div>

        <!-- Add Course Form -->
        <div id="addCourse" class="section" style="display: none;">
            <h2>Add New Course</h2>
            <div class="form-container">
                <form action="process.php" method="POST">
                    <input type="hidden" name="action" value="add_course">
                    <div class="form-group">
                        <label for="course_name">Course Name *</label>
                        <input type="text" id="course_name" name="course_name" required>
                    </div>
                    <div class="form-group">
                        <label for="course_description">Course Description</label>
                        <textarea id="course_description" name="course_description" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="duration_weeks">Duration (Weeks) *</label>
                        <input type="number" id="duration_weeks" name="duration_weeks" required min="1">
                    </div>
                    <div class="form-group">
                        <label for="fee">Fee (₱) *</label>
                        <input type="number" id="fee" name="fee" step="0.01" required min="0">
                    </div>
                    <button type="submit">Add Course</button>
                </form>
            </div>
        </div>

        <!-- Edit Student Form (initially hidden) -->
        <div id="editStudent" class="section" style="display: none;">
            <h2>Edit Student</h2>
            <div class="form-container">
                <form action="process.php" method="POST" id="editStudentForm">
                    <input type="hidden" name="action" value="edit_student">
                    <input type="hidden" name="student_id" id="edit_student_id">
                    <!-- Form fields will be populated by JavaScript -->
                </form>
            </div>
        </div>

        <!-- Edit Course Form (initially hidden) -->
        <div id="editCourse" class="section" style="display: none;">
            <h2>Edit Course</h2>
            <div class="form-container">
                <form action="process.php" method="POST" id="editCourseForm">
                    <input type="hidden" name="action" value="edit_course">
                    <input type="hidden" name="course_id" id="edit_course_id">
                    <!-- Form fields will be populated by JavaScript -->
                </form>
            </div>
        </div>
    </div>

    <script>
// Auto-hide messages after 3 seconds
document.addEventListener('DOMContentLoaded', function() {
    const message = document.querySelector('.message');
    const error = document.querySelector('.error');
    
    if (message) {
        setTimeout(() => {
            message.style.transition = 'opacity 0.2s ease';
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 500);
        }, 3000);
    }
    
    if (error) {
        setTimeout(() => {
            error.style.transition = 'opacity 0.2s ease';
            error.style.opacity = '0';
            setTimeout(() => error.remove(), 500);
        }, 5000); // Errors stay longer (5 seconds)
    }
});

        function showSection(sectionName) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(section => {
                section.style.display = 'none';
            });
            
            // Show selected section
            document.getElementById(sectionName).style.display = 'block';
        }

        function editStudent(studentId) {
            // Redirect to edit page or show edit form
            window.location.href = `edit_student.php?id=${studentId}`;
        }

        function editCourse(courseId) {
            window.location.href = `edit_course.php?id=${courseId}`;
        }

        function deleteStudent(studentId) {
            if(confirm('Are you sure you want to delete this student?')) {
                window.location.href = `process.php?action=delete_student&id=${studentId}`;
            }
        }

        function deleteCourse(courseId) {
            if(confirm('Are you sure you want to delete this course?')) {
                window.location.href = `process.php?action=delete_course&id=${courseId}`;
            }
        }

        // Show students by default
        showSection('students');
    </script>
</body>
</html>