<?php
class Course {
    private $db;
    private $table = "courses";

    public function __construct($db){
        $this->db = $db;
    }

    public function getByTeacher($teacher_id){
        $stmt = $this->db->prepare("SELECT * FROM $this->table WHERE teacher_id=:teacher_id");
        $stmt->bindParam(':teacher_id', $teacher_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM $this->table WHERE id=:id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data){
        $stmt = $this->db->prepare("INSERT INTO $this->table (name, teacher_id, color_code, description) VALUES (:name, :teacher_id, :color_code, :description)");
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':teacher_id', $data['teacher_id']);
        $stmt->bindParam(':color_code', $data['color_code']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->execute();
    }

    public function update($id, $data){
        $stmt = $this->db->prepare("UPDATE $this->table SET name=:name, color_code=:color_code, description=:description WHERE id=:id");
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':color_code', $data['color_code']);
        $stmt->bindParam(':description', $data['description']);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM $this->table WHERE id=:id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }
}
?>
