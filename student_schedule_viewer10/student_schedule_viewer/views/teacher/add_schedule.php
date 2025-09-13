<?php require_once "views/layouts/header.php"; ?>

<style>
/* Existing styles remain the same, only day-options adjusted for 7 days */
.day-options {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 10px;
    margin-top: 10px;
}

@media (max-width: 768px) {
    .day-options { grid-template-columns: repeat(4, 1fr); }
}

@media (max-width: 480px) {
    .day-options { grid-template-columns: repeat(2, 1fr); }
}
</style>

<div class="form-container fade-in">
    <h2>📅 Add Schedule for <span class="course-highlight"><?php echo htmlspecialchars($course['name']); ?></span></h2>
    
    <form method="POST" action="index.php?controller=teacher&action=addSchedule" id="scheduleForm">
        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
        
        <!-- Day Selection (7 Days) -->
        <div class="form-group">
            <label>📆 Day of the Week</label>
            <div class="day-options">
                <?php
                $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'];
                foreach($days as $day):
                ?>
                <div class="day-option">
                    <input type="radio" name="day" id="<?php echo $day; ?>" value="<?php echo $day; ?>" required>
                    <label for="<?php echo $day; ?>"><?php echo $day; ?></label>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="error-message" id="dayError">Please select a day</div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label>⏰ Start Time</label>
                <input type="time" name="start_time" required id="startTime">
                <div class="error-message" id="startTimeError">Please select a start time</div>
            </div>
            
            <div class="form-group">
                <label>⏱️ End Time</label>
                <input type="time" name="end_time" required id="endTime">
                <div class="error-message" id="endTimeError">End time must be after start time</div>
            </div>
        </div>
        
        <div class="time-warning" id="timeWarning">
            ⚠️ Warning: This time slot might conflict with other schedules
        </div>
        
        <div class="form-group">
            <label>🏛️ Room Location</label>
            <div class="room-input-wrapper">
                <input type="text" name="room" placeholder="Enter room number or name (e.g. Room 101, Lab A)" id="roomInput">
            </div>
            <div class="success-message" id="roomSuccess">Room looks good!</div>
        </div>
        
        <button type="submit" id="submitBtn">
            <span>📝 Add Schedule</span>
        </button>
    </form>
</div>

<script>
// Form elements
const form = document.getElementById('scheduleForm');
const startTimeInput = document.getElementById('startTime');
const endTimeInput = document.getElementById('endTime');
const roomInput = document.getElementById('roomInput');
const submitBtn = document.getElementById('submitBtn');
const timeWarning = document.getElementById('timeWarning');

// Validation functions
function validateTime() {
    const startTime = startTimeInput.value;
    const endTime = endTimeInput.value;
    
    if (startTime && endTime) {
        if (endTime <= startTime) {
            showError('endTimeError', 'End time must be after start time');
            endTimeInput.classList.add('error');
            return false;
        } else {
            hideError('endTimeError');
            endTimeInput.classList.remove('error');
            
            // Mock conflict logic
            const startHour = parseInt(startTime.split(':')[0]);
            const endHour = parseInt(endTime.split(':')[0]);
            
            if ((startHour >= 9 && startHour <= 11) || (endHour >= 9 && endHour <= 11)) {
                showTimeWarning('Popular time slot - double check for conflicts');
            } else {
                hideTimeWarning();
            }
            return true;
        }
    }
    return true;
}

function validateRoom() {
    const room = roomInput.value.trim();
    if (room && room.length >= 3) {
        showSuccess('roomSuccess', 'Room looks good!');
        roomInput.classList.remove('error');
        return true;
    }
    return true;
}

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

function showTimeWarning(message) {
    timeWarning.textContent = '⚠️ ' + message;
    timeWarning.style.display = 'block';
}

function hideTimeWarning() {
    timeWarning.style.display = 'none';
}

// Event listeners
startTimeInput.addEventListener('change', validateTime);
endTimeInput.addEventListener('change', validateTime);
roomInput.addEventListener('input', validateRoom);

// Form submission
form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let isValid = true;
    document.querySelectorAll('.error').forEach(el => el.classList.remove('error'));
    document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
    
    // Validate day (radio)
    const daySelected = document.querySelector('input[name="day"]:checked');
    if (!daySelected) {
        showError('dayError', 'Please select a day');
        isValid = false;
    }
    
    // Validate time
    if (!startTimeInput.value) {
        showError('startTimeError', 'Please select a start time');
        startTimeInput.classList.add('error');
        isValid = false;
    }
    
    if (!validateTime()) isValid = false;
    
    if (isValid) {
        submitBtn.classList.add('loading');
        submitBtn.querySelector('span').textContent = 'Adding Schedule...';
        
        setTimeout(() => {
            submitBtn.classList.remove('loading');
            submitBtn.classList.add('pulse');
            submitBtn.querySelector('span').textContent = '✅ Schedule Added!';
            setTimeout(() => {
                form.submit();
            }, 1000);
        }, 1500);
    } else {
        form.style.animation = 'shake 0.5s ease-in-out';
        setTimeout(() => { form.style.animation = ''; }, 500);
    }
});
</script>

<?php require_once "views/layouts/footer.php"; ?>
