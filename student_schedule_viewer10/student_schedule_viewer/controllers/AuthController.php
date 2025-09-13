<?php
require_once __DIR__ . "/BaseController.php";
require_once __DIR__ . "/../models/User.php";

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->userModel = new User($this->db);
    }

    // Show login page
    public function loginForm() {
        if ($this->isLoggedIn()) {
            // Redirect based on role
            if ($_SESSION['role'] === 'teacher') {
                $this->redirect("index.php?controller=teacher&action=dashboard");
            } elseif ($_SESSION['role'] === 'student') {
                $this->redirect("index.php?controller=student&action=viewTimetable");
            }
        }
        $this->view("auth/login");
    }

    // Handle login submission
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!$email || !$password) {
                $this->view("auth/login", ['error' => "Please enter both email and password."]);
                return;
            }

            $user = $this->userModel->getByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['full_name'] = $user['full_name'];

                // Redirect based on role
                if ($user['role'] === 'teacher') {
                    $this->redirect("index.php?controller=teacher&action=dashboard");
                } elseif ($user['role'] === 'student') {
                    $this->redirect("index.php?controller=student&action=viewTimetable");
                }
            } else {
                $this->view("auth/login", ['error' => "Invalid email or password."]);
            }
        } else {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }
    }

    // Show registration form
    public function registerForm() {
        if ($this->isLoggedIn()) {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }
        $this->view("auth/register");
    }

    // Handle registration submission
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $data = [
                'full_name'  => trim($_POST['full_name'] ?? ''),
                'email'      => trim($_POST['email'] ?? ''),
                'password'   => password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT),
                'role'       => $_POST['role'] ?? 'student',
                'phone'      => trim($_POST['phone'] ?? ''),
                'department' => trim($_POST['department'] ?? ''),
                'dob'        => $_POST['dob'] ?? null,
                'gender'     => $_POST['gender'] ?? null
            ];

            if ($this->userModel->getByEmail($data['email'])) {
                $this->view("auth/register", ['error' => "Email already exists!"]);
            } else {
                $this->userModel->register($data);
                $this->redirect("index.php?controller=auth&action=loginForm");
            }
        } else {
            $this->redirect("index.php?controller=auth&action=registerForm");
        }
    }

    // Logout user
    public function logout() {
        if ($this->isLoggedIn()) {
            session_unset();
            session_destroy();
        }
        $this->redirect("index.php?controller=auth&action=loginForm");
    }

    // Show change password form
    public function changePasswordForm() {
        if (!$this->isLoggedIn()) {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }
        $this->view("auth/change_password");
    }

    // Handle password change
    public function changePassword() {
        if (!$this->isLoggedIn()) {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }

        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $current = $_POST['current_password'] ?? '';
            $new     = $_POST['new_password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            $user = $this->userModel->getById($_SESSION['user_id']);

            if (!$user || !password_verify($current, $user['password'])) {
                $this->view("auth/change_password", ['error' => "Current password is incorrect."]);
                return;
            }

            if ($new !== $confirm) {
                $this->view("auth/change_password", ['error' => "New password and confirmation do not match."]);
                return;
            }

            if (strlen($new) < 6) {
                $this->view("auth/change_password", ['error' => "Password must be at least 6 characters long."]);
                return;
            }

            $hashed = password_hash($new, PASSWORD_BCRYPT);
            $this->userModel->updatePassword($_SESSION['user_id'], $hashed);

            $this->view("auth/change_password", ['success' => "Password changed successfully!"]);
        } else {
            $this->redirect("index.php?controller=auth&action=changePasswordForm");
        }
    }

    // Show user profile
    public function profile() {
        if (!$this->isLoggedIn()) {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }

        $user = $this->userModel->getById($_SESSION['user_id']);
        $this->view("auth/profile", ['user' => $user]);
    }

    // Handle profile update
    public function updateProfile() {
        if (!$this->isLoggedIn()) {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }

        if ($_SERVER['REQUEST_METHOD'] === "POST") {
            $data = [
                'full_name'  => trim($_POST['full_name'] ?? ''),
                'phone'      => trim($_POST['phone'] ?? ''),
                'department' => trim($_POST['department'] ?? ''),
                'dob'        => $_POST['dob'] ?? null,
                'gender'     => $_POST['gender'] ?? null
            ];

            $this->userModel->updateProfile($_SESSION['user_id'], $data);

            // Update session
            $_SESSION['full_name'] = $data['full_name'];

            $user = $this->userModel->getById($_SESSION['user_id']);
            $this->view("auth/profile", ['user' => $user, 'success' => "Profile updated successfully!"]);
        } else {
            $this->redirect("index.php?controller=auth&action=profile");
        }
    }
}
?>
