<?php
class Database {
    private $host = "localhost";
    private $db_name = "student_schedule_viewer";
    private $username = "root";
    private $password = "";
    private $conn;

    public function __construct() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );
            // Set error mode
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Database Connection Error: " . $e->getMessage());
        }
    }

    // This method returns the PDO connection
    public function getConnection() {
        return $this->conn;
    }
}
?>
