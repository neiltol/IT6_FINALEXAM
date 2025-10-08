<?php
class Student {
    private $conn;
    private $table_name = "students";

    public $student_id;
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $enrollment_date;
    public $course_id;
    public $created_at;
    public $course_name;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create student
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET first_name=:first_name, last_name=:last_name, email=:email, 
                     phone=:phone, enrollment_date=:enrollment_date, course_id=:course_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->enrollment_date = htmlspecialchars(strip_tags($this->enrollment_date));
        $this->course_id = htmlspecialchars(strip_tags($this->course_id));
        
        // Bind parameters
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":enrollment_date", $this->enrollment_date);
        $stmt->bindParam(":course_id", $this->course_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read all students with course names
    public function read() {
        $query = "SELECT 
                    s.student_id, s.first_name, s.last_name, s.email, 
                    s.phone, s.enrollment_date, s.course_id, s.created_at,
                    c.course_name
                  FROM " . $this->table_name . " s
                  LEFT JOIN courses c ON s.course_id = c.course_id
                  ORDER BY s.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single student
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE student_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->student_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->first_name = $row['first_name'];
            $this->last_name = $row['last_name'];
            $this->email = $row['email'];
            $this->phone = $row['phone'];
            $this->enrollment_date = $row['enrollment_date'];
            $this->course_id = $row['course_id'];
            return true;
        }
        return false;
    }

    // Update student
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET first_name=:first_name, last_name=:last_name, email=:email, 
                     phone=:phone, enrollment_date=:enrollment_date, course_id=:course_id 
                 WHERE student_id=:student_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->first_name = htmlspecialchars(strip_tags($this->first_name));
        $this->last_name = htmlspecialchars(strip_tags($this->last_name));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->enrollment_date = htmlspecialchars(strip_tags($this->enrollment_date));
        $this->course_id = htmlspecialchars(strip_tags($this->course_id));
        $this->student_id = htmlspecialchars(strip_tags($this->student_id));
        
        // Bind parameters
        $stmt->bindParam(":first_name", $this->first_name);
        $stmt->bindParam(":last_name", $this->last_name);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":enrollment_date", $this->enrollment_date);
        $stmt->bindParam(":course_id", $this->course_id);
        $stmt->bindParam(":student_id", $this->student_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete student
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE student_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->student_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Check if email exists
    public function emailExists() {
        $query = "SELECT student_id FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }
}
?>