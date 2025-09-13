<?php
// Prevent duplicate class declaration
if (!class_exists('User')) {

class User {
    private $db;
    private $table = "users";

    public function __construct($db) {
        $this->db = $db;
    }

    // Original registration method (for existing auth system)
    public function register($data) {
        try {
            $sql = "INSERT INTO {$this->table}
                   (full_name, email, password, role, phone, department, dob, gender)
                   VALUES (:full_name, :email, :password, :role, :phone, :department, :dob, :gender)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($data);
        } catch (PDOException $e) {
            error_log("Database error in User::register: " . $e->getMessage());
            return false;
        }
    }

    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result ?: false;
            
        } catch (PDOException $e) {
            error_log("Database error in User::getById: " . $e->getMessage());
            return false;
        }
    }

    public function getByEmail($email) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $result ?: false;
            
        } catch (PDOException $e) {
            error_log("Database error in User::getByEmail: " . $e->getMessage());
            return false;
        }
    }

    // Enhanced create method (for admin/teacher use)
    public function create($data) {
        try {
            // Flexible insert based on available data
            $fields = ['full_name', 'email', 'password', 'role'];
            $values = [':full_name', ':email', ':password', ':role'];
            $params = [
                ':full_name' => $data['full_name'],
                ':email' => $data['email'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
                ':role' => $data['role']
            ];

            // Add optional fields if they exist
            if (isset($data['department'])) {
                $fields[] = 'department';
                $values[] = ':department';
                $params[':department'] = $data['department'];
            }

            if (isset($data['phone'])) {
                $fields[] = 'phone';
                $values[] = ':phone';
                $params[':phone'] = $data['phone'];
            }

            if (isset($data['dob'])) {
                $fields[] = 'dob';
                $values[] = ':dob';
                $params[':dob'] = $data['dob'];
            }

            if (isset($data['gender'])) {
                $fields[] = 'gender';
                $values[] = ':gender';
                $params[':gender'] = $data['gender'];
            }

            $sql = "INSERT INTO {$this->table} (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ")";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
            
        } catch (PDOException $e) {
            error_log("Database error in User::create: " . $e->getMessage());
            return false;
        }
    }

    public function update($id, $data) {
        try {
            $sql = "UPDATE {$this->table} SET full_name = :full_name, email = :email";
            $params = [
                ':id' => $id,
                ':full_name' => $data['full_name'],
                ':email' => $data['email']
            ];

            if (!empty($data['password'])) {
                $sql .= ", password = :password";
                $params[':password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            }

            if (isset($data['department'])) {
                $sql .= ", department = :department";
                $params[':department'] = $data['department'];
            }

            if (isset($data['phone'])) {
                $sql .= ", phone = :phone";
                $params[':phone'] = $data['phone'];
            }

            if (isset($data['dob'])) {
                $sql .= ", dob = :dob";
                $params[':dob'] = $data['dob'];
            }

            if (isset($data['gender'])) {
                $sql .= ", gender = :gender";
                $params[':gender'] = $data['gender'];
            }

            $sql .= " WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
            
        } catch (PDOException $e) {
            error_log("Database error in User::update: " . $e->getMessage());
            return false;
        }
    }

    // Original methods for backward compatibility
    public function updatePassword($id, $hashedPassword) {
        try {
            $stmt = $this->db->prepare("UPDATE {$this->table} SET password = :password WHERE id = :id");
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Database error in User::updatePassword: " . $e->getMessage());
            return false;
        }
    }

    public function updateProfile($id, $data) {
        try {
            $sql = "UPDATE {$this->table} 
                   SET full_name = :full_name, phone = :phone, department = :department, dob = :dob, gender = :gender 
                   WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':full_name' => $data['full_name'],
                ':phone' => $data['phone'],
                ':department' => $data['department'],
                ':dob' => $data['dob'],
                ':gender' => $data['gender'],
                ':id' => $id
            ]);
        } catch (PDOException $e) {
            error_log("Database error in User::updateProfile: " . $e->getMessage());
            return false;
        }
    }

    public function delete($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = :id");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Database error in User::delete: " . $e->getMessage());
            return false;
        }
    }

    public function getAllByRole($role) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE role = :role ORDER BY full_name");
            $stmt->bindParam(':role', $role);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database error in User::getAllByRole: " . $e->getMessage());
            return [];
        }
    }

    // Safe method - prevents undefined variable errors
    public function getByIdSafe($id) {
        $user = $this->getById($id);
        
        if (!$user) {
            return [
                'id' => 0,
                'full_name' => 'Unknown User',
                'email' => 'N/A',
                'role' => 'unknown',
                'department' => 'N/A',
                'phone' => 'N/A',
                'dob' => null,
                'gender' => 'N/A'
            ];
        }
        
        return $user;
    }

    // Helper methods for specific roles
    public function getAllStudents() {
        return $this->getAllByRole('student');
    }

    public function getAllTeachers() {
        return $this->getAllByRole('teacher');
    }

    // Validation helper
    public function emailExists($email, $excludeId = null) {
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE email = :email";
            $params = [':email' => $email];
            
            if ($excludeId) {
                $sql .= " AND id != :exclude_id";
                $params[':exclude_id'] = $excludeId;
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Database error in User::emailExists: " . $e->getMessage());
            return false;
        }
    }
}

} // End of class_exists check
?>