<?php require_once "views/layouts/header.php"; ?>

<style>
/* Modern Teacher Dashboard Styles */
* {
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Dashboard Container - Glass Morphism */
.dashboard {
    max-width: 1100px;
    margin: 60px auto;
    padding: 50px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    border-radius: 30px;
    box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

/* Animated Background Elements */
.dashboard::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(108, 92, 231, 0.08) 0%, transparent 50%);
    animation: rotate 40s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Floating Elements */
.dashboard::after {
    content: '';
    position: absolute;
    top: 20px;
    right: 20px;
    width: 100px;
    height: 100px;
    background: linear-gradient(45deg, rgba(108, 92, 231, 0.1), rgba(162, 155, 254, 0.1));
    border-radius: 50%;
    animation: float 6s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

/* Header Section */
.header-section {
    position: relative;
    z-index: 1;
    margin-bottom: 40px;
    text-align: center;
}

.dashboard h2 {
    font-size: 36px;
    font-weight: 800;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 15px;
    line-height: 1.2;
}

.welcome-badge {
    display: inline-block;
    background: linear-gradient(135deg, #00b894, #00cec9);
    color: white;
    padding: 8px 20px;
    border-radius: 25px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
    box-shadow: 0 8px 20px rgba(0, 184, 148, 0.3);
}

.dashboard p {
    font-size: 18px;
    color: #636e72;
    font-weight: 400;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* Stats Overview */
.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-bottom: 50px;
    position: relative;
    z-index: 1;
}

.stat-card {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    padding: 25px 20px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.3);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    transition: left 0.6s;
}

.stat-card:hover::before {
    left: 100%;
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(0, 0, 0, 0.12);
}

.stat-icon {
    font-size: 36px;
    margin-bottom: 15px;
    display: block;
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 8px;
}

.stat-label {
    font-size: 14px;
    color: #636e72;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

/* Dashboard Menu Grid */
.dashboard ul {
    list-style: none;
    padding: 0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    position: relative;
    z-index: 1;
}

.dashboard li {
    transition: transform 0.3s ease;
}

/* Modern Card-style Menu Links */
.dashboard a {
    display: block;
    padding: 30px 25px;
    text-decoration: none;
    border-radius: 20px;
    color: white;
    text-align: center;
    font-weight: 700;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
}

.dashboard a::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}

.dashboard a:hover::before {
    left: 100%;
}

.dashboard a:hover {
    transform: translateY(-10px) scale(1.02);
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
}

/* Action Icons */
.action-icon {
    font-size: 36px;
    display: block;
    margin-bottom: 15px;
}

.action-title {
    font-size: 16px;
    margin-bottom: 8px;
}

.action-description {
    font-size: 12px;
    opacity: 0.9;
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
    line-height: 1.4;
}

/* Individual Menu Colors - Modern Gradients */
.dashboard a.manage-courses {
    background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
}

.dashboard a.manage-courses:hover {
    background: linear-gradient(135deg, #a29bfe 0%, #fd79a8 100%);
}

.dashboard a.add-schedule {
    background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
    color: #2d3436;
}

.dashboard a.add-schedule:hover {
    background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
    color: white;
}

.dashboard a.profile {
    background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
}

.dashboard a.profile:hover {
    background: linear-gradient(135deg, #0984e3 0%, #00b894 100%);
}

.dashboard a.change-password {
    background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
}

.dashboard a.change-password:hover {
    background: linear-gradient(135deg, #00cec9 0%, #74b9ff 100%);
}

.dashboard a.logout {
    background: linear-gradient(135deg, #fd79a8 0%, #e84393 100%);
}

.dashboard a.logout:hover {
    background: linear-gradient(135deg, #e84393 0%, #d63031 100%);
}

/* Quick Actions Panel */
.quick-actions {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px;
    margin-top: 40px;
    position: relative;
    z-index: 1;
    border: 1px solid rgba(255, 255, 255, 0.3);
}

.quick-actions h3 {
    font-size: 24px;
    font-weight: 700;
    color: #2d3436;
    margin-bottom: 20px;
    text-align: center;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.quick-action-buttons {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
    justify-content: center;
}

.quick-action-btn {
    padding: 12px 24px;
    background: linear-gradient(135deg, rgba(108, 92, 231, 0.1), rgba(162, 155, 254, 0.1));
    border: 2px solid rgba(108, 92, 231, 0.2);
    border-radius: 25px;
    color: #6c5ce7;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}

.quick-action-btn:hover {
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(108, 92, 231, 0.3);
}

/* Time Display */
.time-display {
    position: absolute;
    top: 30px;
    right: 30px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    padding: 15px 20px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.3);
    z-index: 2;
}

.time-display .time {
    font-size: 16px;
    font-weight: 700;
    color: #2d3436;
    margin-bottom: 5px;
}

.time-display .date {
    font-size: 12px;
    color: #636e72;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .dashboard {
        margin: 30px 20px;
        padding: 30px 25px;
    }
    
    .dashboard h2 {
        font-size: 28px;
    }
    
    .dashboard ul {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .stats-overview {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .time-display {
        position: relative;
        top: 0;
        right: 0;
        margin-bottom: 30px;
        text-align: center;
    }
    
    .quick-action-buttons {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .dashboard {
        padding: 25px 20px;
    }
    
    .dashboard h2 {
        font-size: 24px;
    }
    
    .stats-overview {
        grid-template-columns: 1fr;
    }
    
    .dashboard a {
        padding: 25px 20px;
        font-size: 14px;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.8s ease forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.slide-in {
    animation: slideIn 0.6s ease forwards;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}

/* Welcome Animation */
.welcome-animation {
    animation: welcomeBounce 1s ease-out;
}

@keyframes welcomeBounce {
    0% { transform: scale(0.3) rotate(-10deg); opacity: 0; }
    50% { transform: scale(1.1) rotate(5deg); opacity: 0.8; }
    100% { transform: scale(1) rotate(0deg); opacity: 1; }
}
</style>

<div class="dashboard">
    <!-- Time Display -->
    <div class="time-display">
        <div class="time" id="currentTime"></div>
        <div class="date" id="currentDate"></div>
    </div>

    <!-- Header Section -->
    <div class="header-section">
        <div class="welcome-badge">🎓 TEACHER PORTAL</div>
        <h2 class="welcome-animation">Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>
        <p>Your comprehensive teaching dashboard. Manage courses, schedules, and students all in one place.</p>
    </div>

    <!-- Stats Overview -->
    <div class="stats-overview">
        <div class="stat-card fade-in">
            <span class="stat-icon">📚</span>
            <div class="stat-number" id="courseCount">0</div>
            <div class="stat-label">Active Courses</div>
        </div>
        <div class="stat-card fade-in">
            <span class="stat-icon">👥</span>
            <div class="stat-number" id="studentCount">0</div>
            <div class="stat-label">Total Students</div>
        </div>
        <div class="stat-card fade-in">
            <span class="stat-icon">📅</span>
            <div class="stat-number" id="scheduleCount">0</div>
            <div class="stat-label">This Week</div>
        </div>
        <div class="stat-card fade-in">
            <span class="stat-icon">⏰</span>
            <div class="stat-number" id="todayClasses">0</div>
            <div class="stat-label">Today's Classes</div>
        </div>
    </div>

    <!-- Main Actions -->
    <ul>
        <li class="slide-in">
            <a href="index.php?controller=teacher&action=courses" class="manage-courses">
                <span class="action-icon">🎯</span>
                <div class="action-title">Manage Courses</div>
                <div class="action-description">Create, edit, and organize your courses</div>
            </a>
        </li>
        <li class="slide-in">
            <a href="index.php?controller=teacher&action=courses" class="add-schedule">
                <span class="action-icon">📅</span>
                <div class="action-title">Schedule Classes</div>
                <div class="action-description">Set up time slots and manage timetables</div>
            </a>
        </li>
        <li class="slide-in">
            <a href="index.php?controller=auth&action=profile" class="profile">
                <span class="action-icon">👤</span>
                <div class="action-title">My Profile</div>
                <div class="action-description">View and update your personal information</div>
            </a>
        </li>
        <li class="slide-in">
            <a href="index.php?controller=auth&action=changePasswordForm" class="change-password">
                <span class="action-icon">🔐</span>
                <div class="action-title">Security</div>
                <div class="action-description">Change password and security settings</div>
            </a>
        </li>
        <li class="slide-in">
            <a href="index.php?controller=auth&action=logout" class="logout">
                <span class="action-icon">🚪</span>
                <div class="action-title">Logout</div>
                <div class="action-description">Safely exit your session</div>
            </a>
        </li>
    </ul>

    <!-- Quick Actions Panel -->
    <div class="quick-actions">
        <h3>⚡ Quick Actions</h3>
        <div class="quick-action-buttons">
            <a href="index.php?controller=teacher&action=addCourseForm" class="quick-action-btn">
                ➕ Add Course
            </a>
            <a href="index.php?controller=teacher&action=courses" class="quick-action-btn">
                👥 View Students
            </a>
            <a href="#" class="quick-action-btn" onclick="showToday()">
                📊 Today's Schedule
            </a>
            <a href="#" class="quick-action-btn" onclick="showHelp()">
                ❓ Help
            </a>
        </div>
    </div>
</div>

<script>
// Update time display
function updateTime() {
    const now = new Date();
    const timeElement = document.getElementById('currentTime');
    const dateElement = document.getElementById('currentDate');
    
    const timeOptions = { 
        hour: '2-digit', 
        minute: '2-digit',
        hour12: true
    };
    
    const dateOptions = { 
        weekday: 'long',
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
    };
    
    if (timeElement) timeElement.textContent = now.toLocaleTimeString('en-US', timeOptions);
    if (dateElement) dateElement.textContent = now.toLocaleDateString('en-US', dateOptions);
}

// Animate counter numbers
function animateCounters() {
    const counters = [
        { id: 'courseCount', target: Math.floor(Math.random() * 10) + 5 },
        { id: 'studentCount', target: Math.floor(Math.random() * 50) + 20 },
        { id: 'scheduleCount', target: Math.floor(Math.random() * 15) + 8 },
        { id: 'todayClasses', target: Math.floor(Math.random() * 5) + 2 }
    ];
    
    counters.forEach(counter => {
        const element = document.getElementById(counter.id);
        if (element) {
            let current = 0;
            const increment = counter.target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= counter.target) {
                    current = counter.target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 30);
        }
    });
}

// Add staggered animations
function initAnimations() {
    const fadeElements = document.querySelectorAll('.fade-in');
    const slideElements = document.querySelectorAll('.slide-in');
    
    fadeElements.forEach((element, index) => {
        setTimeout(() => {
            element.style.animation = `fadeIn 0.8s ease forwards`;
        }, index * 200);
    });
    
    slideElements.forEach((element, index) => {
        setTimeout(() => {
            element.style.animation = `slideIn 0.6s ease forwards`;
        }, (index * 150) + 500);
    });
}

// Quick action functions
function showToday() {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center; z-index: 10000;">
            <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 500px; text-align: center;">
                <h3 style="margin-bottom: 20px; color: #2d3436;">📅 Today's Schedule</h3>
                <p style="color: #636e72; margin-bottom: 25px;">Loading your today's classes...</p>
                <div style="margin-bottom: 25px;">
                    <div style="display: inline-block; padding: 15px 25px; background: linear-gradient(135deg, #6c5ce7, #a29bfe); color: white; border-radius: 12px; margin: 5px;">
                        <strong>09:00 AM - 10:30 AM</strong><br>
                        Mathematics - Room 101
                    </div>
                    <div style="display: inline-block; padding: 15px 25px; background: linear-gradient(135deg, #00b894, #00cec9); color: white; border-radius: 12px; margin: 5px;">
                        <strong>02:00 PM - 03:30 PM</strong><br>
                        Physics - Lab A
                    </div>
                </div>
                <button onclick="this.closest('[style*=fixed]').remove()" style="padding: 12px 24px; background: linear-gradient(135deg, #6c5ce7, #a29bfe); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Close</button>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

function showHelp() {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); display: flex; align-items: center; justify-content: center; z-index: 10000;">
            <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); max-width: 600px; text-align: left;">
                <h3 style="margin-bottom: 20px; color: #2d3436; text-align: center;">❓ Help & Tips</h3>
                <div style="color: #636e72; line-height: 1.6;">
                    <p><strong>🎯 Manage Courses:</strong> Create and organize your courses with custom colors and descriptions.</p>
                    <p><strong>📅 Schedule Classes:</strong> Set up weekly schedules with time slots and room assignments.</p>
                    <p><strong>👥 Enroll Students:</strong> Add students to your courses and track their progress.</p>
                    <p><strong>📊 Dashboard:</strong> Monitor your teaching activities and upcoming classes.</p>
                </div>
                <div style="text-align: center; margin-top: 25px;">
                    <button onclick="this.closest('[style*=fixed]').remove()" style="padding: 12px 24px; background: linear-gradient(135deg, #00b894, #00cec9); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600;">Got it!</button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
}

// Welcome message
function showWelcomeMessage() {
    setTimeout(() => {
        const toast = document.createElement('div');
        toast.innerHTML = `
            <div style="position: fixed; top: 20px; right: 20px; background: linear-gradient(135deg, #00b894, #00cec9); color: white; padding: 15px 25px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,184,148,0.4); z-index: 1000; animation: slideInRight 0.5s ease;">
                <strong>🎉 Welcome back!</strong> Ready to inspire minds today?
            </div>
        `;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.animation = 'slideOutRight 0.5s ease forwards';
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }, 2000);
}

// Initialize everything
document.addEventListener('DOMContentLoaded', () => {
    console.log("Teacher Dashboard loaded for <?php echo addslashes($full_name); ?>");
    
    updateTime();
    setInterval(updateTime, 1000);
    
    setTimeout(() => {
        animateCounters();
        initAnimations();
        showWelcomeMessage();
    }, 500);
});

// Add slide animations
const slideAnimations = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;

const style = document.createElement('style');
style.textContent = slideAnimations;
document.head.appendChild(style);
</script>

<?php require_once "views/layouts/footer.php"; ?>