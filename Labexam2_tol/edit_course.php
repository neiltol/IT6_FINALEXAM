<?php
include_once 'config.php';
include_once 'course.php';

$database = new Database();
$db = $database->getConnection();

$course = new Course($db);

$course->course_id = $_GET['id'] ?? die('ERROR: Course ID not found.');
$course->readOne();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - TechSkills Institute</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; margin-right: 10px; }
        button:hover { background: #219a52; }
        .btn-cancel { background: #95a5a6; }
        .btn-cancel:hover { background: #7f8c8d; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Course</h2>
        <form action="process.php" method="POST">
            <input type="hidden" name="action" value="edit_course">
            <input type="hidden" name="course_id" value="<?php echo $course->course_id; ?>">
            
            <div class="form-group">
                <label for="course_name">Course Name </label>
                <input type="text" id="course_name" name="course_name" value="<?php echo htmlspecialchars($course->course_name); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="course_description">Course Description</label>
                <textarea id="course_description" name="course_description" rows="4"><?php echo htmlspecialchars($course->course_description); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="duration_weeks">Duration (Weeks) *</label>
                <input type="number" id="duration_weeks" name="duration_weeks" value="<?php echo $course->duration_weeks; ?>" required min="1">
            </div>
            
            <div class="form-group">
                <label for="fee">Fee ($) *</label>
                <input type="number" id="fee" name="fee" step="0.01" value="<?php echo $course->fee; ?>" required min="0">
            </div>
            
            <button type="submit">Update Course</button>
            <button type="button" class="btn-cancel" onclick="window.location.href='index.php'">Cancel</button>
        </form>
    </div>
</body>
</html>