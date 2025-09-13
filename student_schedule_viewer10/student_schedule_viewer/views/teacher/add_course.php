<?php require_once "views/layouts/header.php"; ?>

<style>
/* Modern Add Course Form Styles */
* {
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Container - Modern Glass Effect */
.add-course-container {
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

/* Decorative Elements */
.add-course-container::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(108, 92, 231, 0.05) 0%, transparent 50%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Heading - Gradient Text */
.add-course-container h2 {
    text-align: center;
    margin-bottom: 35px;
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    z-index: 1;
}

/* Form Container */
.add-course-container form {
    display: flex;
    flex-direction: column;
    gap: 25px;
    position: relative;
    z-index: 1;
}

/* Form Group */
.form-group {
    position: relative;
}

/* Labels - Modern Style */
.add-course-container label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2d3436;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
}

.add-course-container label::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 30px;
    height: 2px;
    background: linear-gradient(135deg, #6c5ce7, #a29bfe);
    border-radius: 1px;
}

/* Input Fields - Modern Design */
.add-course-container input[type="text"],
.add-course-container textarea {
    width: 100%;
    padding: 18px 20px;
    border: 2px solid #e1e8ed;
    border-radius: 16px;
    font-size: 16px;
    font-family: inherit;
    transition: all 0.4s ease;
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(5px);
    position: relative;
}

.add-course-container input[type="text"]:focus,
.add-course-container textarea:focus {
    outline: none;
    border-color: #6c5ce7;
    box-shadow: 0 0 0 4px rgba(108, 92, 231, 0.15);
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.95);
}

/* Color Input - Special Styling */
.add-course-container input[type="color"] {
    width: 100%;
    height: 60px;
    border: 2px solid #e1e8ed;
    border-radius: 16px;
    padding: 5px;
    background: rgba(255, 255, 255, 0.8);
    cursor: pointer;
    transition: all 0.3s ease;
}

.add-course-container input[type="color"]:hover {
    border-color: #6c5ce7;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

/* Color Input Wrapper */
.color-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    gap: 15px;
}

.color-preview {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    border: 3px solid white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.3s ease;
}

/* Textarea Special Styling */
.add-course-container textarea {
    resize: vertical;
    min-height: 120px;
    line-height: 1.6;
}

/* Placeholder Styling */
.add-course-container input::placeholder,
.add-course-container textarea::placeholder {
    color: #95a5a6;
    font-style: italic;
    opacity: 0.8;
}

/* Submit Button - Modern Gradient */
.add-course-container button {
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

.add-course-container button::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}

.add-course-container button:hover::before {
    left: 100%;
}

.add-course-container button:hover {
    background: linear-gradient(135deg, #00cec9 0%, #74b9ff 100%);
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(0, 184, 148, 0.4);
}

.add-course-container button:active {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 184, 148, 0.3);
}

/* Success Animation */
.add-course-container button.success {
    background: linear-gradient(135deg, #00b894, #00cec9);
    animation: successPulse 0.6s ease;
}

@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Error States */
.add-course-container input.error,
.add-course-container textarea.error {
    border-color: #e74c3c;
    box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.15);
}

.error-message {
    color: #e74c3c;
    font-size: 14px;
    margin-top: 5px;
    padding: 8px 12px;
    background: rgba(231, 76, 60, 0.1);
    border-radius: 8px;
    border-left: 3px solid #e74c3c;
}

/* Loading State */
.add-course-container button.loading {
    pointer-events: none;
    opacity: 0.8;
}

.add-course-container button.loading::after {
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

/* Responsive Design */
@media (max-width: 768px) {
    .add-course-container {
        margin: 30px 20px;
        padding: 30px 25px;
    }
    
    .add-course-container h2 {
        font-size: 28px;
    }
    
    .add-course-container input[type="text"],
    .add-course-container textarea {
        padding: 15px 18px;
    }
    
    .add-course-container button {
        padding: 16px 25px;
    }
}

@media (max-width: 480px) {
    .add-course-container {
        margin: 20px 15px;
        padding: 25px 20px;
    }
    
    .add-course-container h2 {
        font-size: 24px;
    }
    
    .color-input-wrapper {
        flex-direction: column;
        align-items: stretch;
    }
    
    .add-course-container input[type="color"] {
        height: 50px;
    }
}

/* Floating Label Effect */
.form-group.floating {
    position: relative;
}

.form-group.floating input,
.form-group.floating textarea {
    padding-top: 25px;
}

.form-group.floating label {
    position: absolute;
    top: 18px;
    left: 20px;
    transition: all 0.3s ease;
    pointer-events: none;
    color: #95a5a6;
    text-transform: none;
    letter-spacing: normal;
}

.form-group.floating label::after {
    display: none;
}

.form-group.floating input:focus + label,
.form-group.floating textarea:focus + label,
.form-group.floating input:not(:placeholder-shown) + label,
.form-group.floating textarea:not(:placeholder-shown) + label {
    top: 8px;
    font-size: 12px;
    color: #6c5ce7;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

<div class="add-course-container">
    <h2>✨ Add New Course</h2>
    
    <form method="POST" action="index.php?controller=teacher&action=addCourse" id="addCourseForm">
        <div class="form-group">
            <label>📚 Course Name</label>
            <input type="text" name="name" placeholder="Enter an engaging course name" required>
        </div>

        <div class="form-group">
            <label>🎨 Color Theme</label>
            <div class="color-input-wrapper">
                <input type="color" name="color_code" value="#6c5ce7" id="colorPicker">
                <div class="color-preview" id="colorPreview" style="background-color: #6c5ce7;"></div>
            </div>
        </div>

        <div class="form-group">
            <label>📝 Course Description</label>
            <textarea name="description" placeholder="Describe what makes this course special and engaging..."></textarea>
        </div>

        <button type="submit" id="submitBtn">
            <span>Create Course</span>
        </button>
    </form>
</div>

<script>
// Color picker preview functionality
document.getElementById('colorPicker').addEventListener('input', function(e) {
    const colorPreview = document.getElementById('colorPreview');
    colorPreview.style.backgroundColor = e.target.value;
});

// Form submission with loading state
document.getElementById('addCourseForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const span = submitBtn.querySelector('span');
    
    // Add loading state
    submitBtn.classList.add('loading');
    span.textContent = 'Creating...';
    
    // Simulate form processing (remove this in production)
    setTimeout(() => {
        submitBtn.classList.remove('loading');
        submitBtn.classList.add('success');
        span.textContent = '✓ Course Created!';
        
        // Reset after animation
        setTimeout(() => {
            submitBtn.classList.remove('success');
            span.textContent = 'Create Course';
        }, 2000);
    }, 1500);
});

// Add floating label effect
document.querySelectorAll('.form-group input, .form-group textarea').forEach(input => {
    input.addEventListener('focus', () => {
        input.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', () => {
        if (!input.value) {
            input.parentElement.classList.remove('focused');
        }
    });
});

// Enhanced form validation
function validateForm() {
    const name = document.querySelector('input[name="name"]');
    const description = document.querySelector('textarea[name="description"]');
    let isValid = true;

    // Clear previous errors
    document.querySelectorAll('.error-message').forEach(msg => msg.remove());
    document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));

    // Validate course name
    if (name.value.trim().length < 3) {
        showError(name, 'Course name must be at least 3 characters long');
        isValid = false;
    }

    // Validate description
    if (description.value.trim().length > 0 && description.value.trim().length < 10) {
        showError(description, 'Description should be at least 10 characters or left empty');
        isValid = false;
    }

    return isValid;
}

function showError(input, message) {
    input.classList.add('error');
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message';
    errorDiv.textContent = message;
    input.parentElement.appendChild(errorDiv);
}

// Real-time validation
document.querySelector('input[name="name"]').addEventListener('input', function() {
    if (this.value.trim().length >= 3) {
        this.classList.remove('error');
        const errorMsg = this.parentElement.querySelector('.error-message');
        if (errorMsg) errorMsg.remove();
    }
});
</script>

<?php require_once "views/layouts/footer.php"; ?>