<?php require_once "views/layouts/header.php"; ?>

<!-- Back to Dashboard Button -->
<div style="margin-bottom: 20px;">
    <a href="index.php?controller=student&action=dashboard" class="btn btn-primary">← Back to Dashboard</a>
</div>

<h2>Your Personalized Timetable</h2>

<!-- Toggle View: Daily/Weekly -->
<div style="margin-bottom: 20px;">
    <a href="index.php?controller=student&action=dashboard&view=today" class="btn btn-toggle">Today's Timetable</a>
    <a href="index.php?controller=student&action=dashboard&view=week" class="btn btn-toggle">Weekly Timetable</a>
</div>

<!-- Timetable Display -->
<?php if (empty($schedule)): ?>
    <p>No courses or schedules available based on your filter.</p>
<?php else: ?>
    <div class="timetable-grid">
        <?php foreach ($schedule as $course_schedule): ?>
            <?php 
                // Skip if no schedules
                if (empty($course_schedule['schedule'])) continue;
            ?>
            <div class="course-container">
                <h3><?php echo htmlspecialchars($course_schedule['course']['name']); ?></h3>
                <?php if (!empty($course_schedule['course']['description'])): ?>
                    <div class="course-description"><?php echo htmlspecialchars($course_schedule['course']['description']); ?></div>
                <?php endif; ?>
                <div class="schedule-container">
                    <?php foreach ($course_schedule['schedule'] as $schedule): ?>
                        <?php 
                            $start = isset($schedule['start_time']) ? substr($schedule['start_time'], 0, 5) : 'N/A';
                            $end = isset($schedule['end_time']) ? substr($schedule['end_time'], 0, 5) : 'N/A';
                        ?>
                        <div class="schedule-box">
                            <strong><?php echo htmlspecialchars($schedule['day']); ?></strong><br>
                            <?php echo $start . " - " . $end; ?><br>
                            Room: <?php echo !empty($schedule['room']) ? htmlspecialchars($schedule['room']) : 'TBD'; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Styles -->
<style>
.timetable-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Responsive */
    gap: 20px;
    margin-top: 20px;
}

.course-container {
    border: 1px solid #ccc;
    padding: 15px;
    background-color: #f9f9f9;
    border-radius: 8px;
}

.course-container h3 {
    color: #4e73df;
    margin-bottom: 10px;
}

.course-description {
    font-size: 14px;
    margin-bottom: 15px;
}

.schedule-container {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.schedule-box {
    background-color: #4e73df;
    color: white;
    padding: 10px;
    border-radius: 6px;
    min-width: 120px;
    text-align: center;
    font-size: 12px;
}

.schedule-box strong {
    font-size: 14px;
}

select {
    padding: 5px;
    margin: 10px 0;
}

/* Back to Dashboard button */
.btn.btn-primary {
    display: inline-block;
    background-color: #4e73df;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
}

.btn.btn-primary:hover {
    background-color: #2e59d9;
}

/* Toggle buttons */
.btn-toggle {
    display: inline-block;
    background-color: #36b9cc;
    color: white;
    padding: 8px 15px;
    margin-right: 10px;
    text-decoration: none;
    border-radius: 5px;
}

.btn-toggle:hover {
    background-color: #2c9faf;
}
</style>

<?php require_once "views/layouts/footer.php"; ?>
