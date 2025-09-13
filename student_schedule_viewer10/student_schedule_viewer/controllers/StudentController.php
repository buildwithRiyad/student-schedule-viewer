<?php
require_once __DIR__ . "/../models/Enrollment.php";
require_once __DIR__ . "/../models/Schedule.php";
require_once __DIR__ . "/../models/Course.php";
require_once __DIR__ . "/../models/Material.php";
require_once __DIR__ . "/../models/User.php";

class StudentController extends BaseController {

    private $enrollmentModel;
    private $scheduleModel;
    private $courseModel;
    private $materialModel;
    private $userModel;

    public function __construct() {
        parent::__construct();
        $this->enrollmentModel = new Enrollment($this->db);
        $this->scheduleModel = new Schedule($this->db);
        $this->courseModel = new Course($this->db);
        $this->materialModel = new Material($this->db);
        $this->userModel = new User($this->db);
    }

    // Dashboard method for student - shows today's timetable and links to other actions
    public function dashboard() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];
        $full_name = $_SESSION['full_name'] ?? "Student";

        // Get enrolled courses with teacher info
        $enrolled_courses = $this->enrollmentModel->getCoursesWithTeachers($student_id);

        $view_type = $_GET['view'] ?? 'week';
        $today = date('l'); // Monday, Tuesday...
        $schedule = [];
        $today_schedule = [];

        if (!is_array($enrolled_courses)) {
            $enrolled_courses = [];
        }

        if ($view_type === 'today') {
            foreach ($enrolled_courses as $course) {
                if (!is_array($course) || !isset($course['id'])) continue;

                $course_schedule = $this->scheduleModel->getByCourse($course['id'], $today);
                if (!empty($course_schedule)) {
                    $today_schedule[] = [
                        'course' => $course,
                        'schedule' => $course_schedule
                    ];
                }
            }
            $schedule = $today_schedule;
        } else {
            $days_of_week = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            $weekly_schedule = [];

            foreach ($enrolled_courses as $course) {
                if (!is_array($course) || !isset($course['id'])) continue;

                $all_course_schedules = [];
                foreach ($days_of_week as $day) {
                    $day_schedule = $this->scheduleModel->getByCourse($course['id'], $day);
                    if (!empty($day_schedule)) {
                        $all_course_schedules = array_merge($all_course_schedules, $day_schedule);
                    }
                }

                if (!empty($all_course_schedules)) {
                    $weekly_schedule[] = [
                        'course' => $course,
                        'schedule' => $all_course_schedules
                    ];
                }
            }
            $schedule = $weekly_schedule;

            // Prepare today's schedule separately
            foreach ($enrolled_courses as $course) {
                if (!is_array($course) || !isset($course['id'])) continue;

                $course_schedule = $this->scheduleModel->getByCourse($course['id'], $today);
                if (!empty($course_schedule)) {
                    $today_schedule[] = [
                        'course' => $course,
                        'schedule' => $course_schedule
                    ];
                }
            }
        }

        $this->view("student/dashboard", [
            'full_name' => $full_name,
            'schedule' => $schedule,
            'today_schedule' => $today_schedule,
            'view_type' => $view_type,
            'enrolled_courses' => $enrolled_courses
        ]);
    }

    // Timetable logic - shows personalized timetable with optional filters
    public function viewTimetable() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];

        // Get enrolled courses with teacher info
        $enrolled_courses = $this->enrollmentModel->getCoursesWithTeachers($student_id);

        if (!is_array($enrolled_courses)) {
            $enrolled_courses = [];
        }

        // Remove duplicates if any
        $enrolled_courses = array_values(array_unique($enrolled_courses, SORT_REGULAR));

        $selected_course = $_GET['course_id'] ?? null;
        $selected_day = $_GET['day'] ?? null;

        $timetable = [];
        foreach ($enrolled_courses as $course) {
            if (!is_array($course) || !isset($course['id'])) continue;

            if ($selected_course && $selected_course != $course['id']) continue;

            $schedule = $this->scheduleModel->getByCourse($course['id'], $selected_day);
            if (!empty($schedule)) {
                $timetable[] = [
                    'course' => $course,
                    'schedule' => $schedule
                ];
            }
        }

        $this->view("student/timetable", [
            'timetable' => $timetable,
            'enrolled_courses' => $enrolled_courses,
            'selected_course' => $selected_course,
            'selected_day' => $selected_day
        ]);
    }

    // View all enrolled courses
    public function viewCourses() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];
        $enrolled_courses = $this->enrollmentModel->getCoursesWithTeachers($student_id);

        if (!is_array($enrolled_courses)) {
            $enrolled_courses = [];
        }

        // Get schedules and materials for each course
        foreach ($enrolled_courses as &$course) {
            if (is_array($course) && isset($course['id'])) {
                $course['schedules'] = $this->scheduleModel->getByCourse($course['id']);
                $course['materials'] = $this->materialModel->getByCourse($course['id']);
            }
        }

        $this->view("student/courses", [
            'enrolled_courses' => $enrolled_courses
        ]);
    }

    // View specific course details with materials and schedule
    public function viewCourseDetail() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];
        $course_id = $_GET['course_id'] ?? 0;

        // Verify student is enrolled in this course
        if (!$this->enrollmentModel->isEnrolled($course_id, $student_id)) {
            $this->redirect("index.php?controller=student&action=dashboard");
        }

        $course = $this->courseModel->getById($course_id);
        if (!$course) {
            $this->redirect("index.php?controller=student&action=dashboard");
        }

        // Get teacher info
        $teacher = $this->userModel->getById($course['teacher_id']);
        
        // Get course schedule
        $schedules = $this->scheduleModel->getByCourse($course_id);
        
        // Get course materials
        $materials = $this->materialModel->getByCourse($course_id);

        $this->view("student/course_detail", [
            'course' => $course,
            'teacher' => $teacher,
            'schedules' => $schedules,
            'materials' => $materials
        ]);
    }

    // View course materials
    public function viewCourseMaterials() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];
        $course_id = $_GET['course_id'] ?? 0;

        // Verify student is enrolled in this course
        if (!$this->enrollmentModel->isEnrolled($course_id, $student_id)) {
            $this->redirect("index.php?controller=student&action=dashboard");
        }

        $course = $this->courseModel->getById($course_id);
        if (!$course) {
            $this->redirect("index.php?controller=student&action=dashboard");
        }

        $materials = $this->materialModel->getByCourse($course_id);

        $this->view("student/course_materials", [
            'course' => $course,
            'materials' => $materials
        ]);
    }

    // Download material file
    public function downloadMaterial() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];
        $material_id = $_GET['material_id'] ?? 0;

        $material = $this->materialModel->getById($material_id);
        if (!$material) {
            $this->redirect("index.php?controller=student&action=dashboard");
        }

        // Verify student is enrolled in this course
        if (!$this->enrollmentModel->isEnrolled($material['course_id'], $student_id)) {
            $this->redirect("index.php?controller=student&action=dashboard");
        }

        // Check if file exists
        if (!file_exists($material['file_path'])) {
            $_SESSION['error'] = "File not found!";
            $this->redirect("index.php?controller=student&action=viewCourseMaterials&course_id=" . $material['course_id']);
        }

        // Force download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $material['file_name'] . '"');
        header('Content-Length: ' . filesize($material['file_path']));
        readfile($material['file_path']);
        exit;
    }

    // View student profile with all course information
    public function profile() {
        $this->checkStudentLogin();
        
        $student_id = $_SESSION['user_id'];
        $student = $this->userModel->getById($student_id);
        
        // Get enrolled courses with complete information
        $enrolled_courses = $this->enrollmentModel->getCoursesWithTeachers($student_id);

        if (!is_array($enrolled_courses)) {
            $enrolled_courses = [];
        }

        // Get complete information for each course
        foreach ($enrolled_courses as &$course) {
            if (is_array($course) && isset($course['id'])) {
                $course['schedules'] = $this->scheduleModel->getByCourse($course['id']);
                $course['materials'] = $this->materialModel->getByCourse($course['id']);
                $course['material_count'] = count($course['materials']);
            }
        }

        $this->view("student/profile", [
            'student' => $student,
            'enrolled_courses' => $enrolled_courses,
            'total_courses' => count($enrolled_courses)
        ]);
    }

    // Helper method to check student login
    private function checkStudentLogin() {
        if (!$this->isLoggedIn() || $_SESSION['role'] !== 'student') {
            $this->redirect("index.php?controller=auth&action=loginForm");
        }
    }
}
?>