<?php
require_once __DIR__ . "/../config/database.php";

class BaseController {
    protected $db;

    public function __construct() {
        // Start session only if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Connect to database with error handling
        try {
            $database = new Database();
            $this->db = $database->getConnection();
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    // Load view and pass data
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . "/../views/$view.php";
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View '$view' not found!");
        }
    }

    // Redirect to a URL
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }

    // Check if user is logged in
    protected function isLoggedIn(): bool {
        // Returns true if a valid user session exists
        return !empty($_SESSION['user_id']);
    }

    // Force login for protected pages
    protected function requireLogin() {
        if (!$this->isLoggedIn()) {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }
    }

    // Logout user
    protected function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        $this->redirect("index.php?controller=auth&action=loginForm");
    }
}
?>
