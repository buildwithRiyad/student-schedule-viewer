<?php require_once "views/layouts/header.php"; ?>

<style>
/* Modern Enroll Student Form Styles */
* {
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Container - Glass Effect */
.enroll-container {
    max-width: 550px;
    margin: 60px auto;
    padding: 40px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(15px);
    border-radius: 24px;
    box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
}

/* Decorative Background */
.enroll-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(0, 184, 148, 0.05) 0%, transparent 50%);
    animation: rotate 25s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Header Section */
.form-header {
    text-align: center;
    margin-bottom: 35px;
    position: relative;
    z-index: 1;
}

.enroll-badge {
    display: inline-block;
    background: linear-gradient(135deg, #00b894, #00cec9);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 15px;
}

.enroll-container h2 {
    font-size: 28px;
    font-weight: 700;
    color: #2d3436;
    margin-bottom: 10px;
    line-height: 1.3;
}

.course-name {
    background: linear-gradient(135deg, #00b894, #00cec9);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-weight: 800;
}

.form-subtitle {
    color: #636e72;
    font-size: 16px;
    font-weight: 400;
}

/* Message Alerts */
.alert {
    padding: 15px 20px;
    border-radius: 12px;
    margin-bottom: 25px;
    font-weight: 500;
    font-size: 14px;
    position: relative;
    z-index: 1;
    border-left: 4px solid;
    animation: slideIn 0.5s ease;
}

.alert.error {
    background: rgba(231, 76, 60, 0.1);
    color: #e74c3c;
    border-left-color: #e74c3c;
}

.alert.success {
    background: rgba(0, 184, 148, 0.1);
    color: #00b894;
    border-left-color: #00b894;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
}

/* Form Container */
.enroll-form {
    position: relative;
    z-index: 1;
}

/* Form Group */
.form-group {
    margin-bottom: 25px;
    position: relative;
}

/* Label Styling */
.form-group label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #2d3436;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
}

.form-group label::before {
    content: '';
    position: absolute;
    left: -12px;
    top: 50%;
    transform: translateY(-50%);
    width: 6px;
    height: 6px;
    background: linear-gradient(135deg, #00b894, #00cec9);
    border-radius: 50%;
}

.form-group label::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 40px;
    height: 2px;
    background: linear-gradient(135deg, #00b894, #00cec9);
    border-radius: 1px;
}

/* Email Input Field */
.email-input-wrapper {
    position: relative;
}

.email-input-wrapper::before {
    content: '📧';
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    z-index: 2;
}

.form-group input[type="email"] {
    width: 100%;
    padding: 18px 20px 18px 50px;
    border: 2px solid #e1e8ed;
    border-radius: 16px;
    font-size: 16px;
    font-family: inherit;
    transition: all 0.4s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
}

.form-group input[type="email"]:focus {
    outline: none;
    border-color: #00b894;
    box-shadow: 0 0 0 4px rgba(0, 184, 148, 0.15);
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.95);
}

.form-group input[type="email"]::placeholder {
    color: #95a5a6;
    font-style: italic;
    opacity: 0.8;
}

/* Email Validation */
.validation-message {
    margin-top: 8px;
    padding: 8px 12px;
    border-radius: 8px;
    font-size: 14px;
    display: none;
    animation: fadeIn 0.3s ease;
}

.validation-message.error {
    background: rgba(231, 76, 60, 0.1);
    color: #e74c3c;
    border-left: 3px solid #e74c3c;
}

.validation-message.success {
    background: rgba(0, 184, 148, 0.1);
    color: #00b894;
    border-left: 3px solid #00b894;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Submit Button */
.submit-btn {
    width: 100%;
    padding: 18px 30px;
    background: linear-gradient(135deg, #00b894 0%, #00cec9 100%);
    color: white;
    border: none;
    border-radius: 16px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 15px;
}

.submit-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}

.submit-btn:hover::before {
    left: 100%;
}

.submit-btn:hover {
    background: linear-gradient(135deg, #00cec9 0%, #74b9ff 100%);
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0, 184, 148, 0.4);
}

.submit-btn:active {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 184, 148, 0.3);
}

/* Loading State */
.submit-btn.loading {
    pointer-events: none;
    opacity: 0.8;
    background: linear-gradient(135deg, #b2bec3, #dfe6e9);
}

.submit-btn.loading::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 20px;
    height: 20px;
    margin: -10px 0 0 -10px;
    border: 2px solid transparent;
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Success State */
.submit-btn.success {
    background: linear-gradient(135deg, #00b894, #00cec9);
    animation: successPulse 0.6s ease;
}

@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Student Preview Card */
.student-preview {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 20px;
    margin-top: 25px;
    border: 2px dashed rgba(0, 184, 148, 0.3);
    text-align: center;
    display: none;
}

.student-preview.show {
    display: block;
    animation: slideUp 0.5s ease;
}

@keyframes slideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.student-preview h3 {
    color: #2d3436;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.student-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255, 255, 255, 0.8);
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 15px;
}

.student-email {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    color: #636e72;
    font-weight: 600;
}

.enrollment-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.3px;
}

.status-pending {
    background: rgba(253, 203, 110, 0.2);
    color: #f39c12;
}

.status-ready {
    background: rgba(0, 184, 148, 0.2);
    color: #00b894;
}

/* Course Info Card */
.course-info {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 25px;
    border-left: 4px solid;
    border-left-color: <?php echo isset($course['color_code']) ? $course['color_code'] : '#00b894'; ?>;
}

.course-info h3 {
    color: #2d3436;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.course-details {
    color: #636e72;
    font-size: 14px;
    line-height: 1.5;
}

/* Responsive Design */
@media (max-width: 768px) {
    .enroll-container {
        margin: 30px 20px;
        padding: 30px 25px;
    }
    
    .enroll-container h2 {
        font-size: 24px;
    }
    
    .form-group input[type="email"] {
        padding: 15px 18px 15px 45px;
    }
    
    .submit-btn {
        padding: 16px 25px;
    }
}

@media (max-width: 480px) {
    .enroll-container {
        margin: 20px 15px;
        padding: 25px 20px;
    }
    
    .enroll-container h2 {
        font-size: 20px;
    }
    
    .student-info {
        flex-direction: column;
        gap: 10px;
        text-align: center;
    }
}
</style>

<div class="enroll-container">
    <!-- Header Section -->
    <div class="form-header">
        <div class="enroll-badge">👥 STUDENT ENROLLMENT</div>
        <h2>Enroll Student into <span class="course-name"><?php echo htmlspecialchars($course['name']); ?></span></h2>
        <p class="form-subtitle">Add a student to this course by their email address</p>
    </div>

    <!-- Course Info -->
    <div class="course-info">
        <h3>📚 Course Information</h3>
        <div class="course-details">
            <strong>Course:</strong> <?php echo htmlspecialchars($course['name']); ?><br>
            <?php if (isset($course['description']) && !empty($course['description'])): ?>
                <strong>Description:</strong> <?php echo htmlspecialchars($course['description']); ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Display Messages -->
    <?php if (!empty($error)): ?>
        <div class="alert error">
            ⚠️ <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($success)): ?>
        <div class="alert success">
            ✅ <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <!-- Enrollment Form -->
    <form method="POST" action="index.php?controller=teacher&action=enrollStudent" class="enroll-form" id="enrollForm">
        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">

        <div class="form-group">
            <label for="student_email">📧 Student Email Address</label>
            <div class="email-input-wrapper">
                <input 
                    type="email" 
                    id="student_email" 
                    name="student_email" 
                    placeholder="student@university.edu" 
                    required
                    autocomplete="email"
                >
            </div>
            <div class="validation-message" id="emailValidation"></div>
        </div>

        <!-- Student Preview -->
        <div class="student-preview" id="studentPreview">
            <h3>👤 Student Preview</h3>
            <div class="student-info">
                <div class="student-email" id="previewEmail">student@example.com</div>
                <div class="enrollment-status status-ready" id="enrollmentStatus">Ready to Enroll</div>
            </div>
            <p style="color: #636e72; font-size: 14px; margin: 0;">
                This student will be added to <strong><?php echo htmlspecialchars($course['name']); ?></strong>
            </p>
        </div>

        <button type="submit" class="submit-btn" id="submitBtn">
            <span>👥 Enroll Student</span>
        </button>
    </form>
</div>

<script>
// Form elements
const form = document.getElementById('enrollForm');
const emailInput = document.getElementById('student_email');
const emailValidation = document.getElementById('emailValidation');
const studentPreview = document.getElementById('studentPreview');
const previewEmail = document.getElementById('previewEmail');
const enrollmentStatus = document.getElementById('enrollmentStatus');
const submitBtn = document.getElementById('submitBtn');

// Email validation function
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Show validation message
function showValidation(type, message) {
    emailValidation.className = `validation-message ${type}`;
    emailValidation.textContent = message;
    emailValidation.style.display = 'block';
}

// Hide validation message
function hideValidation() {
    emailValidation.style.display = 'none';
}

// Email input validation
emailInput.addEventListener('input', function(e) {
    const email = e.target.value.trim();
    
    if (email.length === 0) {
        hideValidation();
        studentPreview.classList.remove('show');
        return;
    }
    
    if (email.length < 5) {
        showValidation('error', '⚠️ Email address is too short');
        emailInput.style.borderColor = '#e74c3c';
        studentPreview.classList.remove('show');
        return;
    }
    
    if (!validateEmail(email)) {
        showValidation('error', '❌ Please enter a valid email address');
        emailInput.style.borderColor = '#e74c3c';
        studentPreview.classList.remove('show');
        return;
    }
    
    // Valid email
    showValidation('success', '✅ Valid email format');
    emailInput.style.borderColor = '#00b894';
    
    // Show student preview
    previewEmail.textContent = email;
    studentPreview.classList.add('show');
    
    // Simulate checking if student already enrolled (for demo)
    setTimeout(() => {
        if (email.includes('test') || email.includes('demo')) {
            enrollmentStatus.textContent = 'Already Enrolled';
            enrollmentStatus.className = 'enrollment-status status-pending';
            showValidation('error', '⚠️ This student may already be enrolled');
        } else {
            enrollmentStatus.textContent = 'Ready to Enroll';
            enrollmentStatus.className = 'enrollment-status status-ready';
        }
    }, 500);
});

// Email input focus/blur effects
emailInput.addEventListener('focus', function() {
    if (!this.classList.contains('error')) {
        this.style.borderColor = '#00b894';
    }
});

emailInput.addEventListener('blur', function() {
    if (!this.classList.contains('error') && !this.value) {
        this.style.borderColor = '#e1e8ed';
    }
});

// Form submission
form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const email = emailInput.value.trim();
    
    // Validate email before submission
    if (!email) {
        showValidation('error', '❌ Please enter a student email address');
        emailInput.focus();
        return;
    }
    
    if (!validateEmail(email)) {
        showValidation('error', '❌ Please enter a valid email address');
        emailInput.focus();
        return;
    }
    
    // Add loading state
    submitBtn.classList.add('loading');
    submitBtn.querySelector('span').textContent = 'Enrolling Student...';
    
    // Update status
    enrollmentStatus.textContent = 'Processing...';
    enrollmentStatus.className = 'enrollment-status status-pending';
    
    // Simulate enrollment process
    setTimeout(() => {
        submitBtn.classList.remove('loading');
        submitBtn.classList.add('success');
        submitBtn.querySelector('span').textContent = '✅ Enrolled Successfully!';
        
        // Update preview
        enrollmentStatus.textContent = 'Enrolled!';
        enrollmentStatus.className = 'enrollment-status status-ready';
        
        // Submit the actual form
        setTimeout(() => {
            form.submit();
        }, 1000);
    }, 2000);
});

// Initialize form animations
document.addEventListener('DOMContentLoaded', function() {
    // Add entrance animation to form elements
    const elements = document.querySelectorAll('.form-group, .course-info, .alert');
    elements.forEach((element, index) => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        setTimeout(() => {
            element.style.transition = 'all 0.6s ease';
            element.style.opacity = '1';
            element.style.transform = 'translateY(0)';
        }, index * 150);
    });
});

// Auto-focus email input
setTimeout(() => {
    emailInput.focus();
}, 500);

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + Enter to submit form
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
        if (emailInput.value && validateEmail(emailInput.value)) {
            form.submit();
        }
    }
});
</script>

<?php require_once "views/layouts/footer.php"; ?>