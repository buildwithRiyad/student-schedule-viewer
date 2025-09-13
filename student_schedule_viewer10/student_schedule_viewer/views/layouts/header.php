<?php
// Session management only
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Safety checks for undefined variables (prevents warnings)
$teacher = $teacher ?? null;
$course = $course ?? null;
$student = $student ?? null;
$materials = $materials ?? [];
$schedules = $schedules ?? [];
$enrolled_courses = $enrolled_courses ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Schedule Viewer</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Your existing CSS styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #f8f9fc;
        }
        
        .navbar {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .nav-links {
            display: flex;
            gap: 25px;
            align-items: center;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
            transition: background 0.3s;
        }
        
        .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .user-info {
            background: rgba(255,255,255,0.1);
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-content">
            <div class="logo">
                <i class="fas fa-graduation-cap"></i> Student Portal
            </div>
            <div class="nav-links">
                <?php if (isset($_SESSION['role'])): ?>
                    <?php if ($_SESSION['role'] === 'student'): ?>
                        <a href="index.php?controller=student&action=dashboard">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="index.php?controller=student&action=viewCourses">
                            <i class="fas fa-book"></i> My Courses
                        </a>
                        <a href="index.php?controller=student&action=viewTimetable">
                            <i class="fas fa-calendar"></i> Timetable
                        </a>
                        <a href="index.php?controller=student&action=profile">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    <?php elseif ($_SESSION['role'] === 'teacher'): ?>
                        <a href="index.php?controller=teacher&action=dashboard">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="index.php?controller=teacher&action=courses">
                            <i class="fas fa-chalkboard"></i> My Courses
                        </a>
                    <?php endif; ?>
                    
                    <div class="user-info">
                        <i class="fas fa-user-circle"></i> 
                        <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?>
                    </div>
                    
                    <a href="index.php?controller=auth&action=logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="index.php?controller=auth&action=loginForm">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="index.php?controller=auth&action=registerForm">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <main style="min-height: calc(100vh - 120px);">
        <!-- Content will be loaded here -->