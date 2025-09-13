<?php require_once "views/layouts/header.php"; ?>

<style>
.upload-container {
    max-width: 600px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.upload-container h2 {
    color: #4e73df;
    text-align: center;
    margin-bottom: 25px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #d1d3e2;
    border-radius: 6px;
    font-size: 14px;
}

.form-group input[type="file"] {
    padding: 8px;
}

.form-group textarea {
    height: 100px;
    resize: vertical;
}

.btn {
    padding: 12px 25px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s;
}

.btn-primary {
    background: #4e73df;
    color: #fff;
}

.btn-primary:hover {
    background: #2e59d9;
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
    margin-left: 10px;
}

.btn-secondary:hover {
    background: #545b62;
}

.alert {
    padding: 12px;
    margin-bottom: 20px;
    border-radius: 6px;
    font-weight: bold;
}

.alert-success {
    background: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-danger {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.course-info {
    background: #f8f9fc;
    padding: 15px;
    border-radius: 6px;
    margin-bottom: 25px;
    border-left: 4px solid #4e73df;
}

.file-info {
    font-size: 12px;
    color: #666;
    margin-top: 5px;
}
</style>

<div class="upload-container">
    <h2>Upload Course Material</h2>
    
    <div class="course-info">
        <strong>Course:</strong> <?php echo htmlspecialchars($course['name']); ?><br>
        <strong>Description:</strong> <?php echo htmlspecialchars($course['description']); ?>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="index.php?controller=teacher&action=uploadMaterial" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
        
        <div class="form-group">
            <label for="title">Material Title *</label>
            <input type="text" id="title" name="title" required placeholder="Enter material title">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" placeholder="Enter material description (optional)"></textarea>
        </div>

        <div class="form-group">
            <label for="material_file">Select File *</label>
            <input type="file" id="material_file" name="material_file" required accept=".pdf,.doc,.docx,.ppt,.pptx,.txt,.jpg,.jpeg,.png,.zip,.rar">
            <div class="file-info">
                Supported formats: PDF, DOC, DOCX, PPT, PPTX, TXT, JPG, PNG, ZIP, RAR (Max: 10MB)
            </div>
        </div>

        <div class="form-group">
            <button type="submit" class="btn btn-primary">Upload Material</button>
            <a href="index.php?controller=teacher&action=courses" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script>
// File size validation
document.getElementById('material_file').addEventListener('change', function() {
    const maxSize = 10 * 1024 * 1024; // 10MB
    if (this.files[0] && this.files[0].size > maxSize) {
        alert('File size must be less than 10MB');
        this.value = '';
    }
});
</script>

<?php require_once "views/layouts/footer.php"; ?>
