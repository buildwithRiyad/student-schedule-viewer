<?php
require_once "BaseController.php";
require_once "models/Course.php";
require_once "models/Schedule.php";
require_once "models/Enrollment.php";
require_once "models/User.php";
require_once "models/Material.php";

class TeacherController extends BaseController {
    private $courseModel;
    private $scheduleModel;
    private $enrollmentModel;
    private $userModel;
    private $materialModel;

    public function __construct() {
        parent::__construct();
        $this->courseModel = new Course($this->db);
        $this->scheduleModel = new Schedule($this->db);
        $this->enrollmentModel = new Enrollment($this->db);
        $this->userModel = new User($this->db);
        $this->materialModel = new Material($this->db);
    }

    // ---------- DASHBOARD ----------
    public function dashboard() {
        $this->checkTeacherLogin();
        $full_name = $_SESSION['full_name'];
        $this->view("teacher/dashboard", ['full_name' => $full_name]);
    }

    // ---------- COURSES ----------
    public function courses() {
        $this->checkTeacherLogin();
        $teacher_id = $_SESSION['user_id'];
        $courses = $this->courseModel->getByTeacher($teacher_id);

        foreach ($courses as &$course) {
            $course['schedules'] = $this->scheduleModel->getByCourse($course['id']);
            $course['materials'] = $this->materialModel->getByCourse($course['id']); // Add materials
        }

        $this->view("teacher/courses", ['courses' => $courses]);
    }

    public function addCourseForm() { $this->viewCourseForm('add_course'); }
    public function addCourse() { $this->handleCourseForm('create'); }
    public function editCourseForm() { $this->viewCourseForm('edit_course'); }
    public function editCourse() { $this->handleCourseForm('update'); }

    public function deleteCourse() {
        $this->checkTeacherLogin();
        $id = $_GET['id'] ?? 0;
        $course = $this->courseModel->getById($id);
        if ($course && $course['teacher_id'] == $_SESSION['user_id']) {
            $this->courseModel->delete($id);
        }
        $this->redirect("index.php?controller=teacher&action=courses");
    }

    private function viewCourseForm($view) {
        $this->checkTeacherLogin();
        $id = $_GET['id'] ?? null;
        $data = [];
        if ($id) $data['course'] = $this->courseModel->getById($id);
        $this->view("teacher/$view", $data);
    }

    private function handleCourseForm($type) {
        $this->checkTeacherLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'name' => trim($_POST['name']),
                'color_code' => $_POST['color_code'] ?? '#4e73df',
                'description' => trim($_POST['description'])
            ];
            if ($type === 'create') {
                $data['teacher_id'] = $_SESSION['user_id'];
                $this->courseModel->create($data);
            } else {
                $id = $_POST['id'];
                $this->courseModel->update($id, $data);
            }
            $this->redirect("index.php?controller=teacher&action=courses");
        }
    }

    // ---------- SCHEDULE ----------
    public function addScheduleForm() { $this->viewScheduleForm('add_schedule'); }
    public function addSchedule() { $this->handleScheduleForm('create'); }
    public function editScheduleForm() { $this->viewScheduleForm('edit_schedule'); }
    public function editSchedule() { $this->handleScheduleForm('update'); }

    public function deleteSchedule() {
        $this->checkTeacherLogin();
        $id = $_GET['id'] ?? 0;
        $schedule = $this->scheduleModel->getById($id);
        $course = $this->courseModel->getById($schedule['course_id'] ?? 0);
        if ($schedule && $course['teacher_id'] == $_SESSION['user_id']) {
            $this->scheduleModel->delete($id);
        }
        $this->redirect("index.php?controller=teacher&action=courses");
    }

    private function viewScheduleForm($view) {
        $this->checkTeacherLogin();
        $id = $_GET['id'] ?? null;
        $course_id = $_GET['course_id'] ?? null;
        $data = [];

        if ($view === 'edit_schedule') {
            $schedule = $this->scheduleModel->getById($id);
            $course = $this->courseModel->getById($schedule['course_id'] ?? 0);
            if (!$schedule || $course['teacher_id'] != $_SESSION['user_id']) $this->redirect("index.php?controller=teacher&action=courses");
            $data['schedule'] = $schedule;
            $data['course'] = $course;
            $data['action_url'] = "index.php?controller=teacher&action=editSchedule";
        } else {
            $course = $this->courseModel->getById($course_id);
            if (!$course || $course['teacher_id'] != $_SESSION['user_id']) $this->redirect("index.php?controller=teacher&action=courses");
            $data['course'] = $course;
            $data['action_url'] = "index.php?controller=teacher&action=addSchedule";
        }

        $this->view("teacher/$view", $data);
    }

    private function handleScheduleForm($type) {
        $this->checkTeacherLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'course_id' => $_POST['course_id'],
                'day' => $_POST['day'],
                'start_time' => $_POST['start_time'],
                'end_time' => $_POST['end_time'],
                'room' => $_POST['room']
            ];
            if ($type === 'create') {
                $this->scheduleModel->create($data);
            } else {
                $id = $_POST['id'];
                $this->scheduleModel->update($id, $data);
            }
            $this->redirect("index.php?controller=teacher&action=courses");
        }
    }

    // ---------- ENROLLMENT ----------
    public function enrollStudentForm() {
        $this->checkTeacherLogin();
        $course_id = $_GET['course_id'] ?? 0;
        $course = $this->courseModel->getById($course_id);
        if(!$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }
        $this->view("teacher/enroll_student", ['course'=>$course]);
    }

    public function enrollStudent() {
        $this->checkTeacherLogin();
        $course_id = $_POST['course_id'] ?? 0;
        $course = $this->courseModel->getById($course_id);
        if(!$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['student_email']);
            $student = $this->userModel->getByEmail($email);

            if(!$student || $student['role'] !== 'student') {
                $error = "No student found with this email!";
                $this->view("teacher/enroll_student", ['course'=>$course,'error'=>$error]);
                return;
            }

            if($this->enrollmentModel->isEnrolled($course_id, $student['id'])) {
                $error = "Student already enrolled!";
                $this->view("teacher/enroll_student", ['course'=>$course,'error'=>$error]);
                return;
            }

            $this->enrollmentModel->enroll($course_id, $student['id']);
            $success = "Student enrolled successfully!";
            $this->view("teacher/enroll_student", ['course'=>$course,'success'=>$success]);
        }
    }

    public function viewEnrolledStudents() {
        $this->checkTeacherLogin();
        $course_id = $_GET['course_id'] ?? 0;
        $course = $this->courseModel->getById($course_id);
        if(!$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }

        $students = $this->enrollmentModel->getStudentsByCourse($course_id);
        $this->view("teacher/enrolled_students", ['course'=>$course, 'students'=>$students]);
    }

    public function deleteEnrollment() {
        $this->checkTeacherLogin();
        $course_id = $_GET['course_id'] ?? 0;
        $student_id = $_GET['student_id'] ?? 0;

        $course = $this->courseModel->getById($course_id);
        if(!$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }

        $this->enrollmentModel->delete($course_id, $student_id);
        $this->redirect("index.php?controller=teacher&action=viewEnrolledStudents&course_id=" . $course_id);
    }

    // ---------- COURSE MATERIALS ----------
    public function viewCourseMaterials() {
        $this->checkTeacherLogin();
        $course_id = $_GET['course_id'] ?? 0;
        $course = $this->courseModel->getById($course_id);

        if (!$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }

        $materials = $this->materialModel->getByCourse($course_id);
        $this->view("teacher/course_materials", ['course'=>$course, 'materials'=>$materials]);
    }

    public function uploadMaterialForm() {
        $this->checkTeacherLogin();
        $course_id = $_GET['course_id'] ?? 0;
        $course = $this->courseModel->getById($course_id);

        if (!$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }

        $this->view("teacher/upload_material", ['course'=>$course]);
    }

    public function uploadMaterial() {
        $this->checkTeacherLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $course_id = $_POST['course_id'];
            $course = $this->courseModel->getById($course_id);

            if (!$course || $course['teacher_id'] != $_SESSION['user_id']) {
                $this->redirect("index.php?controller=teacher&action=courses");
            }

            if (isset($_FILES['material_file']) && $_FILES['material_file']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = 'uploads/course_materials/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }

                $file_info = pathinfo($_FILES['material_file']['name']);
                $file_name = $file_info['filename'];
                $file_extension = $file_info['extension'];
                $new_filename = $course_id . '_' . time() . '_' . $file_name . '.' . $file_extension;
                $file_path = $upload_dir . $new_filename;

                if (move_uploaded_file($_FILES['material_file']['tmp_name'], $file_path)) {
                    $material_data = [
                        'course_id' => $course_id,
                        'title' => trim($_POST['title']),
                        'description' => trim($_POST['description']),
                        'file_name' => $_FILES['material_file']['name'],
                        'file_path' => $file_path,
                        'file_type' => $_FILES['material_file']['type'],
                        'file_size' => $_FILES['material_file']['size'],
                        'uploaded_by' => $_SESSION['user_id']
                    ];

                    if ($this->materialModel->create($material_data)) {
                        $success = "Material uploaded successfully!";
                    } else {
                        $error = "Failed to save material information.";
                    }
                } else {
                    $error = "Failed to upload file.";
                }
            } else {
                $error = "Please select a file to upload.";
            }

            $this->view("teacher/upload_material", [
                'course' => $course,
                'success' => $success ?? null,
                'error' => $error ?? null
            ]);
        }
    }

    public function deleteMaterial() {
        $this->checkTeacherLogin();
        $material_id = $_GET['material_id'] ?? 0;
        $course_id = $_GET['course_id'] ?? 0;
        
        $material = $this->materialModel->getById($material_id);
        $course = $this->courseModel->getById($course_id);

        if (!$material || !$course || $course['teacher_id'] != $_SESSION['user_id']) {
            $this->redirect("index.php?controller=teacher&action=courses");
        }

        // Delete file from server
        if (file_exists($material['file_path'])) {
            unlink($material['file_path']);
        }

        // Delete from database
        $this->materialModel->delete($material_id);
        
        $this->redirect("index.php?controller=teacher&action=viewCourseMaterials&course_id=" . $course_id);
    }

    // ---------- HELPER ----------
    private function checkTeacherLogin() {
        if (!$this->isLoggedIn() || $_SESSION['role'] !== 'teacher') {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }
    }
}
?>