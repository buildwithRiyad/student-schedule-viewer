<?php
class Enrollment {
    private $db;
    private $table = 'enrollments';

    public function __construct($db) {
        $this->db = $db;
    }

    // Enroll a student in a course (prevents duplicates)
    public function enroll($course_id, $student_id) {
        $stmt = $this->db->prepare(
            "INSERT IGNORE INTO $this->table (course_id, student_id) 
             VALUES (:course_id, :student_id)"
        );
        $stmt->bindParam(':course_id', $course_id);
        $stmt->bindParam(':student_id', $student_id);
        return $stmt->execute();
    }

    // Alternative create method using array data
    public function create($data) {
        return $this->enroll($data['course_id'], $data['student_id']);
    }

    // Check if a student is enrolled in a course
    public function isEnrolled($course_id, $student_id) {
        $sql = "SELECT 1 FROM $this->table WHERE course_id = :course_id AND student_id = :student_id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':course_id', $course_id);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ? true : false;
    }

    // Delete enrollment (unenroll a student)
    public function delete($course_id, $student_id) {
        $sql = "DELETE FROM $this->table WHERE course_id = :course_id AND student_id = :student_id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':course_id', $course_id);
        $stmt->bindParam(':student_id', $student_id);
        return $stmt->execute();
    }

    // Get all students enrolled in a course
    public function getStudentsByCourse($course_id) {
        $stmt = $this->db->prepare(
            "SELECT u.id, u.full_name, u.email, u.phone, u.department, u.dob, u.gender
             FROM $this->table e
             JOIN users u ON e.student_id = u.id
             WHERE e.course_id = :course_id"
        );
        $stmt->bindParam(':course_id', $course_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get courses for a student (simplified timetable view)
    public function getCoursesByStudent($student_id) {
        $query = "
            SELECT 
                c.id, 
                c.name AS course_name, 
                c.color_code
            FROM $this->table e
            INNER JOIN courses c ON e.course_id = c.id
            WHERE e.student_id = :student_id
        ";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get courses with teacher info (dashboard view)
    public function getCoursesWithTeachers($student_id) {
        $query = "
            SELECT 
                c.id, 
                c.name AS course_name, 
                c.description,
                c.color_code,
                u.full_name AS teacher_name 
            FROM $this->table e
            INNER JOIN courses c ON e.course_id = c.id
            INNER JOIN users u ON c.teacher_id = u.id
            WHERE e.student_id = :student_id
        ";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
