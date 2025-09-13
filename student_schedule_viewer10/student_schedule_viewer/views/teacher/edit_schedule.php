<?php require_once "views/layouts/header.php"; ?>

<style>
/* Modern Edit Course Form Styles */
* {
    box-sizing: border-box;
}

body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    min-height: 100vh;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Container - Glass Effect */
.edit-course-container {
    max-width: 600px;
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
.edit-course-container::before {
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

/* Header Section */
.form-header {
    text-align: center;
    margin-bottom: 35px;
    position: relative;
    z-index: 1;
}

.edit-course-container h2 {
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #fd79a8, #fdcb6e);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 10px;
}

.form-subtitle {
    color: #636e72;
    font-size: 16px;
    font-weight: 400;
}

.edit-badge {
    display: inline-block;
    background: linear-gradient(135deg, #fd79a8, #fdcb6e);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 20px;
}

/* Form Container */
.edit-course-container form {
    display: flex;
    flex-direction: column;
    gap: 25px;
    position: relative;
    z-index: 1;
}

/* Form Groups */
.form-group {
    position: relative;
}

.form-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 20px;
    align-items: start;
}

/* Labels - Modern Style */
.edit-course-container label {
    display: block;
    margin-bottom: 10px;
    font-weight: 600;
    color: #2d3436;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
}

.edit-course-container label::before {
    content: '';
    position: absolute;
    left: -12px;
    top: 50%;
    transform: translateY(-50%);
    width: 6px;
    height: 6px;
    background: linear-gradient(135deg, #fd79a8, #fdcb6e);
    border-radius: 50%;
}

.edit-course-container label::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 30px;
    height: 2px;
    background: linear-gradient(135deg, #fd79a8, #fdcb6e);
    border-radius: 1px;
}

/* Input Fields - Modern Design */
.edit-course-container input[type="text"],
.edit-course-container textarea {
    width: 100%;
    padding: 18px 20px;
    border: 2px solid #e1e8ed;
    border-radius: 16px;
    font-size: 16px;
    font-family: inherit;
    transition: all 0.4s ease;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(5px);
    position: relative;
}

.edit-course-container input[type="text"]:focus,
.edit-course-container textarea:focus {
    outline: none;
    border-color: #fd79a8;
    box-shadow: 0 0 0 4px rgba(253, 121, 168, 0.15);
    transform: translateY(-3px);
    background: rgba(255, 255, 255, 0.95);
}

/* Color Input Section */
.color-section {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 20px;
    border: 2px dashed rgba(253, 121, 168, 0.3);
}

.color-input-wrapper {
    display: flex;
    align-items: center;
    gap: 20px;
}

.edit-course-container input[type="color"] {
    width: 80px;
    height: 80px;
    border: 4px solid white;
    border-radius: 50%;
    padding: 0;
    background: none;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.edit-course-container input[type="color"]:hover {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.2);
}

.color-info {
    flex: 1;
}

.color-preview {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    border: 3px solid white;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    margin-bottom: 10px;
}

.color-code {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    font-weight: 600;
    color: #636e72;
    background: rgba(255, 255, 255, 0.8);
    padding: 5px 10px;
    border-radius: 8px;
    display: inline-block;
}

/* Textarea Special Styling */
.edit-course-container textarea {
    resize: vertical;
    min-height: 120px;
    line-height: 1.6;
}

/* Character Counter */
.char-counter {
    position: absolute;
    bottom: 10px;
    right: 15px;
    font-size: 12px;
    color: #95a5a6;
    background: rgba(255, 255, 255, 0.9);
    padding: 2px 8px;
    border-radius: 12px;
}

/* Placeholder Styling */
.edit-course-container input::placeholder,
.edit-course-container textarea::placeholder {
    color: #95a5a6;
    font-style: italic;
    opacity: 0.8;
}

/* Action Buttons */
.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.edit-course-container button {
    flex: 1;
    padding: 18px 30px;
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
}

.edit-course-container button[type="submit"] {
    background: linear-gradient(135deg, #fd79a8 0%, #fdcb6e 100%);
    color: white;
}

.edit-course-container button[type="submit"]::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.6s;
}

.edit-course-container button[type="submit"]:hover::before {
    left: 100%;
}

.edit-course-container button[type="submit"]:hover {
    background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(253, 121, 168, 0.4);
}

.cancel-btn {
    background: linear-gradient(135deg, #dfe6e9 0%, #b2bec3 100%);
    color: #2d3436;
}

.cancel-btn:hover {
    background: linear-gradient(135deg, #b2bec3 0%, #636e72 100%);
    color: white;
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(178, 190, 195, 0.4);
}

/* Loading State */
.edit-course-container button.loading {
    pointer-events: none;
    opacity: 0.8;
}

.edit-course-container button.loading::after {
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

/* Success Animation */
.edit-course-container button.success {
    background: linear-gradient(135deg, #00b894, #00cec9);
    animation: successPulse 0.6s ease;
}

@keyframes successPulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Validation States */
.edit-course-container input.error,
.edit-course-container textarea.error {
    border-color: #e74c3c;
    box-shadow: 0 0 0 4px rgba(231, 76, 60, 0.15);
}

.error-message {
    color: #e74c3c;
    font-size: 14px;
    margin-top: 8px;
    padding: 8px 12px;
    background: rgba(231, 76, 60, 0.1);
    border-radius: 8px;
    border-left: 3px solid #e74c3c;
    display: none;
}

.success-message {
    color: #00b894;
    font-size: 14px;
    margin-top: 8px;
    padding: 8px 12px;
    background: rgba(0, 184, 148, 0.1);
    border-radius: 8px;
    border-left: 3px solid #00b894;
    display: none;
}

/* History Panel */
.change-history {
    background: rgba(255, 255, 255, 0.6);
    border-radius: 16px;
    padding: 20px;
    margin-top: 30px;
    border: 1px solid rgba(253, 121, 168, 0.2);
}

.change-history h3 {
    color: #2d3436;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.change-history h3::before {
    content: '📝';
    font-size: 20px;
}

.changes-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.change-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 10px;
    font-size: 14px;
}

.change-icon {
    font-size: 16px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .edit-course-container {
        margin: 30px 20px;
        padding: 30px 25px;
    }
    
    .edit-course-container h2 {
        font-size: 28px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .color-input-wrapper {
        flex-direction: column;
        text-align: center;
    }
    
    .form-actions {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .edit-course-container {
        margin: 20px 15px;
        padding: 25px 20px;
    }
    
    .edit-course-container h2 {
        font-size: 24px;
    }
    
    .edit-course-container input[type="text"],
    .edit-course-container textarea {
        padding: 15px 18px;
    }
    
    .edit-course-container button {
        padding: 16px 25px;
    }
}

/* Animation Classes */
.fade-in {
    animation: fadeIn 0.6s ease forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}

.slide-in {
    animation: slideIn 0.5s ease forwards;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-20px); }
    to { opacity: 1; transform: translateX(0); }
}
</style>

<div class="edit-course-container">
    <!-- Header Section -->
    <div class="form-header fade-in">
        <div class="edit-badge">✏️ EDIT MODE</div>
        <h2>Update Course</h2>
        <p class="form-subtitle">Modify course details and settings</p>
    </div>

    <form method="POST" action="index.php?controller=teacher&action=editCourse" id="editCourseForm">
        <input type="hidden" name="id" value="<?php echo $course['id']; ?>">

        <div class="form-row">
            <div class="form-group slide-in">
                <label>📚 Course Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($course['name']); ?>" 
                       required placeholder="Enter course name" id="courseName" maxlength="100">
                <div class="error-message" id="nameError"></div>
                <div class="success-message" id="nameSuccess"></div>
            </div>

            <div class="form-group slide-in">
                <label>🎨 Theme Color</label>
                <div class="color-section">
                    <div class="color-input-wrapper">
                        <input type="color" name="color_code" value="<?php echo $course['color_code']; ?>" id="colorPicker">
                        <div class="color-info">
                            <div class="color-preview" id="colorPreview" style="background-color: <?php echo $course['color_code']; ?>;"></div>
                            <div class="color-code" id="colorCode"><?php echo strtoupper($course['color_code']); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-group slide-in">
            <label>📝 Course Description</label>
            <div style="position: relative;">
                <textarea name="description" placeholder="Describe what makes this course special and engaging..." 
                          id="courseDescription" maxlength="500"><?php echo htmlspecialchars($course['description']); ?></textarea>
                <div class="char-counter" id="charCounter">
                    <span id="charCount"><?php echo strlen($course['description']); ?></span>/500
                </div>
            </div>
            <div class="error-message" id="descError"></div>
            <div class="success-message" id="descSuccess"></div>
        </div>

        <div class="form-actions slide-in">
            <button type="button" class="cancel-btn" onclick="goBack()">
                <span>❌ Cancel</span>
            </button>
            <button type="submit" id="submitBtn">
                <span>💾 Update Course</span>
            </button>
        </div>
    </form>

    <!-- Change History -->
    <div class="change-history slide-in">
        <h3>Recent Changes</h3>
        <div class="changes-list">
            <div class="change-item">
                <span class="change-icon">🔄</span>
                <span>Ready to update course information</span>
            </div>
            <div class="change-item">
                <span class="change-icon">🎯</span>
                <span>Current course: <?php echo htmlspecialchars($course['name']); ?></span>
            </div>
        </div>
    </div>
</div>

<script>
// Form elements
const form = document.getElementById('editCourseForm');
const nameInput = document.getElementById('courseName');
const colorPicker = document.getElementById('colorPicker');
const colorPreview = document.getElementById('colorPreview');
const colorCode = document.getElementById('colorCode');
const descriptionInput = document.getElementById('courseDescription');
const charCount = document.getElementById('charCount');
const submitBtn = document.getElementById('submitBtn');

// Store original values for comparison
const originalValues = {
    name: nameInput.value,
    color: colorPicker.value,
    description: descriptionInput.value
};

// Color picker functionality
colorPicker.addEventListener('input', function(e) {
    const color = e.target.value;
    colorPreview.style.backgroundColor = color;
    colorCode.textContent = color.toUpperCase();
    
    // Add change tracking
    if (color !== originalValues.color) {
        addChangeItem('🎨', `Color changed to ${color.toUpperCase()}`);
    }
});

// Character counter
descriptionInput.addEventListener('input', function(e) {
    const length = e.target.value.length;
    charCount.textContent = length;
    
    if (length > 450) {
        charCount.style.color = '#e74c3c';
    } else if (length > 350) {
        charCount.style.color = '#f39c12';
    } else {
        charCount.style.color = '#95a5a6';
    }
});

// Name input validation
nameInput.addEventListener('input', function(e) {
    const value = e.target.value.trim();
    
    if (value.length < 3) {
        showError('nameError', 'Course name must be at least 3 characters');
        nameInput.classList.add('error');
        hideSuccess('nameSuccess');
    } else if (value.length > 100) {
        showError('nameError', 'Course name is too long');
        nameInput.classList.add('error');
        hideSuccess('nameSuccess');
    } else {
        hideError('nameError');
        nameInput.classList.remove('error');
        if (value !== originalValues.name) {
            showSuccess('nameSuccess', 'Name looks good!');
            addChangeItem('📝', `Name will be updated to "${value}"`);
        }
    }
});

// Description validation
descriptionInput.addEventListener('input', function(e) {
    const value = e.target.value.trim();
    
    if (value.length > 500) {
        showError('descError', 'Description is too long');
        descriptionInput.classList.add('error');
    } else {
        hideError('descError');
        descriptionInput.classList.remove('error');
        if (value !== originalValues.description) {
            showSuccess('descSuccess', 'Description updated!');
        }
    }
});

// Helper functions
function showError(id, message) {
    const errorElement = document.getElementById(id);
    errorElement.textContent = message;
    errorElement.style.display = 'block';
}

function hideError(id) {
    const errorElement = document.getElementById(id);
    errorElement.style.display = 'none';
}

function showSuccess(id, message) {
    const successElement = document.getElementById(id);
    successElement.textContent = message;
    successElement.style.display = 'block';
}

function hideSuccess(id) {
    const successElement = document.getElementById(id);
    successElement.style.display = 'none';
}

function addChangeItem(icon, text) {
    const changesList = document.querySelector('.changes-list');
    const existingItems = changesList.querySelectorAll('.change-item');
    
    // Remove existing change items except the first two
    for (let i = 2; i < existingItems.length; i++) {
        existingItems[i].remove();
    }
    
    const changeItem = document.createElement('div');
    changeItem.className = 'change-item';
    changeItem.innerHTML = `
        <span class="change-icon">${icon}</span>
        <span>${text}</span>
    `;
    changeItem.style.animation = 'slideIn 0.3s ease';
    changesList.appendChild(changeItem);
}

// Form submission
form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate form
    let isValid = true;
    
    if (nameInput.value.trim().length < 3) {
        showError('nameError', 'Please enter a valid course name');
        nameInput.classList.add('error');
        isValid = false;
    }
    
    if (descriptionInput.value.length > 500) {
        showError('descError', 'Description is too long');
        descriptionInput.classList.add('error');
        isValid = false;
    }
    
    if (isValid) {
        // Add loading state
        submitBtn.classList.add('loading');
        submitBtn.querySelector('span').textContent = 'Updating...';
        
        // Show update progress
        addChangeItem('⏳', 'Saving changes...');
        
        // Simulate form submission
        setTimeout(() => {
            submitBtn.classList.remove('loading');
            submitBtn.classList.add('success');
            submitBtn.querySelector('span').textContent = '✅ Updated!';
            
            addChangeItem('✅', 'Course updated successfully!');
            
            // Submit the actual form
            setTimeout(() => {
                form.submit();
            }, 1000);
        }, 1500);
    } else {
        // Shake animation for invalid form
        form.style.animation = 'shake 0.5s ease-in-out';
        setTimeout(() => {
            form.style.animation = '';
        }, 500);
    }
});

// Cancel button functionality
function goBack() {
    if (hasChanges()) {
        if (confirm('You have unsaved changes. Are you sure you want to leave?')) {
            window.history.back();
        }
    } else {
        window.history.back();
    }
}

// Check for changes
function hasChanges() {
    return nameInput.value !== originalValues.name ||
           colorPicker.value !== originalValues.color ||
           descriptionInput.value !== originalValues.description;
}

// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    const fadeElements = document.querySelectorAll('.fade-in');
    const slideElements = document.querySelectorAll('.slide-in');
    
    fadeElements.forEach((element, index) => {
        setTimeout(() => {
            element.style.animation = 'fadeIn 0.6s ease forwards';
        }, index * 100);
    });
    
    slideElements.forEach((element, index) => {
        setTimeout(() => {
            element.style.animation = 'slideIn 0.5s ease forwards';
        }, (index * 150) + 300);
    });
});

// Add shake animation
const shakeKeyframes = `
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
`;

const style = document.createElement('style');
style.textContent = shakeKeyframes;
document.head.appendChild(style);
</script>

<?php require_once "views/layouts/footer.php"; ?>