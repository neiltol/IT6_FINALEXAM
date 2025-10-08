<?php
class Course {
    private $conn;
    private $table_name = "courses";

    public $course_id;
    public $course_name;
    public $course_description;
    public $duration_weeks;
    public $fee;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create course
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                 SET course_name=:course_name, course_description=:course_description, 
                     duration_weeks=:duration_weeks, fee=:fee";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->course_name = htmlspecialchars(strip_tags($this->course_name));
        $this->course_description = htmlspecialchars(strip_tags($this->course_description));
        $this->duration_weeks = htmlspecialchars(strip_tags($this->duration_weeks));
        $this->fee = htmlspecialchars(strip_tags($this->fee));
        
        // Bind parameters
        $stmt->bindParam(":course_name", $this->course_name);
        $stmt->bindParam(":course_description", $this->course_description);
        $stmt->bindParam(":duration_weeks", $this->duration_weeks);
        $stmt->bindParam(":fee", $this->fee);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Read all courses
    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single course
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE course_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->course_id);
        $stmt->execute();
        
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->course_name = $row['course_name'];
            $this->course_description = $row['course_description'];
            $this->duration_weeks = $row['duration_weeks'];
            $this->fee = $row['fee'];
            return true;
        }
        return false;
    }

    // Update course
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                 SET course_name=:course_name, course_description=:course_description, 
                     duration_weeks=:duration_weeks, fee=:fee 
                 WHERE course_id=:course_id";
        
        $stmt = $this->conn->prepare($query);
        
        // Sanitize input
        $this->course_name = htmlspecialchars(strip_tags($this->course_name));
        $this->course_description = htmlspecialchars(strip_tags($this->course_description));
        $this->duration_weeks = htmlspecialchars(strip_tags($this->duration_weeks));
        $this->fee = htmlspecialchars(strip_tags($this->fee));
        $this->course_id = htmlspecialchars(strip_tags($this->course_id));
        
        // Bind parameters
        $stmt->bindParam(":course_name", $this->course_name);
        $stmt->bindParam(":course_description", $this->course_description);
        $stmt->bindParam(":duration_weeks", $this->duration_weeks);
        $stmt->bindParam(":fee", $this->fee);
        $stmt->bindParam(":course_id", $this->course_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Delete course
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE course_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->course_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>