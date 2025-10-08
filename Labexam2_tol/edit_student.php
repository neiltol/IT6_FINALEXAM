<?php
include_once 'config.php';
include_once 'student.php';
include_once 'course.php';

$database = new Database();
$db = $database->getConnection();

$student = new Student($db);
$course = new Course($db);

$student->student_id = $_GET['id'] ?? die('ERROR: Student ID not found.');
$student->readOne();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student - TechSkills Institute</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        button:hover { background: #219a52; }
        .btn-cancel { background: #95a5a6; }
        .btn-cancel:hover { background: #7f8c8d; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Student</h2>
        <form action="process.php" method="POST">
            <input type="hidden" name="action" value="edit_student">
            <input type="hidden" name="student_id" value="<?php echo $student->student_id; ?>">
            
            <div class="form-group">
                <label for="first_name">First Name *</label>
                <input type="text" id="first_name" name="first_name" value="<?php echo htmlspecialchars($student->first_name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="last_name">Last Name *</label>
                <input type="text" id="last_name" name="last_name" value="<?php echo htmlspecialchars($student->last_name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($student->email); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($student->phone); ?>">
            </div>
            
            <div class="form-group"> 
                <label for="enrollment_date">Enrollment Date *</label>
                <input type="date" id="enrollment_date" name="enrollment_date" value="<?php echo $student->enrollment_date; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="course_id">Course</label>
                <select id="course_id" name="course_id">
                    <option value="">Select Course</option>
                    <?php
                    $stmt = $course->read();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $selected = ($row['course_id'] == $student->course_id) ? 'selected' : '';
                        echo "<option value='{$row['course_id']}' $selected>{$row['course_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <button type="submit">Update Student</button>
            <button type="button" class="btn-cancel" onclick="window.location.href='index.php'">Cancel</button>
        </form>
    </div>
</body>
</html>