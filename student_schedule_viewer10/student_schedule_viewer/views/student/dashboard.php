<?php require_once "views/layouts/header.php"; ?>

<style>
.dashboard {
    max-width: 900px;
    margin: 20px auto;
    padding: 20px;
    background: #f9f9f9;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.dashboard h2 {
    color: #333;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
}

.dashboard ul {
    list-style: none;
    padding: 0;
    margin-top: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.dashboard ul li a {
    text-decoration: none;
    background: #007bff;
    color: #fff;
    padding: 10px 15px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.dashboard ul li a:hover {
    background: #0056b3;
}

.btn-toggle {
    display: inline-block;
    padding: 8px 12px;
    margin-top: 20px;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 5px;
    transition: background-color 0.3s ease;
}

.btn-toggle:hover {
    background-color: #218838;
}

.today-schedule, .weekly-timetable {
    margin-top: 20px;
    padding: 15px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background: #fff;
}

.schedule-item {
    padding: 10px;
    border-bottom: 1px solid #eee;
}

.schedule-item:last-child {
    border-bottom: none;
}

.timetable-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.day-column {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 15px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
}

.schedule-box {
    background-color: #e9f5ff;
    border: 1px solid #b3e0ff;
    border-radius: 5px;
    padding: 10px;
    margin-bottom: 10px;
}

.teacher-name {
    font-size: 0.9em;
    color: #555;
    margin-top: 5px;
}
</style>

<div class="dashboard">
    <h2>Welcome, <?php echo htmlspecialchars($full_name); ?> (Student)</h2>
    <p>This is your personalized dashboard. Choose an action below:</p>
    <ul>
        <li><a href="index.php?controller=student&action=viewTimetable" class="view-timetable">View Timetable</a></li>
        <li><a href="#" class="filter-courses">Course Materials</a></li>
        <li><a href="#" class="filter-courses">Notice</a></li>
        <li><a href="index.php?controller=auth&action=profile" class="profile">My Profile</a></li>
        <li><a href="index.php?controller=auth&action=changePasswordForm" class="change-password">Change Password</a></li>
        <li><a href="index.php?controller=auth&action=logout" class="logout">Logout</a></li>
    </ul>

    <div>
        <a href="index.php?controller=student&action=dashboard&view=today" class="btn-toggle">Today's Timetable</a>
        <a href="index.php?controller=student&action=dashboard&view=week" class="btn-toggle">Weekly Timetable</a>
    </div>

    <?php if ($view_type === 'today'): ?>
        <div class="today-schedule">
            <h3>Your Classes for Today:</h3>
            <?php if (!empty($today_schedule)): ?>
                <?php foreach ($today_schedule as $course_schedule): ?>
                    <div class="schedule-item">
                        <strong>
                            <?php echo htmlspecialchars($course_schedule['course']['course_name'] ?? 'N/A'); ?>
                        </strong><br>
                        <?php if (!empty($course_schedule['course']['teacher_name'])): ?>
                            <p class="teacher-name">Teacher: <?php echo htmlspecialchars($course_schedule['course']['teacher_name']); ?></p>
                        <?php endif; ?>
                        <?php foreach ($course_schedule['schedule'] as $schedule_item): ?>
                            <div>
                                <?php 
                                    $day = $schedule_item['day'] ?? 'N/A';
                                    $start_time = isset($schedule_item['start_time']) ? substr($schedule_item['start_time'], 0, 5) : 'N/A';
                                    $end_time = isset($schedule_item['end_time']) ? substr($schedule_item['end_time'], 0, 5) : 'N/A';
                                    $room = $schedule_item['room'] ?? 'N/A';
                                    echo "$day $start_time - $end_time, Room: $room";
                                ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No classes scheduled for today.</p>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="weekly-timetable">
            <h3>Your Weekly Timetable:</h3>
            <?php if (empty($schedule)): ?>
                <p>No courses or schedules available based on your enrollment.</p>
            <?php else: ?>
                <div class="timetable-grid">
                    <?php 
                    $days_of_week = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                    foreach ($days_of_week as $day):
                        $day_schedule = [];
                        if (is_array($schedule)) {
                            foreach ($schedule as $course_schedule) {
                                if (!empty($course_schedule['schedule'])) {
                                    foreach ($course_schedule['schedule'] as $schedule_item) {
                                        if (($schedule_item['day'] ?? '') === $day) {
                                            $day_schedule[] = $course_schedule;
                                            break;
                                        }
                                    }
                                }
                            }
                        }
                    ?>
                        <div class="day-column">
                            <h4><?php echo $day; ?></h4>
                            <?php if (!empty($day_schedule)): ?>
                                <?php foreach ($day_schedule as $course_schedule): ?>
                                    <div class="schedule-box">
                                        <strong><?php echo htmlspecialchars($course_schedule['course']['course_name'] ?? 'N/A'); ?></strong><br>
                                        <?php if (!empty($course_schedule['course']['teacher_name'])): ?>
                                            <p class="teacher-name">Teacher: <?php echo htmlspecialchars($course_schedule['course']['teacher_name']); ?></p>
                                        <?php endif; ?>
                                        <?php foreach ($course_schedule['schedule'] as $schedule_item): ?>
                                            <?php if (($schedule_item['day'] ?? '') === $day): ?>
                                                <div>
                                                    <?php 
                                                    $start_time = isset($schedule_item['start_time']) ? substr($schedule_item['start_time'], 0, 5) : 'N/A';
                                                    $end_time = isset($schedule_item['end_time']) ? substr($schedule_item['end_time'], 0, 5) : 'N/A';
                                                    echo "$start_time - $end_time";
                                                    ?>
                                                </div>
                                                <small>Room: <?php echo $schedule_item['room'] ?? 'N/A'; ?></small>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="no-classes">No classes scheduled.</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once "views/layouts/footer.php"; ?>
