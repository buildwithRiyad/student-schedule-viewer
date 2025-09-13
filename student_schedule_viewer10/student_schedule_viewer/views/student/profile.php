<?php
class User {
    private $db;
    private $table = "users";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Return false if user not found, otherwise return the user data
            return $result ?: false;
            
        } catch (PDOException $e) {
            // Log the error and return false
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

    public function create($data) {
        try {
            $stmt = $this->db->prepare(
                "INSERT INTO {$this->table} (full_name, email, password, role, department) 
                 VALUES (:full_name, :email, :password, :role, :department)"
            );
            
            return $stmt->execute([
                ':full_name' => $data['full_name'],
                ':email' => $data['email'],
                ':password' => password_hash($data['password'], PASSWORD_DEFAULT),
                ':role' => $data['role'],
                ':department' => $data['department'] ?? null
            ]);
            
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

            $sql .= " WHERE id = :id";

            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
            
        } catch (PDOException $e) {
            error_log("Database error in User::update: " . $e->getMessage());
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

    // Safe method to get user with default values
    public function getByIdSafe($id) {
        $user = $this->getById($id);
        
        if (!$user) {
            return [
                'id' => 0,
                'full_name' => 'Unknown User',
                'email' => 'N/A',
                'role' => 'unknown',
                'department' => 'N/A'
            ];
        }
        
        return $user;
    }
}
?>