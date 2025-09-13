<?php
class Schedule {
    private $db;
    private $table = "schedules";

    public function __construct($db){
        $this->db = $db;
    }

    // Get all schedules of a course, with optional filtering by day
    public function getByCourse($course_id, $selected_day = null) {
        $sql = "SELECT * FROM {$this->table} WHERE course_id = :course_id";

        // If day is selected, add a condition to filter by day
        if ($selected_day) {
            $sql .= " AND day = :day";
        }

        // Updated to include all 7 days for more flexible sorting
        $sql .= " ORDER BY FIELD(day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), start_time";

        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':course_id', $course_id);

        // If day is selected, bind the day parameter
        if ($selected_day) {
            $stmt->bindParam(':day', $selected_day);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get schedules for a list of courses, including course name and color.
     *
     * @param array $course_ids An array of course IDs.
     * @return array An array of schedule data or an empty array.
     */
    public function getWeeklySchedule($course_ids = []) {
        if (empty($course_ids)) {
            return [];
        }

        // Create placeholders for the IN clause
        $placeholders = str_repeat('?,', count($course_ids) - 1) . '?';
        
        $sql = "SELECT s.*, c.name AS course_name, c.color_code 
                FROM {$this->table} s 
                JOIN courses c ON s.course_id = c.id 
                WHERE s.course_id IN ($placeholders)
                ORDER BY FIELD(s.day, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'), s.start_time";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($course_ids);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get a single schedule by ID
    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id=:id LIMIT 1");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create a new schedule
    public function create(array $data){
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (course_id, day, start_time, end_time, room) 
             VALUES (:course_id, :day, :start_time, :end_time, :room)"
        );
        return $stmt->execute([ 
            ':course_id' => $data['course_id'],
            ':day' => $data['day'],
            ':start_time' => $data['start_time'],
            ':end_time' => $data['end_time'],
            ':room' => $data['room']
        ]);
    }

    // Update existing schedule
    public function update($id, array $data){
        $stmt = $this->db->prepare(
            "UPDATE {$this->table} 
             SET day=:day, start_time=:start_time, end_time=:end_time, room=:room 
             WHERE id=:id"
        );
        return $stmt->execute([
            ':day' => $data['day'],
            ':start_time' => $data['start_time'],
            ':end_time' => $data['end_time'],
            ':room' => $data['room'],
            ':id' => $id
        ]);
    }

    // Delete a schedule
    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>