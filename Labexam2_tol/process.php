<?php
include_once 'config.php';
include_once 'course.php';
include_once 'student.php';

$database = new Database();
$db = $database->getConnection();

$course = new Course($db);
$student = new Student($db);

$action = $_POST['action'] ?? $_GET['action'] ?? '';

function redirect($message = '', $error = '') {
    $params = [];
    if ($message) $params[] = "message=" . urlencode($message);
    if ($error) $params[] = "error=" . urlencode($error);
    $query = $params ? '?' . implode('&', $params) : '';
    header("Location: index.php" . $query);
    exit();
}

try {
    switch($action) {
        case 'add_student':
            $student->first_name = $_POST['first_name'];
            $student->last_name = $_POST['last_name'];
            $student->email = $_POST['email'];
            $student->phone = $_POST['phone'];
            $student->enrollment_date = $_POST['enrollment_date'];
            $student->course_id = $_POST['course_id'] ?: null;

            // Validation
            if(empty($student->first_name) || empty($student->last_name) || empty($student->email) || empty($student->enrollment_date)) {
                redirect('', 'All required fields must be filled');
            }

            if(!filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
                redirect('', 'Invalid email format');
            }

            if($student->emailExists()) {
                redirect('', 'Email already exists');
            }

            if($student->create()) {
                redirect('Student added successfully');
            } else {
                redirect('', 'Failed to add student');
            }
            break;

        case 'edit_student':
            $student->student_id = $_POST['student_id'];
            $student->first_name = $_POST['first_name'];
            $student->last_name = $_POST['last_name'];
            $student->email = $_POST['email'];
            $student->phone = $_POST['phone'];
            $student->enrollment_date = $_POST['enrollment_date'];
            $student->course_id = $_POST['course_id'] ?: null;

            // Validation
            if(empty($student->first_name) || empty($student->last_name) || empty($student->email) || empty($student->enrollment_date)) {
                redirect('', 'All required fields must be filled');
            }

            if(!filter_var($student->email, FILTER_VALIDATE_EMAIL)) {
                redirect('', 'Invalid email format');
            }

            if($student->update()) {
                redirect('Student updated successfully');
            } else {
                redirect('', 'Failed to update student');
            }
            break;

        case 'delete_student':
            $student->student_id = $_GET['id'];
            if($student->delete()) {
                redirect('Student deleted successfully');
            } else {
                redirect('', 'Failed to delete student');
            }
            break;

        case 'add_course':
            $course->course_name = $_POST['course_name'];
            $course->course_description = $_POST['course_description'];
            $course->duration_weeks = $_POST['duration_weeks'];
            $course->fee = $_POST['fee'];

            // Validation
            if(empty($course->course_name) || empty($course->duration_weeks) || empty($course->fee)) {
                redirect('', 'All required fields must be filled');
            }

            if($course->create()) {
                redirect('Course added successfully');
            } else {
                redirect('', 'Failed to add course');
            }
            break;

        case 'edit_course':
            $course->course_id = $_POST['course_id'];
            $course->course_name = $_POST['course_name'];
            $course->course_description = $_POST['course_description'];
            $course->duration_weeks = $_POST['duration_weeks'];
            $course->fee = $_POST['fee'];

            // Validation
            if(empty($course->course_name) || empty($course->duration_weeks) || empty($course->fee)) {
                redirect('', 'All required fields must be filled');
            }

            if($course->update()) {
                redirect('Course updated successfully');
            } else {
                redirect('', 'Failed to update course');
            }
            break;

        case 'delete_course':
            $course->course_id = $_GET['id'];
            if($course->delete()) {
                redirect('Course deleted successfully');
            } else {
                redirect('', 'Failed to delete course');
            }
            break;

        default:
            redirect('', 'Invalid action');
    }
} catch(Exception $e) {
    redirect('', 'Error: ' . $e->getMessage());
}
?>