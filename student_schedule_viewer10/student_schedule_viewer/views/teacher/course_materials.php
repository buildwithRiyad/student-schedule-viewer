<?php require_once "views/layouts/header.php"; ?>

<style>
.materials-container {
    max-width: 1000px;
    margin: 40px auto;
}

.materials-container h2 {
    color: #4e73df;
    text-align: center;
    margin-bottom: 30px;
}

.course-info {
    background: #f8f9fc;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 25px;
    border-left: 4px solid #4e73df;
}

.upload-btn {
    display: inline-block;
    padding: 12px 25px;
    background: #1cc88a;
    color: #fff;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    margin-bottom: 20px;
    transition: 0.3s;
}

.upload-btn:hover {
    background: #17a673;
}

.materials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.material-card {
    background: #fff;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.material-card:hover {
    transform: translateY(-2px);
}

.material-title {
    font-size: 18px;
    font-weight: bold;
    color: #4e73df;
    margin-bottom: 10px;
}

.material-description {
    color: #666;
    margin-bottom: 15px;
    line-height: 1.4;
}

.material-info {
    font-size: 13px;
    color: #888;
    margin-bottom: 15px;
}

.material-actions {
    display: flex;
    gap: 10px;
}

.download-btn {
    padding: 8px 15px;
    background: #4e73df;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
    transition: 0.3s;
}

.download-btn:hover {
    background: #2e59d9;
}

.delete-btn {
    padding: 8px 15px;
    background: #e74a3b;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
    font-size: 13px;
    transition: 0.3s;
}

.delete-btn:hover {
    background: #c82333;
}

.no-materials {
    text-align: center;
    color: #666;
    padding: 40px;
    background: #f8f9fc;
    border-radius: 8px;
}
</style>

<div class="materials-container">
    <h2>Course Materials</h2>
    
    <div class="course-info">
        <strong>Course:</strong> <?php echo htmlspecialchars($course['name']); ?><br>
        <strong>Description:</strong> <?php echo htmlspecialchars($course['description']); ?>
    </div>

    <a href="index.php?controller=teacher&action=uploadMaterialForm&course_id=<?php echo $course['id']; ?>" class="upload-btn">
        📁 Upload New Material
    </a>

    <?php if(!empty($materials)): ?>
        <div class="materials-grid">
            <?php foreach($materials as $material): ?>
                <div class="material-card">
                    <div class="material-title"><?php echo htmlspecialchars($material['title']); ?></div>
                    
                    <?php if($material['description']): ?>
                        <div class="material-description"><?php echo htmlspecialchars($material['description']); ?></div>
                    <?php endif; ?>
                    
                    <div class="material-info">
                        <strong>File:</strong> <?php echo htmlspecialchars($material['file_name']); ?><br>
                        <strong>Size:</strong> <?php echo number_format($material['file_size']/1024, 2); ?> KB<br>
                        <strong>Uploaded:</strong> <?php echo date('M j, Y g:i A', strtotime($material['uploaded_at'])); ?><br>
                        <strong>By:</strong> <?php echo htmlspecialchars($material['uploaded_by_name']); ?>
                    </div>
                    
                    <div class="material-actions">
                        <a href="<?php echo htmlspecialchars($material['file_path']); ?>" target="_blank" class="download-btn">
                            📥 Download
                        </a>
                        <a href="index.php?controller=teacher&action=deleteMaterial&material_id=<?php echo $material['id']; ?>&course_id=<?php echo $course['id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this material?')" class="delete-btn">
                            🗑️ Delete
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-materials">
            <h3>No materials uploaded yet</h3>
            <p>Upload your first course material using the button above.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once "views/layouts/footer.php"; ?>
