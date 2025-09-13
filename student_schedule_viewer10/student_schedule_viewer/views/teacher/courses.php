<?php require_once "views/layouts/header.php"; ?>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fc;
}

.courses-container {
    max-width: 1100px;
    margin: 40px auto;
}

.courses-container h2 {
    color: #4e73df;
    text-align: center;
    margin-bottom: 30px;
    font-size: 32px;
}

.add-course-btn {
    display: block;
    width: max-content;
    margin: 0 auto 30px auto;
    padding: 12px 25px;
    background: #1cc88a;
    color: #fff;
    font-weight: bold;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
}

.add-course-btn:hover {
    background: #17a673;
}

/* Card-style courses */
.course-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    padding: 20px;
    margin-bottom: 25px;
    transition: transform 0.2s;
}

.course-card:hover {
    transform: translateY(-5px);
}

.course-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.course-name {
    font-size: 22px;
    font-weight: bold;
    color: #4e73df;
}

.course-color {
    width: 40px;
    height: 25px;
    border-radius: 4px;
    border: 1px solid #000;
}

.course-description {
    margin: 10px 0 15px 0;
    color: #555;
}

.course-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 15px;
}

.course-actions a {
    text-decoration: none;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: bold;
    transition: 0.3s;
    color: #fff;
    font-size: 13px;
}

.edit-btn { background: #4e73df; }
.edit-btn:hover { background: #2e59d9; }

.delete-btn { background: #e74a3b; }
.delete-btn:hover { background: #c82333; }

.schedule-btn { background: #f6c23e; color: #000; }
.schedule-btn:hover { background: #dda20a; }

.enroll-btn { background: #1cc88a; }
.enroll-btn:hover { background: #17a673; }

.view-btn { background: #36b9cc; }
.view-btn:hover { background: #2c9faf; }

/* Material Buttons */
.material-btn { 
    background: #858796; 
    color: #fff; 
}
.material-btn:hover { 
    background: #6c757d; 
}

.view-materials-btn { 
    background: #fd7e14; 
    color: #fff; 
}
.view-materials-btn:hover { 
    background: #e8681a; 
}

/* Schedule styling */
.schedule-container {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 15px;
}

.schedule-box {
    border: 1px solid #4e73df;
    background: #f0f4ff;
    border-radius: 8px;
    padding: 10px 12px;
    min-width: 150px;
    flex: 1 1 150px;
}

.schedule-box strong {
    display: block;
    margin-bottom: 5px;
    color: #4e73df;
}

.schedule-actions {
    margin-top: 5px;
}

.schedule-actions a {
    font-size: 13px;
    text-decoration: none;
    color: #4e73df;
    margin-right: 8px;
}

.schedule-actions a:hover {
    text-decoration: underline;
}

/* Materials Section */
.materials-section {
    margin-top: 20px;
    padding: 15px;
    background: #fff8e1;
    border: 1px solid #ffe08a;
    border-radius: 8px;
}

.materials-section h4 {
    margin: 0 0 10px 0;
    color: #f6b93b;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.materials-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
}

.material-item {
    background: #fff;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #e3e6f0;
    transition: transform 0.2s;
}

.material-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.material-title {
    font-weight: bold;
    color: #4e73df;
    margin-bottom: 5px;
    font-size: 14px;
}

.material-info {
    font-size: 12px;
    color: #666;
    margin-bottom: 8px;
}

.material-actions {
    display: flex;
    gap: 5px;
}

.material-actions a {
    padding: 4px 8px;
    border-radius: 4px;
    text-decoration: none;
    font-size: 11px;
    font-weight: bold;
    transition: 0.3s;
}

.download-link {
    background: #4e73df;
    color: #fff;
}

.download-link:hover {
    background: #2e59d9;
}

.delete-material {
    background: #e74a3b;
    color: #fff;
}

.delete-material:hover {
    background: #c82333;
}

.no-materials {
    text-align: center;
    color: #999;
    font-style: italic;
    padding: 20px;
}
</style>

<div class="courses-container">
    <h2>My Courses</h2>
    <a href="index.php?controller=teacher&action=addCourseForm" class="add-course-btn">+ Add New Course</a>

    <?php foreach($courses as $course): ?>
    <div class="course-card">
        <div class="course-header">
            <div class="course-name"><?php echo htmlspecialchars($course['name']); ?></div>
            <div class="course-color" style="background: <?php echo htmlspecialchars($course['color_code']); ?>;"></div>
        </div>
        <div class="course-description"><?php echo htmlspecialchars($course['description']); ?></div>
        
        <div class="course-actions">
            <a href="index.php?controller=teacher&action=editCourseForm&id=<?php echo $course['id']; ?>" class="edit-btn">✏️ Edit</a>
            <a href="index.php?controller=teacher&action=deleteCourse&id=<?php echo $course['id']; ?>" onclick="return confirm('Delete this course?')" class="delete-btn">🗑️ Delete</a>
            <a href="index.php?controller=teacher&action=addScheduleForm&course_id=<?php echo $course['id']; ?>" class="schedule-btn">📅 Add Schedule</a>
            <a href="index.php?controller=teacher&action=enrollStudentForm&course_id=<?php echo $course['id']; ?>" class="enroll-btn">👥 Enroll Student</a>
            <a href="index.php?controller=teacher&action=viewEnrolledStudents&course_id=<?php echo $course['id']; ?>" class="view-btn">👀 View Students</a>
            <a href="index.php?controller=teacher&action=uploadMaterialForm&course_id=<?php echo $course['id']; ?>" class="material-btn">📁 Upload Material</a>
            <a href="index.php?controller=teacher&action=viewCourseMaterials&course_id=<?php echo $course['id']; ?>" class="view-materials-btn">📚 View Materials</a>
        </div>

        <!-- Schedules Section -->
        <?php if(!empty($course['schedules'])): ?>
        <div class="schedule-container">
            <?php foreach($course['schedules'] as $sch): ?>
            <div class="schedule-box">
                <strong><?php echo htmlspecialchars($sch['day']); ?></strong>
                <?php echo substr($sch['start_time'],0,5) . " - " . substr($sch['end_time'],0,5); ?><br>
                Room: <?php echo htmlspecialchars($sch['room']); ?>
                <div class="schedule-actions">
                    <a href="index.php?controller=teacher&action=editScheduleForm&id=<?php echo $sch['id']; ?>">Edit</a> | 
                    <a href="index.php?controller=teacher&action=deleteSchedule&id=<?php echo $sch['id']; ?>" onclick="return confirm('Delete this schedule?')">Delete</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Materials Section -->
        <?php if(!empty($course['materials'])): ?>
        <div class="materials-section">
            <h4>📋 Course Materials (<?php echo count($course['materials']); ?>)</h4>
            <div class="materials-list">
                <?php foreach($course['materials'] as $material): ?>
                <div class="material-item">
                    <div class="material-title"><?php echo htmlspecialchars($material['title']); ?></div>
                    <div class="material-info">
                        📄 <?php echo htmlspecialchars($material['file_name']); ?><br>
                        📅 <?php echo date('M j, Y', strtotime($material['uploaded_at'])); ?><br>
                        💾 <?php echo number_format($material['file_size']/1024, 1); ?> KB
                    </div>
                    <div class="material-actions">
                        <a href="<?php echo htmlspecialchars($material['file_path']); ?>" target="_blank" class="download-link">📥 Download</a>
                        <a href="index.php?controller=teacher&action=deleteMaterial&material_id=<?php echo $material['id']; ?>&course_id=<?php echo $course['id']; ?>" 
                           onclick="return confirm('Delete this material?')" class="delete-material">🗑️ Delete</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php else: ?>
        <div class="materials-section">
            <h4>📋 Course Materials (0)</h4>
            <div class="no-materials">
                No materials uploaded yet. Click "Upload Material" to add course materials.
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once "views/layouts/footer.php"; ?>
