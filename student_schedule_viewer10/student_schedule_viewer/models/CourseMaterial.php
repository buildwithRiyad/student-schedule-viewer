<?php
class CourseMaterial {
    private $db;
    private $table = "course_materials";

    public function __construct($db) {
        $this->db = $db;
    }

    public function create(array $data) {
        $stmt = $this->db->prepare(
            "INSERT INTO {$this->table} (course_id, title, description, file_name, file_path, file_type, file_size, uploaded_by) 
             VALUES (:course_id, :title, :description, :file_name, :file_path, :file_type, :file_size, :uploaded_by)"
        );
        return $stmt->execute([
            ':course_id' => $data['course_id'],
            ':title' => $data['title'],
            ':description' => $data['description'] ?? '',
            ':file_name' => $data['file_name'],
            ':file_path' => $data['file_path'],
            ':file_type' => $data['file_type'],
            ':file_size' => $data['file_size'],
            ':uploaded_by' => $data['uploaded_by']
        ]);
    }

    public function getByCourse($course_id) {
        $stmt = $this->db->prepare("SELECT cm.*, u.full_name as uploaded_by_name 
                                   FROM {$this->table} cm 
                                   JOIN users u ON cm.uploaded_by = u.id 
                                   WHERE cm.course_id = :course_id 
                                   ORDER BY cm.uploaded_at DESC");
        $stmt->bindParam(':course_id', $course_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>